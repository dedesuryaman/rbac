<?php
namespace App\Http\Controllers;

use App\Models\Opd;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $opds = Opd::latest()->paginate(10);
        return view('opds.index', compact('opds'));
    }

    public function create()
    {
        return view('opds.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:opds,nama',
            'kode' => 'required|unique:opds,kode'
        ]);

        Opd::create($request->all());

        return redirect()->route('opds.index')->with('success','OPD berhasil dibuat');
    }

    public function edit(Opd $opd)
    {
        return view('opds.edit', compact('opd'));
    }

    public function update(Request $request, Opd $opd)
    {
        $request->validate([
            'nama' => 'required|unique:opds,nama,'.$opd->id,
            'kode' => 'required|unique:opds,kode,'.$opd->id
        ]);

        $opd->update($request->all());

        return redirect()->route('opds.index')->with('success','OPD berhasil diperbarui');
    }

    public function destroy(Opd $opd)
    {
        $opd->delete();
        return back()->with('success','OPD berhasil dihapus');
    }
}