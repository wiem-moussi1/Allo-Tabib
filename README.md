# Allo-Tabib

## Description
Ce projet Allo-Tabib permet de mettre en relation les patients et les médecins pour faciliter la prise de rendez-vous et la communication.

## Architecture
Le projet est organisé selon le modèle MVC (Model-View-Controller) en PHP avec MySQL, HTML, CSS et JavaScript.

## Structure des dossiers
- `app/`
  - `controllers/` : contrôleurs PHP qui gèrent les actions utilisateur et la logique.
  - `models/` : classes de modèle pour la base de données et les règles métiers.
  - `views/` : templates d’interface utilisateur HTML/PHP.
- `core/`
  - `App.php` : routeur et configuration MVC.
  - `Controller.php` : classe de base pour les contrôleurs.
  - `Model.php` : classe de base pour les modèles.
  - `Database.php` : connexion PDO vers MySQL.
- `config/`
  - `config.php` : paramètres de connexion à MySQL.
- `public/`
  - `index.php` : point d’entrée de l’application.
  - `css/` : styles CSS.
  - `js/` : scripts JavaScript.
  - `images/` : images et ressources graphiques.
- `database/`
  - `migrations/` : scripts SQL de création des tables.
  - `seeds/` : données d’exemple et scripts d’initialisation.
- `storage/`
  - `logs/` : fichiers journaux.

## Chapitres du projet
1. `Connexion / Authentification`
2. `Inscription`
3. `Consultation des disponibilités`
4. `Prise de rendez-vous`
5. `Annulation de rendez-vous`
6. `Gestion des avis`
7. `Statistiques utilisateur`
8. `Gestion de profil`
9. `Validation rendez-vous (médecin)`
10. `Supervision système (admin)`

## Base de données
- Utiliser MySQL avec `phpMyAdmin`.
- Le script de création des tables se trouve dans `database/migrations/create_tables.sql`.

## Démarrage
1. Copier ce dossier dans `www` de Laragon.
2. Configurer `config/config.php` si nécessaire.
3. Importer `database/migrations/create_tables.sql` avec phpMyAdmin.
4. Ouvrir `http://localhost/Allo-Tabib/public/`.


admin
admin@alloTabib.com
Admin1234

docteur :
test@doctor.com
12345678

patient :
test@test.com
12345678

## 📁 Schéma de la structure des dossiers et fichiers

```text
Allo-Tabib/
├── app/
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── PatientController.php
│   │   ├── DoctorController.php
│   │   └── AdminController.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Patient.php
│   │   ├── Doctor.php
│   │   ├── Appointment.php
│   │   ├── Availability.php
│   │   └── Review.php
│   └── views/
│       ├── layouts/
│       │   ├── header.php
│       │   └── footer.php
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── patient/
│       │   ├── dashboard.php
│       │   ├── appointments.php
│       │   └── profile.php
│       ├── doctor/
│       │   ├── dashboard.php
│       │   ├── availabilities.php
│       │   └── appointments.php
│       └── admin/
│           ├── dashboard.php
│           └── users.php
├── config/
│   └── config.php
├── core/
│   ├── App.php
│   ├── Controller.php
│   ├── Model.php
│   └── Database.php
├── database/
│   ├── migrations/
│      └── create_tables.sql
│   
├── public/
│   ├── index.php
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   └── images/
└── README.md
```

---

## 🔄 Communication entre les composants

1. index.php
   - point d’entrée HTTP
   - charge App.php, Controller.php, Model.php, config.php

2. App.php
   - analyse l’URL
   - choisit le bon contrôleur (`HomeController`, `PatientController`, `DoctorController`, `AdminController`, etc.)
   - appelle la méthode demandée du contrôleur

3. `app/controllers/*.php`
   - reçoivent la requête
   - utilisent les modèles pour lire/écrire les données
   - renvoient une vue avec des données

4. `app/models/*.php`
   - héritent de Model.php
   - utilisent Database.php pour se connecter à MySQL
   - exécutent les requêtes SQL

5. `app/views/*.php`
   - affichent l’interface HTML
   - incluent `layouts/header.php` et `layouts/footer.php`
   - utilisent style.css et app.js

6. config.php
   - contient les paramètres de connexion MySQL
   - utilisé par Database.php

7. Database.php
   - crée une instance PDO
   - permet aux modèles de communiquer avec MySQL / phpMyAdmin

---

## 🧠 Diagramme de flux simplifié

```mermaid
flowchart TD
    A[Browser] --> B[public/index.php]
    B --> C[core/App.php]
    C --> D[app/controllers/*Controller.php]
    D --> E[app/models/*.php]
    E --> F[core/Database.php]
    F --> G[MySQL / phpMyAdmin]
    D --> H[app/views/*.php]
    H --> I[public/css/style.css<br>public/js/app.js]
    H --> A
```

---

## 💡 Résumé

- public : accès externe, front controller
- core : moteur MVC, routeur, base modèle, DB
- controllers : logique métier et actions utilisateur
- models : accès aux données
- views : affichage HTML/CSS/JS
- database : structure BD et scripts d’installation

Si tu veux, je peux aussi te donner un schéma UML du workflow entre patient/docteur/admin.