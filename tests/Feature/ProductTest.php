<?php
namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase {
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_list_own_products(): void {
        Product::factory(3)->create(['user_id' => $this->user->id]);
        Product::factory(2)->create();
        $this->actingAs($this->user)->getJson('/api/products')
            ->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_user_can_create_product(): void {
        $this->actingAs($this->user)->postJson('/api/products', [
            'name' => 'Coca Cola 500ml', 'sku' => 'CC-500',
            'price' => 350.00, 'stock' => 100, 'low_stock_alert' => 10,
        ])->assertCreated()->assertJsonFragment(['name' => 'Coca Cola 500ml']);
    }

    public function test_user_cannot_see_other_users_product(): void {
        $product = Product::factory()->create();
        $this->actingAs($this->user)->getJson("/api/products/{$product->id}")->assertForbidden();
    }

    public function test_stock_in_movement_increases_stock(): void {
        $product = Product::factory()->create(['user_id' => $this->user->id, 'stock' => 10]);
        $this->actingAs($this->user)
            ->postJson("/api/products/{$product->id}/movements", ['type' => 'in', 'quantity' => 5])
            ->assertCreated()->assertJsonFragment(['current_stock' => 15]);
    }

    public function test_stock_out_movement_decreases_stock(): void {
        $product = Product::factory()->create(['user_id' => $this->user->id, 'stock' => 10]);
        $this->actingAs($this->user)
            ->postJson("/api/products/{$product->id}/movements", ['type' => 'out', 'quantity' => 3])
            ->assertCreated()->assertJsonFragment(['current_stock' => 7]);
    }

    public function test_low_stock_flag_detected(): void {
        $product = Product::factory()->create(['user_id' => $this->user->id, 'stock' => 3, 'low_stock_alert' => 5]);
        $this->actingAs($this->user)->getJson("/api/products/{$product->id}")
            ->assertOk()->assertJsonFragment(['is_low_stock' => true]);
    }

    public function test_dashboard_returns_correct_counts(): void {
        Product::factory(4)->create(['user_id' => $this->user->id]);
        Product::factory(2)->create(['user_id' => $this->user->id, 'stock' => 1, 'low_stock_alert' => 5]);
        $this->actingAs($this->user)->getJson('/api/dashboard')
            ->assertOk()->assertJsonFragment(['total_products' => 6, 'low_stock_count' => 2]);
    }
}
