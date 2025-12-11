<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
//memanggil model
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Data User',
            'sub_title' => '',
            'data_user' => User::all(),
        );
        //title digunakan u/ memberi judul halaman
        // data user u/membuat variable dari array
        // digunakan u/ menampilkan ewspon dengan view
        // file yg dipanggil berapa di folder view
        // masuk ke backend->admin->user
        // list.blade.php
        //$data membawa array yg sydah dibuat
        return view('backend.admin.user.list', $data);
    }
    public function create()
    {
        $data = array(
            'title' => 'Data User',
            'sub_title' => 'Tambah',
        );
        return view('backend.admin.user.create', $data);
    }
    public function store(Request $request)
    {
        $user = new User();
        $user->name =$request->input('name');
        $user->email =$request->input('email');
        $user->password =Hash::make($request->input('password'));
        $user->role =$request->input('role');

        if($user->save()){
            session()->flash('true','Data berhasil di simpan');
        } else{
            session()->flash('false','Data gagal di simpan');
        }
        return redirect('/user');
    }
    public function edit(string $id)
    {
        $data = array(
            'title' => 'Data User',
            'sub_title' => 'Edit',
            'dt_user' => User::find($id),
        );
        return view('backend.admin.user.edit', $data);
    }
    public function update(Request $request, string $id)
    {
        $user = User::find($id);
        $user->name =$request->input('name');
        $user->email =$request->input('email');
        $user->role =$request->input('role');

        if(!empty($request->input('password'))){
            $user->password =Hash::make($request->input('password'));
        } 
        if($user->update()){
            session()->flash('true','Data berhasil di update');
        } else{
            session()->flash('false','Data gagal di update');
        }
        return redirect('/user');
    }
    public function destroy(string $id)
    {
        $user=User::find($id);
    if($user->delete()){
        session()->flash('true','Data berhasil di hapus');
    } else{
        session()->flash('false','Data gagal di hapus');
    }
    return redirect('/user');
}
}

