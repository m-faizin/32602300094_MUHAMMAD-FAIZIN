<?php
namespace App\Controllers;
use App\Controllers\BaseController;

class Profil extends BaseController
{
    public function index()
    {
        return view('faizin_32602300094');
    }

     public function profil()
    {
        return view('profil', ['title' => 'Profil Singkat']);
    }

    public function skill()
    {
        return view('skill', ['title' => 'Pengalaman & Skill']);
    }
}
?>