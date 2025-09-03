<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        
        // Create staff user
        $this->staff = User::factory()->create([
            'role' => 'staff',
            'email_verified_at' => now(),
        ]);
    }

    /** @test */
    public function admin_can_access_staff_management()
    {
        $this->actingAs($this->admin);
        
        $response = $this->get('/admin/staff');
        
        $response->assertStatus(200);
        $response->assertSee('Staff Management');
    }

    /** @test */
    public function staff_cannot_access_staff_management()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/staff');
        
        // Staff should be redirected to dashboard with error message
        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function admin_can_create_new_staff_member()
    {
        $this->actingAs($this->admin);
        
        $staffData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'staff',
            'phone_number' => '1234567890',
            'address' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'country' => 'USA',
        ];
        
        $response = $this->post('/admin/staff', $staffData);
        
        $response->assertRedirect('/admin/staff');
        $this->assertDatabaseHas('users', [
            'email' => 'john.doe@example.com',
            'role' => 'staff',
        ]);
    }

    /** @test */
    public function admin_can_edit_staff_member()
    {
        $this->actingAs($this->admin);
        
        $updateData = [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
            'role' => 'staff',
            'phone_number' => '0987654321',
        ];
        
        $response = $this->put("/admin/staff/{$this->staff->id}", $updateData);
        
        $response->assertRedirect('/admin/staff');
        $this->assertDatabaseHas('users', [
            'id' => $this->staff->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);
    }

    /** @test */
    public function admin_can_delete_staff_member()
    {
        $this->actingAs($this->admin);
        
        $response = $this->delete("/admin/staff/{$this->staff->id}");
        
        $response->assertRedirect('/admin/staff');
        $this->assertDatabaseMissing('users', [
            'id' => $this->staff->id,
        ]);
    }

    /** @test */
    public function admin_cannot_delete_themselves()
    {
        $this->actingAs($this->admin);
        
        $response = $this->delete("/admin/staff/{$this->admin->id}");
        
        $response->assertRedirect('/admin/staff');
        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
        ]);
    }

    /** @test */
    public function staff_can_access_admin_dashboard()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function staff_cannot_access_inventory()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/inventory');
        
        // Staff should be redirected to dashboard with error message
        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function staff_cannot_access_reports()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/reports');
        
        // Staff should be redirected to dashboard with error message
        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function staff_can_access_orders()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/orders');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function staff_can_access_messages()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/messages');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function staff_can_access_products()
    {
        $this->actingAs($this->staff);
        
        $response = $this->get('/admin/products');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function validation_works_for_staff_creation()
    {
        $this->actingAs($this->admin);
        
        $response = $this->post('/admin/staff', []);
        
        $response->assertSessionHasErrors(['first_name', 'last_name', 'email', 'password', 'role']);
    }

    /** @test */
    public function email_must_be_unique_for_staff_creation()
    {
        $this->actingAs($this->admin);
        
        $staffData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => $this->staff->email, // Use existing email
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'staff',
        ];
        
        $response = $this->post('/admin/staff', $staffData);
        
        $response->assertSessionHasErrors(['email']);
    }
}
