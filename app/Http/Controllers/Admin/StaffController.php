<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'owner') abort(403);
        $staff = User::where('role', 'staff')->orderByDesc('created_at')->get();
        $owner = Auth::user();
        return view('admin.staff', compact('staff', 'owner'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') abort(403);
        $data = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'nama_lengkap' => 'required|string|max:191',
            'password' => 'required|string|min:6',
        ]);
        User::create([
            'username' => $data['username'],
            'nama_lengkap' => $data['nama_lengkap'],
            'password' => Hash::make($data['password']),
            'role' => 'staff',
            'is_active' => true,
        ]);
        return back()->with('success', 'Staff berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'owner') abort(403);
        $user = User::where('role', 'staff')->findOrFail($id);
        $data = $request->validate([
            'username' => 'required|string|max:50|unique:users,username,'.$user->id,
            'nama_lengkap' => 'required|string|max:191',
            'password' => 'nullable|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);
        $update = [
            'username' => $data['username'],
            'nama_lengkap' => $data['nama_lengkap'],
            'is_active' => $request->boolean('is_active'),
        ];
        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }
        $user->update($update);
        return back()->with('success', 'Staff berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'owner') abort(403);
        $user = User::where('role', 'staff')->findOrFail($id);
        $user->delete();
        return back()->with('success', 'Staff berhasil dihapus');
    }
}
