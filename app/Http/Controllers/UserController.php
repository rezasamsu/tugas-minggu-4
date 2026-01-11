<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    protected $user;

    public function __construct()
    {
       $this->user = new User();
    }

    public function store(Request $request) {
        // validasi sederhana
        $request->validate([
            'nama' => 'required|string|max:100',
            'umur' => 'required|integer|min:1',
            'kota' => 'required|string|max:100', ]);

            // simpan ke database
            User::create([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'kota' => $request->kota,
            ]);

            return redirect()->route('user-list')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit(Request $request, $id)   {
        $request->validate([
            'nama' => 'required|string|max:100',
            'umur' => 'required|integer|min:1',
            'kota' => 'required|string|max:100', ]);

        $user = User::find($id);
        $user->update([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'kota' => $request->kota,
        ]);

        return redirect()->route('user-list')->with('success', 'User berhasil diupdate!');
    }

    public function delete($id) {
        $user = User::find($id);
        $user->delete();

        return redirect() ->route('user-list')->with('success', 'data berhasil dihapus');
    }
}
