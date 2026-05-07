<?php
namespace Core;

class Controller {
    /**
     * Charge une vue depuis app/views/
     * Exemple : $this->view('auth/login', ['error' => '...'])
     */
    public function view(string $view, array $data = []) {
        // Rend les données disponibles comme variables
        extract($data);

        $file = APPROOT . '/views/' . $view . '.php';
        if (file_exists($file)) {
            require_once $file;
        } else {
            die('Vue introuvable : ' . htmlspecialchars($view));
        }
    }

    /**
     * Charge un modèle
     */
    public function model(string $model) {
        $file = APPROOT . '/models/' . $model . '.php';
        if (file_exists($file)) {
            require_once $file;
            $class = '\\App\\Models\\' . $model;
            return new $class();
        } else {
            die('Modèle introuvable : ' . htmlspecialchars($model));
        }
    }

    /**
     * Redirige vers une URL
     */
    public function redirect(string $url) {
        header('Location: ' . URLROOT . $url);
        exit;
    }
}