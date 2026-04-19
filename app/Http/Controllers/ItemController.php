<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    private $items = [
        ["id" => 1, "nama" => "Laptop", "harga" => 10000],
        ["id" => 2, "nama" => "Mouse", "harga" => 200]
    ];

    public function index()
    {
        return response()->json($this->items);
    }

    public function show($id)
    {
        foreach ($this->items as $item) {
            if ($item['id'] == $id) {
                return response()->json($item);
            }
        }

        return response()->json([
            "message" => "Item dengan ID $id tidak ditemukan"
        ], 404);
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'harga' => 'required|numeric'
    ]);

    return response()->json([
        "message" => "Item berhasil ditambahkan",
        "data" => $request->all()
    ]);
}

    public function update(Request $request, $id)
    {
        return response()->json([
            "message" => "Item $id berhasil diupdate",
            "data" => $request->all()
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            "message" => "Item $id berhasil dihapus"
        ]);
    }
}