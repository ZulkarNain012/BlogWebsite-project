<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function show($id)
    {
        return "Product ID: " . $id;
    }

    public function index()
    {
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                'categories.name as category_name'
            )
            ->get();

        return view('pages.products', compact('products'));
    }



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


}
