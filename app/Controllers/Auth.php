<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function proses()
    {
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = sha1($this->request->getPost('password'));

        $user = $model
            ->where('username',$username)
            ->where('password',$password)
            ->first();

        if($user){

            session()->set('login', true);
            session()->set('user', $user['username']);

            return redirect()->to('/admin');
        }

        return redirect()->back()->with('error','Username / Password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}