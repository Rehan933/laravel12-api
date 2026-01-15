<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\apiResource;
use Illuminate\Support\Facades\Validator;
use App\Models\invoice;
use App\Models\item;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Invoicecontroller extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_nota' => 'required|string',
            'tanggal' => 'required|date',
            'total_harga' => 'required|numeric',
            'items' => 'required|array',
            'items.*.kode' => 'required|exists:items,kode',
            'items.*.jumlah' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $Invoice = invoice::create([
            'no_nota' => $request->no_nota,
            'tanggal' => $request->tanggal,
            'total_harga' => $request->total_harga,
        ]);

     foreach ($request->items as $item ) {
            $ItemData = item::where('kode', $item['kode'])->firstOrFail();
            $Invoice->items()->attach($ItemData->id, [
                'jumlah' => $item['jumlah'],
                'total_harga' => $ItemData->harga * $item['jumlah'],
            ]);

        }

        return new apiResource( true, 'Data invoice berhasil ditambahkan', $Invoice);
    }

    public function show($id)
    {
        $Invoice = invoice::with('items')->findOrFail($id);
        return new apiResource(true, 'Detail data invoice', $Invoice);
    }

}
