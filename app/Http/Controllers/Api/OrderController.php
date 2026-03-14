<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function salesReport()
    {
        $storeId = auth()->user()->store->id;
        $sales = \App\Models\OrderItem::whereHas('product', function ($query) use ($storeId) {
            $query->where('store_id', $storeId);
        })->get();

        return response()->json([
            'total_sales' => $sales->sum('price'),
            'total_items' => $sales->count(),
            'sales_by_product' => $sales->groupBy('product_name')->map(fn($group) => [
                'count' => $group->count(),
                'sum' => $group->sum('price'),
            ]),
        ]);
    }
}
