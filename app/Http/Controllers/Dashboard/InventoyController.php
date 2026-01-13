<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Inertia\Inertia;

class InventoyController extends Controller
{
    //
    public function index()
    {
        $products = Product::with([
            'variants' => function ($q) {
                $q->select('id', 'product_code', 'size');
            },
            'variants.lots' => function ($q) {
                $q->select('id', 'variant_id', 'available_quantity', 'unit_cost');
            },
        ])
            ->select('code', 'name')
            ->orderBy('name')
            ->paginate();

        $stats = [
            [
                'title' => 'Total',
                'value' => $products->total(),
                'description' => 'Total products',
            ],
        ];

        return Inertia::render('dashboard/inventory/index', [
            'products' => $products,
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        return Inertia::render('dashboard/inventory/create');
    }
}
