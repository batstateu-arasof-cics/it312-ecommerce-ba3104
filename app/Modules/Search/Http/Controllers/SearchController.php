<?php

namespace App\Modules\Search\Http\Controllers;

use App\Contracts\SearchServiceInterface;
use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SearchController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
    ];
    
    public function index(Request $request, SearchServiceInterface $search)
    {
        $query = trim((string) $request->query('q', ''));

        // TODO (Search team): validate and pass the filter inputs
        $validator = Validator::make($request->query(), [
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0',
        Rule::when($request->filled('min_price'), ['gte:min_price']),],
            'sort' => ['nullable', Rule::in(['newest', 'price_asc', 'price_desc'])],
        ], [
            'category_id.exists' => 'The selected category does not exist.',
            'min_price.numeric' => 'The minimum price must be a number.',
            'min_price.min' => 'The minimum price cannot be negative.',
            'max_price.numeric' => 'The maximum price must be a number.',
            'max_price.min' => 'The maximum price cannot be negative.',
            'max_price.gte' => 'The maximum price must be greater than or equal to the minimum price.',
            'sort.in' => 'The selected sort option is not valid.',
        ]);

        // Inputs shown back in the form (kept even when invalid so the user can fix them).
        $input = array_filter([
            'category_id' => $request->query('category_id'),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'sort' => $request->query('sort'),
        ], fn ($value) => is_scalar($value) && $value !== '');

        // Only fields that passed validation are sent to the service.
        $filters = array_diff_key($input, $validator->errors()->toArray());

        $products = $search->search($query, $filters);
        $categories = Category::orderBy('name')->get();
        $sorts = self::SORTS;

        return view('search::index', compact('products', 'query', 'categories', 'sorts', 'input'))
            ->withErrors($validator);
    }
}
