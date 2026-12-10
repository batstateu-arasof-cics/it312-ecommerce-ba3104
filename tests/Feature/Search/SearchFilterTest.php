<?php

namespace Tests\Feature\Search;

use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Reviews\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchFiltersTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_category_filter_only_shows_that_category(): void
    {
        $coffee = Category::where('name', 'Coffee')->first();

        $this->get(route('search.index', ['category_id' => $coffee->id]))
            ->assertOk()
            ->assertSee('Kapeng Barako 250g')
            ->assertDontSee('Tablea Chocolate 200g');
    }

    public function test_price_range_filter_uses_min_and_max(): void
    {
        $this->get(route('search.index', ['min_price' => 100, 'max_price' => 200]))
            ->assertOk()
            ->assertSee('Tablea Chocolate 200g')   // 150
            ->assertSee('Dried Mangoes 200g')      // 120
            ->assertDontSee('Panutsa 10pcs')       // 90
            ->assertDontSee('Kapeng Barako 250g'); // 220
    }

    public function test_min_price_can_be_used_alone(): void
    {
        $this->get(route('search.index', ['min_price' => 1000]))
            ->assertOk()
            ->assertSee('Barong Tagalog Polo')
            ->assertDontSee('Kapeng Barako 250g');
    }

    public function test_sort_price_low_to_high(): void
    {
        $this->get(route('search.index', ['sort' => 'price_asc']))
            ->assertOk()
            ->assertSeeInOrder(['Panutsa 10pcs', 'Dried Mangoes 200g', 'Tablea Chocolate 200g']);
    }

    public function test_sort_price_high_to_low(): void
    {
        $this->get(route('search.index', ['sort' => 'price_desc']))
            ->assertOk()
            ->assertSeeInOrder(['Barong Tagalog Polo', 'Sagada Coffee 500g', 'Rattan Fruit Basket']);
    }

    public function test_sort_newest_shows_latest_product_first(): void
    {
        $this->get(route('search.index', ['sort' => 'newest']))
            ->assertOk()
            ->assertSeeInOrder(['Bayong Tote Bag', 'Kapeng Barako 250g']);
    }

    public function test_filters_combine_with_keyword_and_sort(): void
    {
        $coffee = Category::where('name', 'Coffee')->first();

        $this->get(route('search.index', [
            'q' => 'coffee',
            'category_id' => $coffee->id,
            'max_price' => 300,
            'sort' => 'price_desc',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Benguet Arabica 250g', 'Kapeng Barako 250g'])
            ->assertDontSee('Sagada Coffee 500g'); // 450, above max
    }

    public function test_form_keeps_the_submitted_values(): void
    {
        $coffee = Category::where('name', 'Coffee')->first();

        $this->get(route('search.index', [
            'q' => 'coffee',
            'category_id' => $coffee->id,
            'min_price' => 100,
            'max_price' => 400,
            'sort' => 'price_asc',
        ]))
            ->assertOk()
            ->assertSee('value="coffee"', false)
            ->assertSee('value="'.$coffee->id.'" selected', false)
            ->assertSee('name="min_price" value="100"', false)
            ->assertSee('name="max_price" value="400"', false)
            ->assertSee('value="price_asc" selected', false);
    }

    public function test_max_price_lower_than_min_price_shows_an_error(): void
    {
        $this->get(route('search.index', ['min_price' => 500, 'max_price' => 100]))
            ->assertOk()
            ->assertSee('The maximum price must be greater than or equal to the minimum price.');
    }

    public function test_invalid_inputs_show_errors_and_are_not_applied(): void
    {
        $this->get(route('search.index', ['category_id' => 9999, 'min_price' => 'abc', 'sort' => 'hack']))
            ->assertOk()
            ->assertSee('The selected category does not exist.')
            ->assertSee('The minimum price must be a number.')
            ->assertSee('The selected sort option is not valid.')
            ->assertSee('Kapeng Barako 250g'); // nothing filtered out
    }

    public function test_empty_result_shows_a_message(): void
    {
        $this->get(route('search.index', ['min_price' => 99999]))
            ->assertOk()
            ->assertSee('No products match your search and filters.');
    }

}