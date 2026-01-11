<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profiles;

class MenuController extends Controller
{
    private $user;

    public function __construct()
    {
       $this->user = new User();
    }

    public function home () {
        return view('home');
    }

    public function about() {
        return view('about');
    }

    public function userList () {
        $data = User::all();
        $profiles = Profiles::all();

        return view('list_user', compact('data', 'profiles'));

    }

    public function addUser() {
        return view('add_user');
    }

    public function userDetail($id) {
        $data = User::find($id);
        $nama = $data->nama;
        $umur = $data->umur;
        $kota = $data->kota;

        return view('user_detail', compact('id', 'nama', 'umur', 'kota'));
    }

    public function editUser($id) {
         $data = User::find($id);
        $nama = $data->nama;
        $umur = $data->umur;
        $kota = $data->kota;

        return view('edit_user', compact('id', 'nama', 'umur', 'kota'));
    }
}
