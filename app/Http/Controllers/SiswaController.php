<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * CREATE SISWA
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string',
            'nis'      => 'required|string|unique:siswa,nis',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat'   => 'nullable|string'
        ]);

        $siswa = Siswa::create($data);

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan',
            'data' => $siswa
        ], 201);
    }

    /**
     * READ SISWA (ALL / BY ID)
     */
    public function read(Request $request)
    {
        if ($request->has('id')) {
            $siswa = Siswa::with('kelas')->findOrFail($request->id);

            return response()->json([
                'data' => $siswa
            ]);
        }

        $siswa = Siswa::with('kelas')->get();

        return response()->json([
            'data' => $siswa
        ]);
    }

    /**
     * UPDATE SISWA
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:siswa,id'
        ]);

        $siswa = Siswa::findOrFail($request->id);

        $data = $request->validate([
            'nama'     => 'sometimes|required|string',
            'nis'      => 'sometimes|required|string|unique:siswa,nis,' . $siswa->id,
            'kelas_id' => 'sometimes|required|exists:kelas,id',
            'alamat'   => 'nullable|string'
        ]);

        $siswa->update($data);

        return response()->json([
            'message' => 'Data siswa berhasil diperbarui',
            'data' => $siswa
        ]);
    }

    /**
     * DELETE SISWA
     */
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:siswa,id'
        ]);

        $siswa = Siswa::findOrFail($request->id);
        $siswa->delete();

        return response()->json([
            'message' => 'Data siswa berhasil dihapus'
        ]);
    }
}
