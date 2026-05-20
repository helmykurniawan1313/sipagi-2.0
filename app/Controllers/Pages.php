<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function home()
    {
        $data = [
            'title' => 'Home SIPAGI'
        ];
        return view('/Pages/home', $data);
    }
    public function about()
    {
        $data = [
            'title' => 'Tentang'
        ];
        return view('/Pages/about', $data);
    }
    public function konsul()
    {
        $data = [
            'title' => 'Konsultasi'
        ];
        return view('/Pages/konsul', $data);
    }
}
