<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/home');
    }

    public function adminProdutos()
    {
        if (session()->get('logado')) {
            return redirect()->to('/produtos');
        }

        return redirect()->to('/login?redirect=produtos');
    }
}
