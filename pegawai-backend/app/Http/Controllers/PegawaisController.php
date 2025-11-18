<?php

namespace App\Http\Controllers;

use App\Models\pegawais;
use Illuminate\Http\Request;

class PegawaisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawais = Pegawais::all();
        return response()->json($pegawais);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gaji' => 'required|integer',
            
        ]);

        $pegawais = pegawais::create($validated);
        
        return response()->json([
            'massage' => 'Data pegawai berhasil ditambahkan ',
            'data'=> $pegawais
        ], 201);
       

    }

    /**
     * Display the specified resource.
     */
    public function show(pegawais $pegawais)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(pegawais $pegawais)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, pegawais $pegawais,$id)
    {
        $pegawais = pegawais::findOrFail($id);

         $validated = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'jabatan' => 'sometimes|string|max:255',
            'gaji' => 'sometimes|integer',
            
        ]);

        $pegawais -> update($validated);

        return response()->json([
            'massage' => 'Data pegawai berhasil diupdate ',
            'data'=> $pegawais
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(pegawais $pegawais,$id)
    {
        $pegawais = pegawais::findOrFail($id);
        $pegawais->delete();

        return response()->json([
             'massage' => 'Data pegawai berhasil dihapus ',
        ]);

    }
}
