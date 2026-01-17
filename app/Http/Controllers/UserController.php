<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role; // <--- ini penting

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'opd'])
        // ❌ jangan tampilkan diri sendiri
        ->where('id', '!=', auth()->id())

        // ❌ jangan tampilkan user dengan role super-admin
        ->whereDoesntHave('roles', function ($q) {
            $q->where('name', 'super-admin');
        })

        ->latest()
        ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $user = auth()->user()->load('opd'); // optional tapi disarankan
        // Ambil semua role, kecuali role login user dan super-admin
        $roles = Role::pluck('name')
            ->filter(function ($role) use ($user) {
                return $role !== 'super-admin' && !$user->hasRole($role);
            });

        return view('users.create', [
            'user' => $user,
            'roles' => $roles,
            'opds' => Opd::all(),
        ]);
    }

    public function store(Request $request)
    {
        $opdRule = in_array($request->role, ['admin-opd'])
         ? 'required|exists:opds,id'   // role admin-opd wajib ada opd
         : 'nullable|exists:opds,id';  // role lain → tidak wajib atau kosongkan

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
            'opd_id' => $opdRule,
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            // ✅ PENTING
            'opd_id' => in_array($request->role, ['admin-opd'])
            ? $request->opd_id
            : null, // auth()->user()->opd_id,

            'password' => \Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat');
    }

    public function edit(User $user)
    {
        $user->load('opd'); // optional tapi disarankan

        // Ambil semua role, kecuali role login user dan super-admin
        // $roles = Role::pluck('name')
        //     ->filter(function ($role) {
        //         return $role !== 'super-admin' && !auth()->user()->hasRole('admin');
        //     });

        $roles = Role::pluck('name')->reject(function ($role) {
            // exclude super-admin
            if ($role === 'super-admin') {
                return true;
            }

            // exclude admin role jika user login bukan super-admin
            if ($role === 'admin' && !auth()->user()->hasRole('super-admin')) {
                return true;
            }

            return false;
        });

        return view('users.edit', [
            'user' => $user,
            'roles' => $roles,
            'opds' => Opd::all(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $opdRule = in_array($request->role, ['admin-opd'])
        ? 'required|exists:opds,id'   // role admin-opd wajib ada opd
        : 'nullable|exists:opds,id';  // role lain → tidak wajib atau kosongkan

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required',
            'opd_id' => $opdRule,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // max 2MB
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if (!in_array($request->role, ['admin-opd'])) { // selain admin-opd kosongkan opd_id
            $data['opd_id'] = null;
        } else {
            $data['opd_id'] = $request->opd_id;
        }

        //  if (auth()->user()->hasAnyRole(['super-admin','admin'])) {
        //      // SUPER ADMIN wajib kirim opd_id
        //      $data['opd_id'] = $request->opd_id;
        //  } else {
        //      // ADMIN OPD / OPERATOR → pakai opd sendiri
        //      $data['opd_id'] = auth()->user()->opd_id;
        // }

        if ($request->hasFile('avatar')) {
            $avatarName = time().'_'.$request->file('avatar')->getClientOriginalName();
            // $request->file('avatar')->storeAs('public/avatars', $avatarName);

            $request->file('avatar')->storeAs('avatars', $avatarName, 'public');

            $data['avatar'] = $avatarName;

            // Opsional: hapus avatar lama saat update
            if (isset($user) && $user->avatar) {
                Storage::delete('public/avatars/'.$user->avatar);
            }
        }

        $user->update($data);

        if ($request->filled('password')) {
            $user->update([
                'password' => \Hash::make($request->password),
            ]);
        }

        $user->syncRoles([$request->role]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        if ($user->hasRole('super-admin')) {
            abort(403, 'Super Admin tidak boleh dihapus');
        }

        $user->delete();

        return back()->with('success', 'User dihapus');
    }
}
