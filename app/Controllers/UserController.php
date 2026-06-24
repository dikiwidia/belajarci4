<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new \App\Models\UsersModel();
        $data['users'] = $userModel->findAll();
        return view('user/index', compact('data'));
    }

    public function create()
    {
        return view('user/create');
    }

    public function store()
    {
        $userModel = new \App\Models\UsersModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $userModel->insert($data);
        // "INSERT INTO users (nama, email, password, created_at, updated_at) VALUES (...)" will be executed
        return redirect()->to('/user');
    }

    public function edit($id)
    {
        $userModel = new \App\Models\UsersModel();
        $data['user'] = $userModel->find($id);
        return view('user/edit', compact('data'));
    }

    public function update($id)
    {
        $userModel = new \App\Models\UsersModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $userModel->update($id, $data);
        // "UPDATE users SET nama = ..., email = ..., password = ..., updated_at = ... WHERE id = $id" will be executed
        return redirect()->to('/user');
    }

    public function delete($id)
    {
        $userModel = new \App\Models\UsersModel();
        $userModel->delete($id);
        // "DELETE FROM users WHERE id = $id" will be executed
        return redirect()->to('/user');
    }
}
