<?php

namespace App\Http\Controllers;

use App\Models\PaymentCategory;
use Illuminate\Http\Request;

class PaymentCategoryController extends Controller
{
    public function index()
    {
        $categories = PaymentCategory::all();
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:once,monthly',
            'amount' => 'required|numeric|min:0',
        ]);

        $category = PaymentCategory::create($request->all());

        return response()->json([
            'message' => 'Payment category created successfully',
            'data' => $category
        ], 201);
    }

    public function show($id)
    {
        $category = PaymentCategory::findOrFail($id);
        return response()->json($category);
    }

    public function update(Request $request, $id)
    {
        $category = PaymentCategory::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string',
            'type' => 'sometimes|required|in:once,monthly',
            'amount' => 'sometimes|required|numeric|min:0',
        ]);

        $category->update($request->all());

        return response()->json([
            'message' => 'Payment category updated successfully',
            'data' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = PaymentCategory::findOrFail($id);
        $category->delete();

        return response()->json([
            'message' => 'Payment category deleted successfully'
        ]);
    }
}