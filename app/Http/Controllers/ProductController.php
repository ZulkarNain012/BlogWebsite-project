<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 

class ProductController extends Controller
{
    use AuthorizesRequests;

    // public function index()
    // {
    //     $products = DB::table('products')
    //         ->join('categories', 'products.category_id', '=', 'categories.id')
    //         ->select(
    //             'products.id',
    //             'products.name',
    //             'products.price',
    //             'categories.name as category_name'
    //         )
    //         ->get();

    //     return view('pages.products', compact('products'));
    // }



    public function categoryCount()
    {
        $categories = DB::table('categories')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->select(
                'categories.name',
                DB::raw('COUNT(products.id) as total_products')
            )
            ->groupBy('categories.id', 'categories.name')
            ->get();

        return view('pages.category-count', compact('categories'));
    }



        public function filterByPrice()
        {
            $products = DB::table('products')
                ->whereBetween('price', [100, 500])
                ->orderBy('price', 'asc')
                ->get();

            return view('pages.price-filter', compact('products'));
        }


        public function eloquentIndex()
        {
            $products = Product::with(['category', 'tags'])
                ->paginate(10);

            return view('pages.eloquent-products', compact('products'));
        }

        public function create()
        {
            $product = new Product();
            $categories = Category::all();

            return view('products.create', compact('product', 'categories'));
        }


       
        public function store(StoreProductRequest $request)
        {

            $this->authorize('create', Product::class);

            $validated = $request->validated();

            // Logged-in user ki ID assign karo
            $validated['user_id'] = auth()->id();

            if ($request->hasFile('image')) {

                $imagePath = $request->file('image')
                    ->store('products', 'public');

                $validated['image'] = $imagePath;
            }

            Product::create($validated);

            return redirect()->route('products.index')
                ->with('success', 'Product created successfully!');
        }



        
       
        public function index(Request $request)
        {
            $sort = $request->query('sort');

            $sort = in_array($sort, ['asc', 'desc'], true) ? $sort : null;

            // Start product query
            $query = Product::with('category');

            // Normal user can see only their own products
            // Admin can see all products
            if (auth()->user()->role !== 'admin') {
                $query->where('user_id', auth()->id());
            }

            // Search, category filter and sorting
            $products = $query
                ->when($request->filled('search'), function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->search . '%');
                })
                ->when($request->filled('category_id'), function ($query) use ($request) {
                    $query->where('category_id', $request->category_id);
                })
                ->when($sort, function ($query) use ($sort) {
                    $query->orderBy('price', $sort);
                }, function ($query) {
                    $query->latest();
                })
                ->paginate(10)
                ->withQueryString();

            // Fetch categories
            $categories = Category::all();

            // Return view according to user role
            if (auth()->user()->role === 'admin') {
                return view('dashboard.products.index', compact('products', 'categories'));
            }

            return view('products.index', compact('products', 'categories'));
        }



        public function show(Product $product)
        {
             $this->authorize('view', $product);
            return view('products.show', compact('product'));
        }

        public function edit(Product $product)
        {

            $this->authorize('update', $product);
            $categories = Category::all();

            return view('products.edit', compact('product', 'categories'));
        }

        public function update(UpdateProductRequest $request, Product $product)
        {

            $this->authorize('update', $product);
            $validated = $request->validated();

            if ($request->hasFile('image')) {

                $newImage = $request->file('image')
                    ->store('products', 'public');

                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $validated['image'] = $newImage;
            }

            $product->update($validated);

            return redirect()->route('products.index')->with('success', 'Product updated successfully!');
        }

        public function destroy(Product $product)
        {

            $this->authorize('delete', $product);


            $productId = $product->id;
            $productName = $product->name;
            $deletedBy = auth()->id();

            // Delete product image from storage
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Delete product from database
            $product->delete();

            Log::info('Product deleted successfully', [
                'product_id' => $productId,
                'product_name' => $productName,
                'deleted_by' => $deletedBy,
            ]);

            return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
        }


}
