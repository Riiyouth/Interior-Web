<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $category = $request->query('category');

        // Use Eloquent so model-level logic and casting can be applied later
        $query = Product::select('id','name','category','price','img','description');

        if ($q) {
            $query->where(function($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        $products = $query->orderBy('id', 'desc')->paginate(12)->withQueryString();

        // categories for the select filter
        $categories = Product::whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // If the client expects JSON (AJAX fetch), return rendered HTML fragments
        if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
            // Render each product using the Blade component to keep markup DRY
            $html = collect($products->items())->map(function($p){
                return view('components.product-card', ['product' => $p])->render();
            })->toArray();

            return response()->json([
                'html' => $html,
                'pagination' => (string) $products->links(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]);
        }

        return view('produk', compact('products', 'categories'));
    }

    /**
     * Show single product
     */
    public function show($id)
    {
        $p = Product::findOrFail($id);
        return view('product.show', ['product' => $p]);
    }
}
