<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\apiResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\item;
use Illuminate\Http\Request;

class Itemcontroller extends Controller
{
    public function index()
    {
        $Item = item::all();
        return new apiResource($Item, true, 'List data items');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|unique:items,kode',
            'nama_barang' => 'required|string',
            'harga' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $Item = item::create($request->all());

        return new apiResource($Item, true, 'Data item berhasil ditambahkan');
    }

    public function show(item $item)
    {
        $item = item::findOrFail($item->id);
        return response()->json(['detail' => 'detail item'], 404);

        return new apiResource($item, true, 'Detail data item');
    }

    public function update(Request $request, $id)
    {
        $Item = item::findOrFail($id);
        $Item->update($request->all());
        return new apiResource($Item, true, 'Data item berhasil diupdate');
    }

    public function destroy($id)
    {
        $Item = item::destroy($id);
        return new apiResource( true, 'Data item berhasil dihapus', null);
    }

}
