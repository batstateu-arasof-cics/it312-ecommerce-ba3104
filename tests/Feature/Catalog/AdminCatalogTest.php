<?php

namespace Tests\Feature\Catalog;

use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('email', 'admin@shop.test')->first();
        $this->category = Category::first();
    }

    public function test_admin_can_view_product_list(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Products');
    }

    public function test_admin_can_view_create_product_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Add Product');
    }

    public function test_admin_can_view_edit_product_form(): void
    {
        $product = Product::first();

        $this->actingAs($this->admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_admin_can_create_product(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'name' => 'Test Product',
                'category_id' => $this->category->id,
                'price' => 150.00,
                'stock' => 10,
                'description' => 'A test product.',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => '150.00',
        ]);
    }

    public function test_product_requires_price_above_zero(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'name' => 'Bad Product',
                'category_id' => $this->category->id,
                'price' => 0,
                'stock' => 5,
            ])
            ->assertSessionHasErrors('price');
    }

    public function test_product_requires_name(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'category_id' => $this->category->id,
                'price' => 100,
                'stock' => 5,
            ])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_edit_product(): void
    {
        $product = Product::first();

        $this->actingAs($this->admin)
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'category_id' => $product->category_id,
                'price' => 999.99,
                'stock' => $product->stock,
                'description' => $product->description,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => '999.99',
        ]);
    }

    public function test_admin_can_deactivate_product(): void
    {
        $product = Product::first();

        $this->actingAs($this->admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_reactivate_product(): void
    {
        $product = Product::first();
        $product->update(['is_active' => false]);

        $this->actingAs($this->admin)
            ->post(route('admin.products.restore', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => true,
        ]);
    }

    public function test_slug_is_unique(): void
    {
        $data = [
            'name' => 'Duplicate Name',
            'category_id' => $this->category->id,
            'price' => 100,
            'stock' => 5,
        ];

        $this->actingAs($this->admin)->post(route('admin.products.store'), $data);
        $this->actingAs($this->admin)->post(route('admin.products.store'), $data);

        $slugs = Product::where('name', 'Duplicate Name')->pluck('slug');
        $this->assertEquals('duplicate-name', $slugs[0]);
        $this->assertEquals('duplicate-name-1', $slugs[1]);
    }

    public function test_non_admin_cannot_access_product_admin(): void
    {
        $customer = User::where('email', 'customer@shop.test')->first();

        $this->actingAs($customer)
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_product_admin(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('login'));
    }
}
