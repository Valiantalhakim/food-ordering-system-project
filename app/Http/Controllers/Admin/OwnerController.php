<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OwnerController extends Controller
{
    public function update(Request $request)
    {
        $owner = Auth::user();
        if ($owner->role !== 'owner') abort(403);
        $data = $request->validate([
            'username' => 'required|string|max:50|unique:users,username,'.$owner->id,
            'nama_lengkap' => 'required|string|max:191',
            'password' => 'nullable|string|min:6',
        ]);
        $owner->username = $data['username'];
        $owner->nama_lengkap = $data['nama_lengkap'];
        if (!empty($data['password'])) {
            $owner->password = Hash::make($data['password']);
        }
        $owner->save();
        return back()->with('success', 'Profil owner diperbarui');
    }
}
