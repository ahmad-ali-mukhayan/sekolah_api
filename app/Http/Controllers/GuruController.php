<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * CREATE GURU
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            'nama'           => 'required|string',
            'email'          => 'required|email|unique:guru,email',
            'mata_pelajaran' => 'nullable|string'
        ]);

        $guru = Guru::create($data);

        return response()->json([
            'message' => 'Data guru berhasil ditambahkan',
            'data' => $guru
        ], 201);
    }

    /**
     * READ GURU (ALL / BY ID)
     */
    public function read(Request $request)
    {
        if ($request->has('id')) {
            $guru = Guru::findOrFail($request->id);

            return response()->json([
                'data' => $guru
            ]);
        }

        $guru = Guru::all();

        return response()->json([
            'data' => $guru
        ]);
    }

    /**
     * UPDATE GURU
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:guru,id'
        ]);

        $guru = Guru::findOrFail($request->id);

        $data = $request->validate([
            'nama'           => 'sometimes|required|string',
            'email'          => 'sometimes|required|email|unique:guru,email,' . $guru->id,
            'mata_pelajaran' => 'nullable|string'
        ]);

        $guru->update($data);

        return response()->json([
            'message' => 'Data guru berhasil diperbarui',
            'data' => $guru
        ]);
    }

    /**
     * DELETE GURU
     */
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:guru,id'
        ]);

        $guru = Guru::findOrFail($request->id);
        $guru->delete();

        return response()->json([
            'message' => 'Data guru berhasil dihapus'
        ]);
    }
}
