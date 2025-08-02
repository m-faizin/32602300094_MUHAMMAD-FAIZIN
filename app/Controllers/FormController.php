<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FormController extends Controller
{
    public function index()
    {
        return view('form_view');
    }

    public function submit()
    {
        $data = [
            'nama'              => $this->request->getPost('nama'),
            'nim'               => $this->request->getPost('nim'),
            'kelas'             => $this->request->getPost('kelas'),
            'matakuliah'        => $this->request->getPost('matakuliah'),
            'dosen_pengampu'    => $this->request->getPost('dosen_pengampu'),
            'asisten_praktikum' => $this->request->getPost('asisten_praktikum'),
        ];

        return view('hasil_view', $data);
    }
}
