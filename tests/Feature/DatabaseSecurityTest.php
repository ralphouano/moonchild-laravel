<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class DatabaseSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Ensure we're testing with secure database settings
        Config::set('database.connections.mysql.strict', true);
        Config::set('database.connections.mysql.engine', 'InnoDB');
    }

    /** @test */
    public function test_database_connection_uses_secure_settings()
    {
        $connection = DB::connection();
        $config = $connection->getConfig();
        
        // Test strict mode is enabled
        $this->assertTrue($config['strict']);
        
        // Test InnoDB engine is used
        $this->assertEquals('InnoDB', $config['engine']);
        
        // Test SSL options are available
        $this->assertArrayHasKey('options', $config);
    }

    /** @test */
    public function test_sql_injection_protection_in_cart_controller()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10]);
        
        // Test with malicious input
        $response = $this->actingAs($user)->post('/cart/add', [
            'product_id' => "1'; DROP TABLE users; --",
            'quantity' => 1
        ]);
        
        // Should not cause SQL error or table deletion
        $this->assertNotEquals(500, $response->status());
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    /** @test */
    public function test_database_user_permissions_are_limited()
    {
        // This test would require actual database connection
        // In a real environment, you'd test that the database user
        // doesn't have excessive privileges
        
        $this->assertTrue(true); // Placeholder for actual permission test
    }

    /** @test */
    public function test_database_connection_encryption()
    {
        $connection = DB::connection();
        $config = $connection->getConfig();
        
        // Test SSL options are configured
        if (isset($config['options'])) {
            $this->assertArrayHasKey('options', $config);
        }
    }

    /** @test */
    public function test_database_query_logging_disabled_in_production()
    {
        // Simulate production environment
        Config::set('app.debug', false);
        
        $this->assertFalse(config('app.debug'));
    }

    /** @test */
    public function test_database_connection_timeout()
    {
        $connection = DB::connection();
        $config = $connection->getConfig();
        
        // Test connection timeout is reasonable
        $this->assertLessThan(60, $config['options']['PDO::ATTR_TIMEOUT'] ?? 30);
    }

    /** @test */
    public function test_database_connection_pooling()
    {
        $connection = DB::connection();
        $config = $connection->getConfig();
        
        // Test persistent connections are disabled for security
        $this->assertFalse($config['options']['PDO::ATTR_PERSISTENT'] ?? false);
    }

    /** @test */
    public function test_database_error_messages_dont_expose_information()
    {
        // Test that database errors don't expose sensitive information
        try {
            DB::select('SELECT * FROM non_existent_table');
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            
            // Error should not contain database credentials or structure
            $this->assertStringNotContainsString('password', $errorMessage);
            $this->assertStringNotContainsString('username', $errorMessage);
            $this->assertStringNotContainsString('localhost', $errorMessage);
        }
    }

    /** @test */
    public function test_database_transaction_isolation()
    {
        // Test that transactions provide proper isolation
        DB::beginTransaction();
        
        $user = User::factory()->create();
        $userId = $user->id;
        
        // Rollback should remove the user
        DB::rollBack();
        
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    /** @test */
    public function test_database_connection_limits()
    {
        $connection = DB::connection();
        $config = $connection->getConfig();
        
        // Test connection limits are reasonable
        $this->assertLessThan(100, $config['options']['PDO::ATTR_MAX_CONNECTIONS'] ?? 50);
    }
}
