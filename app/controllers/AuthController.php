<?php
namespace App\Controllers;

use Core\Controller;
use Core\Database;

class AuthController extends Controller {

    // ── GET/POST /auth/login ────────────────────────────────
    public function login() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password =      $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Veuillez remplir tous les champs.';
            } else {
                $db   = Database::getInstance();
                $stmt = $db->prepare('SELECT * FROM `users` WHERE email = ? LIMIT 1');
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user->password)) {
                    $_SESSION['user_id']   = $user->id;
                    $_SESSION['role'] = $user->role;
                    $_SESSION['user_name'] = $user->firstName . ' ' . $user->lastName;

                    // Redirection selon le rôle
                    switch ($user->role) {
                        case 'Admin':   header('Location: ' . URLROOT . '/?url=admin/dashboard');   break;
                        case 'Doctor':  header('Location: ' . URLROOT . '/?url=doctor/dashboard');  break;
                        default:        header('Location: ' . URLROOT . '/?url=patient/dashboard'); break;
                    }
                    exit;
                } else {
                    $error = 'Email ou mot de passe incorrect.';
                }
            }
        }

        $data = [
            'pageTitle' => 'Connexion - Allo-Tabib',
            'error' => $error,
        ];
        
        $this->view('layouts/header', $data);
        $this->view('auth/login', $data);
        $this->view('layouts/footer', $data);
    }

    // ── GET/POST /auth/register ─────────────────────────────
    public function register() {
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['firstName'] ?? '');
            $lastName  = trim($_POST['lastName']  ?? '');
            $email     = trim($_POST['email']     ?? '');
            $password  =      $_POST['password']  ?? '';
            $confirm   =      $_POST['confirm_password'] ?? '';
            $role      =      $_POST['role']      ?? 'Patient';

            // Validation basique
            if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
                $error = 'Veuillez remplir tous les champs obligatoires.';
            } elseif ($password !== $confirm) {
                $error = 'Les mots de passe ne correspondent pas.';
            } elseif (strlen($password) < 8) {
                $error = 'Le mot de passe doit contenir au moins 8 caractères.';
            } elseif (!in_array($role, ['Patient', 'Doctor'])) {
                $error = 'Rôle invalide.';
            } else {
                $db = Database::getInstance();

                // Vérifier si l'email existe déjà
                $check = $db->prepare('SELECT id FROM `users` WHERE email = ? LIMIT 1');
                $check->execute([$email]);
                if ($check->fetch()) {
                    $error = 'Cette adresse e-mail est déjà utilisée.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    // Insérer dans users
                    $stmt = $db->prepare('INSERT INTO `users` (firstName, lastName, email, password, role) VALUES (?,?,?,?,?)');
                    $stmt->execute([$firstName, $lastName, $email, $hash, $role]);
                    $userId = $db->lastInsertId();

                    // Insérer dans la table spécifique
                    if ($role === 'Patient') {
                        $phone       = trim($_POST['phone']       ?? '');
                        $dateOfBirth = trim($_POST['dateOfBirth'] ?? '') ?: null;
                        $db->prepare('INSERT INTO patients (user_id, phone, dateOfBirth) VALUES (?,?,?)')
                           ->execute([$userId, $phone, $dateOfBirth]);
                    } elseif ($role === 'Doctor') {
                        $speciality = trim($_POST['speciality'] ?? '');
                        $phone      = trim($_POST['doc_phone']  ?? '');
                        $address    = trim($_POST['address']    ?? '');
                        $db->prepare('INSERT INTO doctors (user_id, speciality, phone, address) VALUES (?,?,?,?)')
                           ->execute([$userId, $speciality, $phone, $address]);
                    }

                    $success = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
                }
            }
        }

        $data = [
            'pageTitle' => 'Inscription - Allo-Tabib',
            'error' => $error,
            'success' => $success,
        ];
        
        $this->view('layouts/header', $data);
        $this->view('auth/register', $data);
        $this->view('layouts/footer', $data);
    }

    public function logout()
    {
        session_destroy();
        header('Location: ' . URLROOT . '/');
        exit;
    }
}