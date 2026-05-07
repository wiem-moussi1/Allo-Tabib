<?php
namespace App\Controllers;

use Core\Controller;

class HomeController extends Controller {
    public function index() {
        $data = [
            'pageTitle' => 'Allo-Tabib - Bienvenue',
        ];
        $this->view('layouts/header', $data);
        $this->view('home', $data);
        $this->view('layouts/footer', $data);
    }
}