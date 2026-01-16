<?php

namespace App\Controllers;

use App\Models\DosenModel;

class DosenController extends BaseController
{
    protected $dosenModel;


    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        $data['dosens'] = $this->dosenModel->findAll();
        return view('users/dosen', $data);
    }

    public function store()
    {
        $this->dosenModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'nidn'     => $this->request->getPost('nidn'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()->to('/users/dosen')
            ->with('success', 'Dosen berhasil ditambahkan');
    }

    public function update()
    {
        $this->dosenModel->update(
            $this->request->getPost('id'),
            [
                'nama'  => $this->request->getPost('nama'),
                'email' => $this->request->getPost('email'),
                'nidn'  => $this->request->getPost('nidn'),
            ]
        );

        return redirect()->to('/users/dosen');
    }

    public function delete($id)
    {
        $this->dosenModel->delete($id);
        return redirect()->to('/users/dosen');
    }
}
