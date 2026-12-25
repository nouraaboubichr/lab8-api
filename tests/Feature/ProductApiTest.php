<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_read_update_delete(): void
    {
        $category = Category::create(['name' => 'Informatique']);
        $response = $this->postJson('/api/products', [
            'name' => 'Lenovo', 'price' => 8500, 'quantity' => 10, 'category_id' => $category->id
        ])->assertCreated()->assertJsonPath('data.price', '8500.00');
        $id = $response->json('data.id');
        $this->getJson("/api/products/$id")->assertOk()->assertJsonPath('data.name', 'Lenovo');
        $this->patchJson("/api/products/$id", ['quantity' => 15])->assertOk()
            ->assertJsonPath('data.quantity', 15)->assertJsonPath('data.name', 'Lenovo');
        $this->putJson("/api/products/$id", ['name' => 'Lenovo Pro', 'price' => 9000, 'quantity' => 8])
            ->assertOk()->assertJsonPath('data.name', 'Lenovo Pro');
        $this->deleteJson("/api/products/$id")->assertNoContent();
        $this->assertDatabaseMissing('products', ['id' => $id]);
        $this->getJson("/api/products/$id")->assertNotFound();
    }

    public function test_validation(): void
    {
        $this->postJson('/api/products', ['name' => '', 'price' => -100, 'quantity' => -5])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'price', 'quantity']);
        $this->postJson('/api/products', ['name' => 'Test', 'price' => 50, 'quantity' => 1, 'category_id' => 999])
            ->assertUnprocessable()->assertJsonValidationErrors('category_id');
        $this->getJson('/api/products?price_min=100&price_max=50')
            ->assertUnprocessable()->assertJsonValidationErrors('price_max');
        $this->getJson('/api/products?direction=invalid')->assertUnprocessable();
    }

    public function test_filters_pagination_and_sorting(): void
    {
        Product::factory()->count(12)->create(['name' => 'Lenovo', 'price' => 6000]);
        Product::factory()->create(['name' => 'Lenovo Pro', 'price' => 9000]);
        Product::factory()->create(['name' => 'HP', 'price' => 7000]);
        $this->getJson('/api/products?name=Lenovo&price_min=5000&price_max=12000&sort=price,quantity&direction=desc')
            ->assertOk()->assertJsonCount(10, 'data')->assertJsonPath('meta.total', 13)
            ->assertJsonPath('data.0.name', 'Lenovo Pro');
        $this->getJson('/api/products?name=Lenovo&page=2')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/products?price_max=6500')->assertOk()->assertJsonPath('meta.total', 12);
        $this->getJson('/api/products?sort=not_a_column')->assertOk();
    }

    public function test_category_relationship(): void
    {
        $category = Category::create(['name' => 'Informatique']);
        $product = Product::factory()->create(['category_id' => $category->id]);
        $this->assertTrue($product->category->is($category));
        $this->assertTrue($category->products->contains($product));
        $category->delete();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
