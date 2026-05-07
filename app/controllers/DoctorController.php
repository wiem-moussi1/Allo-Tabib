<?php
namespace App\Controllers;

use Core\Controller;
use Core\Auth;

class DoctorController extends Controller
{
    private $doctorModel;

    public function __construct()
    {
        $this->doctorModel = $this->model('Doctor');
    }

    public function list()
    {
        $doctors = $this->doctorModel->getAllWithDetails();

        $data = [
            'pageTitle' => 'Médecins - Allo-Tabib',
            'doctors' => $doctors,
        ];

        $this->view('layouts/header', $data);
        $this->view('doctor/list', $data);
        $this->view('layouts/footer', $data);
    }

    public function availabilities($doctorId)
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::isLoggedIn()) {
            header('Location: ' . URLROOT . '/?url=auth/login');
            exit;
        }

        $doctor = $this->doctorModel->getById($doctorId);
        $availabilities = $this->doctorModel->getAvailabilities($doctorId);

        $data = [
            'pageTitle' => 'Disponibilités - ' . $doctor['firstName'] . ' ' . $doctor['lastName'],
            'doctor' => $doctor,
            'availabilities' => $availabilities,
        ];

        $this->view('layouts/header', $data);
        $this->view('doctor/availabilities', $data);
        $this->view('layouts/footer', $data);
    }
}
