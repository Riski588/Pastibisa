<?php

namespace App\Http\Controllers;

use App\Models\Volunfield;
use Illuminate\Http\Request;

class VolunfieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $volunfields = Volunfield::all();
        return view('admin.volunfield.index', compact('volunfields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.volunfield.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'desc' => 'required'
        ], [
            'name.required' => 'Nama harus diisi',
            'desc.required' => 'Deskripsi harus diisi'
        ]);

        $createData = Volunfield::create([
            'name' => $request->name,
            'desc' => $request->desc
        ]);
        if ($createData) {
            return redirect()->route('admin.volunfields.index')->with('success', 'Berhasil tambah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Volunfield $volunfield)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $volunfield = Volunfield::find($id);
        return view('admin.volunfield.edit', compact('volunfield'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'desc' => 'required'
        ], [
            'name.required' => 'Nama harus diisi',
            'desc.required' => 'Deskripsi harus diisi'
        ]);

        $updateData = Volunfield::where('id', $id)->update([
            'name' => $request->name,
            'desc' => $request->desc
        ]);

        if ($updateData) {
            return redirect()->route('admin.volunfields.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Volunfield::where('id', $id)->forceDelete();
        return redirect()->route('admin.volunfields.index')->with('success', 'Berhasil hapus data!');
    }
}
