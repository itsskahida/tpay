<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // List semua transaksi
    public function index()
    {
        return Transaction::with(['category','academicYear'])->get();
    }

    // Buat transaksi baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|string',
            'category_id' => 'required|exists:payment_categories,id',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer',
            'amount' => 'required|integer',
            'status' => 'in:pending,paid',
            'payment_method' => 'nullable|in:bank,cash',
            'paid_at' => 'nullable|date',
            'academic_year_id' => 'nullable|exists:academic_years,id'
        ]);

        $transaction = Transaction::create($data);
        return response()->json($transaction, 201);
    }

    // Update transaksi (misal bayar)
    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'status' => 'in:pending,paid',
            'payment_method' => 'nullable|in:bank,cash',
            'paid_at' => 'nullable|date',
        ]);

        $transaction->update($data);
        return response()->json($transaction);
    }

    // Hapus transaksi
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(['message' => 'Deleted']);
    }
}