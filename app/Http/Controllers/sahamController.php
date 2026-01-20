<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\saham;

class sahamController extends Controller
{
    public function index()
    {
        $saham = Saham::paginate(5); // 5 data per halaman
        return view('saham.index', compact('saham'));
    }

    public function create()
    {
        return view('saham.create');
    }

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'perusahaan' => 'required',
        'tentang' => 'required',
    ]);

    Saham::create($request->all());
    return redirect('/saham')->with('success', 'Data saham berhasil ditambahkan 🚀');
}

    public function edit($id)
    {
        $saham = Saham::find($id);
        return view('saham.edit', compact('saham'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'nama' => 'required',
        'perusahaan' => 'required',
        'tentang' => 'required',
    ]);
        $saham = Saham::find($id);
        $saham->update($request->all());
        return redirect('/saham')->with('success', 'Data saham berhasil diupdate 📈');
    }

    public function destroy($id)
    {
        $saham = Saham::find($id);
        $saham->delete();
        return redirect('/saham')->with('success', 'Data saham berhasil dihapus 💀');
    } 

}
