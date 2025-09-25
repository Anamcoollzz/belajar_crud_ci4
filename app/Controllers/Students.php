<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Student;
use CodeIgniter\HTTP\ResponseInterface;

class Students extends BaseController
{
    public function index()
    {
        $model = new Student();
        $data['students'] = $model->findAll();
        return view('students/index', $data);
    }

    public function new()
    {
        helper(['form', 'url']);
        return view('students/form', [
            'is_edit' => false,
        ]);
    }

    public function create()
    {
        helper(['form', 'url']);

        // Jika form disubmit
        if ($this->request->getMethod() === 'POST') {
            // Validasi data
            $rules = [
                'name' => 'required|min_length[3]|max_length[100]',
                'address' => 'required|min_length[5]',
            ];

            if ($this->validate($rules)) {
                $model = new Student();

                // Ambil data dari form
                $data = [
                    'name' => $this->request->getPost('name'),
                    'address' => $this->request->getPost('address'),
                ];

                // Simpan data ke database
                $model->save($data);

                // Redirect ke halaman daftar mahasiswa dengan pesan sukses
                return redirect()->to('/students')->with('success', 'Data mahasiswa berhasil disimpan.');
            } else {
                // Jika validasi gagal, kembali ke form dengan error
                return view('students/form', [
                    'validation' => $this->validator,
                ]);
            }
        }

        // Tampilkan form jika request bukan POST
        return view('students/form');
    }

    public function show($action, $id = null)
    {
        helper(['form', 'url']);
        $model = new Student();
        $data['student'] = $model->find($id);
        $data['is_edit'] = ($action === 'edit');

        if ($action === 'delete') {
            if ($data['student']) {
                $model->delete($id);
                return redirect()->to('/students')->with('success', 'Data mahasiswa berhasil dihapus.');
            } else {
                throw new \CodeIgniter\Exceptions\PageNotFoundException("Mahasiswa dengan ID $id tidak ditemukan.");
            }
        }

        if (!$data['student']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Mahasiswa dengan ID $id tidak ditemukan.");
        }

        return view('students/form', $data);
    }

    public function update($id)
    {
        helper(['form', 'url']);

        $model = new Student();
        $student = $model->find($id);

        if (!$student) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Mahasiswa dengan ID $id tidak ditemukan.");
        }

        // Jika form disubmit
        if ($this->request->getMethod() === 'POST') {
            // Validasi data
            $rules = [
                'name' => 'required|min_length[3]|max_length[100]',
                'address' => 'required|min_length[5]',
            ];

            if ($this->validate($rules)) {
                // Ambil data dari form
                $data = [
                    'id' => $id,
                    'name' => $this->request->getPost('name'),
                    'address' => $this->request->getPost('address'),
                ];

                // Update data di database
                $model->save($data);

                // Redirect ke halaman daftar mahasiswa dengan pesan sukses
                return redirect()->to('/students')->with('success', 'Data mahasiswa berhasil diperbarui.');
            } else {
                // Jika validasi gagal, kembali ke form dengan error
                return view('students/form', [
                    'validation' => $this->validator,
                    'student' => $student,
                    'is_edit' => true,
                ]);
            }
        }

        // Tampilkan form jika request bukan POST
        return view('students/form', [
            'student' => $student,
            'is_edit' => true,
        ]);
    }
}
