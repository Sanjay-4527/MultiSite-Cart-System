<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function site1(): JsonResponse
    {
        $products = [
            [ 'id' => 1, 'name' => 'Classic Red T-Shirt',   'price' => 499,  'site' => 'Site 1' ],
            [ 'id' => 2, 'name' => 'Ocean Blue T-Shirt',    'price' => 549,  'site' => 'Site 1' ],
            [ 'id' => 3, 'name' => 'Black Slim Jeans',      'price' => 1399, 'site' => 'Site 1' ],
            [ 'id' => 4, 'name' => 'Comfort Fit Jeans',     'price' => 1599, 'site' => 'Site 1' ],
            [ 'id' => 5, 'name' => 'Everyday Sneakers',     'price' => 1999, 'site' => 'Site 1' ],
            [ 'id' => 6, 'name' => 'Running Sneakers Pro',  'price' => 2499, 'site' => 'Site 1' ],
        ];

        return response()->json($products);
    }

    public function site2(): JsonResponse
    {
        $products = [
            [ 'id' => 101, 'name' => 'Smart Watch Lite',     'price' => 2999, 'site' => 'Site 2' ],
            [ 'id' => 102, 'name' => 'Smart Watch Pro',      'price' => 4499, 'site' => 'Site 2' ],
            [ 'id' => 103, 'name' => 'Wireless Earbuds',     'price' => 1699, 'site' => 'Site 2' ],
            [ 'id' => 104, 'name' => 'Noise Cancelling Buds','price' => 2499, 'site' => 'Site 2' ],
            [ 'id' => 105, 'name' => 'Travel Backpack 24L',  'price' => 1199, 'site' => 'Site 2' ],
            [ 'id' => 106, 'name' => 'Office Laptop Bag',    'price' => 1499, 'site' => 'Site 2' ],
        ];

        return response()->json($products);
    }
}
