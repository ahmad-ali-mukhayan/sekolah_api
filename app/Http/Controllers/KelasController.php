<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * CREATE KELAS
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            'nama'       => 'required|string',
            'keterangan' => 'nullable|string'
        ]);

        $kelas = Kelas::create($data);

        return response()->json([
            'message' => 'Data kelas berhasil ditambahkan',
            'data' => $kelas
        ], 201);
    }

    /**
     * READ KELAS (ALL / BY ID)
     */
    public function read(Request $request)
    {
        if ($request->has('id')) {
            $kelas = Kelas::findOrFail($request->id);

            return response()->json([
                'data' => $kelas
            ]);
        }

        $kelas = Kelas::all();

        return response()->json([
            'data' => $kelas
        ]);
    }

    /**
     * UPDATE KELAS
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:kelas,id'
        ]);

        $kelas = Kelas::findOrFail($request->id);

        $data = $request->validate([
            'nama'       => 'sometimes|required|string',
            'keterangan' => 'nullable|string'
        ]);

        $kelas->update($data);

        return response()->json([
            'message' => 'Data kelas berhasil diperbarui',
            'data' => $kelas
        ]);
    }

    /**
     * DELETE KELAS
     */
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:kelas,id'
        ]);

        $kelas = Kelas::findOrFail($request->id);
        $kelas->delete();

        return response()->json([
            'message' => 'Data kelas berhasil dihapus'
        ]);
    }
}
