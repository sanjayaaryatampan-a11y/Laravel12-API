<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Item;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        return response()->json(Invoice::with('items')->get());
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $invoice = Invoice::create([
            'no_nota' => $request->no_nota,
            'tanggal' => $request->tanggal,
            'total_harga' => $request->total_harga,
        ]);

        foreach ($request->items as $item) {
            $itemData = Item::find($item['item_kode']);
            $invoice->items()->attach($item['item_kode'], [
                'jumlah' => $item['jumlah'],
                'total_harga' => $itemData->harga * $item['jumlah'],
            ]);
        }
        return response()->json($invoice, 201);
    }

    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return response()->json($invoice);
    }
}
