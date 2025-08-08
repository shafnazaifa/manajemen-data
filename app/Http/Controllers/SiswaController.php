<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
   
    public function index() 
    {
        $data = Siswa::all();
        return view('siswa.index', compact('data'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        Siswa::create($request->all());
    return redirect()->route('siswa.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $siswa = Siswa::find($id);
    return view('siswa.edit', compact('siswa'));

    }

    public function update(Request $request, string $id)
    {
       $siswa = Siswa::find($id);
    $siswa->update($request->all());
    return redirect()->route('siswa.index')->with('success', 'Data berhasil diupdate!'); 
    }

    public function destroy(string $id)
    {
        Siswa::find($id)->delete();
    return redirect()->route('siswa.index')->with('success', 'Data berhasil dihapus!');
    }
}
