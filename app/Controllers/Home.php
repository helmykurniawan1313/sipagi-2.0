<?php

namespace App\Controllers;

class Home extends BaseController
{
public function index() {
    $data = [
        'title' => 'SIPAGI | Home',
        'page'  => 'home' // Set this to home
    ];
    return view('pages/home', $data);
}
}