<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private $filePath = 'products.json';

    public function index()
    {
        $products = $this->getProducts();

        usort($products, function ($a, $b) {
            return strtotime($b['datetime_submitted']) - strtotime($a['datetime_submitted']);
        });

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        $products = $this->getProducts();

        $products[] = [
            'id' => uniqid(),
            'product_name' => $request->product_name,
            'quantity' => (int)$request->quantity,
            'price' => (float)$request->price,
            'datetime_submitted' => now()->format('Y-m-d H:i:s')
        ];

        Storage::disk('local')->put(
            $this->filePath,
            json_encode($products, JSON_PRETTY_PRINT)
        );

        return response()->json([
            'success' => true
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        $products = $this->getProducts();

        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['product_name'] = $request->product_name;
                $product['quantity'] = (int)$request->quantity;
                $product['price'] = (float)$request->price;
            }
        }

        Storage::disk('local')->put(
            $this->filePath,
            json_encode($products, JSON_PRETTY_PRINT)
        );

        return response()->json([
            'success' => true
        ]);
    }

    private function getProducts()
    {
        if (!Storage::disk('local')->exists($this->filePath)) {
            return [];
        }

        $content = Storage::disk('local')->get($this->filePath);

        return json_decode($content, true) ?? [];
    }
}
