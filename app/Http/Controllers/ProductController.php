<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        return "Product ID: " . $id;
    }

        public function index()
        {
            $products = [
                [
                    'name' => 'Laravel Course',
                    'description' => 'Learn Laravel from basics.',
                    'price' => 999
                ],
                [
                    'name' => 'PHP Course',
                    'description' => 'Learn PHP programming.',
                    'price' => 599
                ],
                [
                    'name' => 'MySQL Course',
                    'description' => 'Learn database management.',
                    'price' => 499
                ],
                [
                    'name' => 'React Course',
                    'description' => 'Learn React development.',
                    'price' => 1299
                ]
            ];

            return view('pages.products', compact('products'));
        }
}
