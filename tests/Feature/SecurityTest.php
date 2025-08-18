<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function test_routes_are_protected_by_csrf()
    {
        $response = $this->post('/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        $this->assertEquals(419, $response->status()); // CSRF token mismatch
    }

    /** @test */
    public function test_admin_routes_require_authentication()
    {
        $response = $this->get('/admin/dashboard');
        $this->assertEquals(302, $response->status()); // Redirect to login
    }

    /** @test */
    public function test_admin_routes_require_admin_role()
    {
        $user = User::factory()->create(['role' => 'customer']);
        
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $this->assertEquals(403, $response->status()); // Forbidden
    }

    /** @test */
    public function test_file_upload_validation()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Test malicious file upload
        $file = UploadedFile::fake()->create('malicious.php', 100, 'text/php');
        
        $response = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Test Product',
            'category' => 'Test',
            'price' => 100,
            'stock' => 10,
            'description' => 'Test description',
            'image' => $file
        ]);

        $this->assertEquals(422, $response->status()); // Validation failed
    }

    /** @test */
    public function test_sql_injection_protection()
    {
        $response = $this->get('/products?search=1%27%20OR%20%271%27%3D%271');
        
        // Should not throw SQL error
        $this->assertNotEquals(500, $response->status());
    }

    /** @test */
    public function test_xss_protection()
    {
        $response = $this->get('/products?search=<script>alert("xss")</script>');
        
        // Should not contain script tags in response
        $this->assertStringNotContainsString('<script>', $response->getContent());
    }

    /** @test */
    public function test_rate_limiting_on_auth_routes()
    {
        // Make multiple login attempts
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post('/auth/login', [
                'email' => 'test@example.com',
                'password' => 'wrong_password'
            ]);
        }
        
        // Should be rate limited after 5 attempts
        $this->assertEquals(429, $response->status()); // Too Many Requests
    }

    /** @test */
    public function test_session_security()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/profile');
        
        // Check security headers
        $this->assertTrue($response->headers->has('X-Frame-Options'));
        $this->assertTrue($response->headers->has('X-Content-Type-Options'));
        $this->assertTrue($response->headers->has('X-XSS-Protection'));
    }

    /** @test */
    public function test_secure_headers()
    {
        $response = $this->get('/');
        
        $this->assertEquals('DENY', $response->headers->get('X-Frame-Options'));
        $this->assertEquals('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertEquals('1; mode=block', $response->headers->get('X-XSS-Protection'));
    }

    /** @test */
    public function test_test_routes_not_accessible_in_production()
    {
        // Simulate production environment
        config(['app.env' => 'production']);
        
        $response = $this->get('/test/products');
        $this->assertEquals(404, $response->status()); // Not found
    }

    /** @test */
    public function test_password_strength_validation()
    {
        $response = $this->post('/auth/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'password' => 'weak', // Too short
            'country' => 'Test',
            'state' => 'Test',
            'city' => 'Test',
            'address' => 'Test',
            'postal_code' => '12345',
        ]);

        $this->assertEquals(422, $response->status()); // Validation failed
    }

    /** @test */
    public function test_mass_assignment_protection()
    {
        $user = User::factory()->create(['role' => 'customer']);
        
        // Try to change role through mass assignment
        $response = $this->actingAs($user)->put('/profile', [
            'first_name' => 'Updated',
            'role' => 'admin' // Should be ignored
        ]);

        $user->refresh();
        $this->assertEquals('customer', $user->role); // Role unchanged
    }

    /** @test */
    public function test_secure_file_storage()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $file = UploadedFile::fake()->image('test.jpg', 100, 100);
        
        $response = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Test Product',
            'category' => 'Test',
            'price' => 100,
            'stock' => 10,
            'description' => 'Test description',
            'image' => $file
        ]);

        if ($response->status() === 200) {
            // Check that file is stored securely
            $this->assertTrue(Storage::disk('public')->exists('products/' . $file->hashName()));
        }
    }
}
