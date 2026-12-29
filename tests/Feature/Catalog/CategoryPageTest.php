<?php

namespace Tests\Feature\Catalog;

use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! User::where('email', 'admin@shop.test')->exists()) {
            $this->seed();
        }
    }

    public function test_guest_can_view_category_page(): void
    {
        $category = Category::first();

        $this->get(route('catalog.category', $category))
            ->assertOk()
            ->assertSee($category->name);
    }

    public function test_category_page_lists_only_active_products_in_that_category(): void
    {
        $category = Category::first();
        $otherCategory = Category::where('id', '!=', $category->id)->first();

        $visible = Product::create([
            'category_id' => $category->id,
            'name' => 'Visible Test Product',
            'slug' => 'visible-test-product',
            'price' => 100,
            'stock' => 5,
            'is_active' => true,
        ]);

        $inactive = Product::create([
            'category_id' => $category->id,
            'name' => 'Inactive Test Product',
            'slug' => 'inactive-test-product',
            'price' => 100,
            'stock' => 5,
            'is_active' => false,
        ]);

        $other = Product::create([
            'category_id' => $otherCategory->id,
            'name' => 'Other Category Product',
            'slug' => 'other-category-product',
            'price' => 100,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->get(route('catalog.category', $category))
            ->assertOk()
            ->assertSee($visible->name)
            ->assertDontSee($inactive->name)
            ->assertDontSee($other->name);
    }

    public function test_unknown_category_slug_returns_404(): void
    {
        $this->get(route('catalog.category', ['category' => 'does-not-exist']))
            ->assertNotFound();
    }

    public function test_sidebar_links_to_category_pages(): void
    {
        $category = Category::first();

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee(route('catalog.category', $category));
    }
}
