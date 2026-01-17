<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Super admin lihat semua
        $projects = $user->hasAnyRole(['super-admin', 'admin'])
            ? Project::latest()->paginate(10)
            : Project::where('opd_id', $user->opd_id)->latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $data = ['opds' => Opd::all()];

        return view('projects.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:projects,kode',
            'deskripsi' => 'nullable',
            'opd_id' => 'required',
        ]);

        Project::create([
            'nama' => $request->nama,
            'kode' => $request->kode,
            'deskripsi' => $request->deskripsi,
            'opd_id' => $request->opd_id, // auth()->user()->opd_id ?? $request->opd_id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dibuat');
    }

    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        $opds = Opd::all();

        return view('projects.edit', compact('project', 'opds'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:projects,kode,'.$project->id,
            'deskripsi' => 'nullable',
        ]);

        $project->update($request->all());

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil diperbarui');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProject($project);
        $project->delete();

        return back()->with('success', 'Proyek berhasil dihapus');
    }

    private function authorizeProject(Project $project)
    {
        $user = auth()->user();
        if (!$user->hasAnyRole(['super-admin', 'admin']) && $project->opd_id != $user->opd_id) {
            abort(403, 'Akses ditolak');
        }
    }
}
