<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        return view('data-guru', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip'     => 'required',
            'nama'    => 'required',
            'mapel'   => 'required',
            'telepon' => 'required',
        ]);

        Guru::create([
            'nip'     => $request->nip,
            'nama'    => $request->nama,
            'mapel'   => $request->mapel,
            'telepon' => $request->telepon,
        ]);

        return redirect()->route('guru.index');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('edit-guru', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nip'     => 'required',
            'nama'    => 'required',
            'mapel'   => 'required',
            'telepon' => 'required',
        ]);

        $guru = Guru::findOrFail($id);
        $guru->update([
            'nip'     => $request->nip,
            'nama'    => $request->nama,
            'mapel'   => $request->mapel,
            'telepon' => $request->telepon,
        ]);

        return redirect()->route('guru.index');
    }

    public function destroy($id)
    {
        Guru::findOrFail($id)->delete();
        return redirect()->route('guru.index');
    }
}
