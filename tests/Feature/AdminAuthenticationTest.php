<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        
        // Create regular user
        $this->user = User::factory()->create([
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);
    }

    /** @test */
    public function admin_login_page_is_accessible_to_public()
    {
        $response = $this->get('/admin/login');
        
        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.login');
        $response->assertSee('Admin Access');
    }

    /** @test */
    public function admin_can_login_with_valid_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => $this->admin->email,
            'password' => 'password', // Default password from factory
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($this->admin);
    }

    /** @test */
    public function regular_user_cannot_login_to_admin_panel()
    {
        $response = $this->post('/admin/login', [
            'email' => $this->user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /** @test */
    public function admin_can_access_admin_dashboard()
    {
        $this->actingAs($this->admin);
        
        $response = $this->get('/admin/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function regular_user_cannot_access_admin_dashboard()
    {
        $this->actingAs($this->user);
        
        $response = $this->get('/admin/dashboard');
        
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function unauthenticated_user_cannot_access_admin_dashboard()
    {
        $response = $this->get('/admin/dashboard');
        
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function admin_can_logout()
    {
        $this->actingAs($this->admin);
        
        $response = $this->post('/admin/logout');
        
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    /** @test */
    public function admin_can_login_without_email_verification()
    {
        $unverifiedAdmin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => null,
        ]);

        $response = $this->post('/admin/login', [
            'email' => $unverifiedAdmin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($unverifiedAdmin);
    }

    /** @test */
    public function admin_login_validates_required_fields()
    {
        $response = $this->post('/admin/login', []);
        
        $response->assertSessionHasErrors(['email', 'password']);
    }

    /** @test */
    public function admin_login_validates_email_format()
    {
        $response = $this->post('/admin/login', [
            'email' => 'invalid-email',
            'password' => 'password',
        ]);
        
        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function admin_login_validates_password_length()
    {
        $response = $this->post('/admin/login', [
            'email' => $this->admin->email,
            'password' => '123',
        ]);
        
        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function admin_routes_are_protected_by_admin_middleware()
    {
        $protectedRoutes = [
            '/admin/dashboard',
            '/admin/products',
            '/admin/orders',
            '/admin/messages',
            '/admin/inventory',
            '/admin/sold',
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/admin/login');
        }
    }

    /** @test */
    public function admin_can_access_all_admin_routes()
    {
        $this->actingAs($this->admin);
        
        $adminRoutes = [
            '/admin/dashboard',
            '/admin/products',
            '/admin/orders',
            '/admin/messages',
            '/admin/inventory',
            '/admin/sold',
        ];

        foreach ($adminRoutes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    /** @test */
    public function admin_login_page_has_noindex_meta_tags()
    {
        $response = $this->get('/admin/login');
        
        $response->assertSee('noindex, nofollow');
        $response->assertSee('Admin access only');
    }

    /** @test */
    public function admin_login_page_has_csrf_protection()
    {
        $response = $this->get('/admin/login');
        
        $response->assertSee('name="_token"');
    }

    /** @test */
    public function admin_login_redirects_already_authenticated_admin()
    {
        $this->actingAs($this->admin);
        
        $response = $this->get('/admin/login');
        
        $response->assertRedirect('/admin/dashboard');
    }
}
