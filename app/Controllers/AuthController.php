<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $dosenModel;
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->userModel      = new UserModel();
        $this->dosenModel     = new DosenModel();
        $this->mahasiswaModel = new MahasiswaModel();
    }

    // Login Admin / Super Admin
    public function loginAdmin()
    {
        return view('auth/login_admin'); 
    }

    // Proses login admin
    public function loginProcessAdmin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel
            ->where('email', $email)
            ->whereIn('role', ['super_admin', 'admin'])
            ->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'nama'    => $user['nama'],
                'email'   => $user['email'],
                'role'    => $user['role'],
                'logged_in' => true
            ]);

            return redirect()->to($user['role'] === 'super_admin'
                ? '/dashboard/super-admin'
                : '/dashboard/admin');
        }

        return redirect()->back()->with('error', 'Email atau password salah');
    }

    // Login Dosen / Mahasiswa
    public function loginUser()
    {
        return view('auth/login_user'); 
    }

    public function loginProcessUser()
    {
        $username = $this->request->getPost('username'); // NIDN atau NPM
        $password = $this->request->getPost('password');

        // Cek Dosen
        $dosen = $this->dosenModel->where('nidn', $username)->first();
        if ($dosen && password_verify($password, $dosen['password'])) {
            session()->set([
                'dosen_id' => $dosen['id'],
                'nama'     => $dosen['nama'],
                'role'     => 'dosen',
                'logged_in'=> true
            ]);
            return redirect()->to('/dashboard/dosen');
        }

        // Cek Mahasiswa
        $mahasiswa = $this->mahasiswaModel->where('npm', $username)->first();
        if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
            session()->set([
                'mahasiswa_id' => $mahasiswa['id'],
                'nama'         => $mahasiswa['nama'],
                'role'         => 'mahasiswa',
                'logged_in'    => true
            ]);
            return redirect()->to('/dashboard/mahasiswa');
        }

        return redirect()->back()->with('error', 'Nomor identitas atau password salah');
    }

    // Logout Umum
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login/admin');
    }
}
