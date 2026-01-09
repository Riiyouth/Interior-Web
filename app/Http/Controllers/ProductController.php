<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;
use SebastianBergmann\CodeCoverage\Test\Target\Method;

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
        $query = Product::select('id','name','slug','category','price','img','images','description');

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


    // Show single product detail
    public function show(Product $product)
    {
        // Reload to ensure all columns are loaded (route binding may have partial data)
        $product = Product::findOrFail($product->id);

        // Normalize images array
        $images = [];
        if (!empty($product->images) && is_array($product->images)) {
            $images = array_map(function ($img) {
                if (empty($img)) return null;
                $img = str_replace('\\', '/', trim($img, '/'));
                return filter_var($img, FILTER_VALIDATE_URL) ? $img : asset($img);
            }, $product->images);
            $images = array_filter(array_unique($images));
        }

        if (empty($images)) {
            $fallback = !empty($product->img)
                ? (filter_var($product->img, FILTER_VALIDATE_URL) ? $product->img : asset($product->img))
                : asset('img/placeholder.png');
            $images = [$fallback];
        }

        return view('product.show', compact('product', 'images'));
    }

    public function store()
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Product::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count;
            $count++;
        }

        // Handle main image upload
        if (request()->hasFile('image')) {
            $file = request()->file('image');
            
            // Generate unique filename
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) 
                        . '.' . $file->getClientOriginalExtension();
            
            // Store in public/img/products/
            $path = $file->storeAs('img/products', $filename, 'public');
            
            // Save the path (without 'public/' prefix for web access)
            $validated['img'] = 'storage/' . $path;
        }

        // Handle gallery images (multiple uploads)
        $imagesArray = [];
        if (request()->hasFile('gallery')) {
            foreach (request()->file('gallery') as $galleryImage) {
                $filename = time() . '_' . uniqid() . '.' . $galleryImage->getClientOriginalExtension();
                $path = $galleryImage->storeAs('img/products', $filename, 'public');
                $imagesArray[] = 'storage/' . $path;
            }
        }
        
        // If main image exists but no gallery, add main image to gallery
        if (!empty($validated['img']) && empty($imagesArray)) {
            $imagesArray[] = $validated['img'];
        }
        
        $validated['images'] = $imagesArray;

        $product = Product::create($validated);

        redirect()->back()->with('success', 'Product created successfully.');

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'product' => $product
        ], 201);
    }

    public function update()
    {

    }

    public function destroy()
    {
        //
    }

    public function edit()
    {
        //
    }
}
