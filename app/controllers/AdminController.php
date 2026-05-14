<?php
// app/controllers/AdminController.php
namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Database;

class AdminController extends Controller
{
    public function __construct()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Admin') {
            header('Location: ' . URLROOT . '/');
            exit;
        }
    }

    // ── Dashboard ───────────────────────────────────────────
    public function dashboard()
    {
        $db = Database::getInstance();

        $stats = [
            'totalUsers'        => $db->query("SELECT COUNT(*) FROM users WHERE role != 'Admin'")->fetchColumn(),
            'totalDoctors'      => $db->query('SELECT COUNT(*) FROM doctors')->fetchColumn(),
            'totalPatients'     => $db->query('SELECT COUNT(*) FROM patients')->fetchColumn(),
            'totalAppointments' => $db->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
            'newUsersToday'     => $db->query("SELECT COUNT(*) FROM users WHERE role != 'Admin' AND DATE(created_at)=CURDATE()")->fetchColumn(),
            'newUsersThisMonth' => $db->query("SELECT COUNT(*) FROM users WHERE role != 'Admin' AND DATE_FORMAT(created_at, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetchColumn(),
        ];

        $recentUsers = $db->query('SELECT * FROM users WHERE role != "Admin" ORDER BY id DESC LIMIT 8')->fetchAll();
        $recentAppointments = $db->query(
            "SELECT a.*, 
             CONCAT(pu.firstName,' ',pu.lastName) as patientName,
             CONCAT(du.firstName,' ',du.lastName) as doctorName
             FROM appointments a
             LEFT JOIN patients p ON a.patient_id = p.id
             LEFT JOIN users pu ON p.user_id = pu.id
             LEFT JOIN doctors d ON a.doctor_id = d.id
             LEFT JOIN users du ON d.user_id = du.id
             ORDER BY a.id DESC LIMIT 8"
        )->fetchAll();

        $data = [
            'pageTitle'           => 'Admin — Tableau de bord',
            'stats'               => $stats,
            'recentUsers'         => $recentUsers,
            'recentAppointments'  => $recentAppointments,
        ];

        $this->view('layouts/header', $data);
        $this->view('admin/dashboard', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Users list ──────────────────────────────────────────
    public function users($action = '', $id = null)
    {
        $db = Database::getInstance();
        $search     = trim($_GET['search'] ?? '');
        $roleFilter = $_GET['role'] ?? '';
        $success    = $_SESSION['flash_success'] ?? '';
        $error      = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $modalMode = '';
        $modalData = (object) [
            'id' => '',
            'firstName' => '',
            'lastName' => '',
            'email' => '',
            'role' => 'Patient',
            'phone' => '',
            'dateOfBirth' => '',
            'speciality' => '',
            'address' => '',
            'password' => '',
            'confirm_password' => '',
        ];
        $modalDeleteUser = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'save') {
                $id = $_POST['id'] ?? null;
                $modalData->id = $id;
                $modalData->firstName = trim($_POST['firstName'] ?? '');
                $modalData->lastName = trim($_POST['lastName'] ?? '');
                $modalData->email = trim($_POST['email'] ?? '');
                $modalData->role = $_POST['role'] ?? 'Patient';
                $modalData->dateOfBirth = trim($_POST['dateOfBirth'] ?? '');
                $modalData->speciality = trim($_POST['speciality'] ?? '');
                $modalData->address = trim($_POST['address'] ?? '');
                $modalData->phone = trim(($modalData->role === 'Doctor' ? ($_POST['doctor_phone'] ?? '') : ($_POST['patient_phone'] ?? '')));
                $modalData->password = $_POST['password'] ?? '';
                $modalData->confirm_password = $_POST['confirm_password'] ?? '';

                if (!$modalData->firstName || !$modalData->lastName || !$modalData->email || !$modalData->role) {
                    $error = 'Veuillez remplir tous les champs obligatoires.';
                }
                if (!$id && !$modalData->password) {
                    $error = 'Le mot de passe est requis pour créer un utilisateur.';
                }
                if ($modalData->password && $modalData->password !== $modalData->confirm_password) {
                    $error = 'Les mots de passe ne correspondent pas.';
                }
                if ($modalData->role === 'Doctor' && !$modalData->speciality) {
                    $error = 'La spécialité est requise pour un médecin.';
                }

                if (!$error) {
                    $checkSql = 'SELECT id FROM users WHERE email = ?';
                    $checkParams = [$modalData->email];
                    if ($id) {
                        $checkSql .= ' AND id != ?';
                        $checkParams[] = $id;
                    }
                    $stmt = $db->prepare($checkSql);
                    $stmt->execute($checkParams);
                    if ($stmt->fetch()) {
                        $error = 'Cette adresse e-mail est déjà utilisée.';
                    }
                }

                if (!$error) {
                    if ($id) {
                        $params = [$modalData->firstName, $modalData->lastName, $modalData->email, $modalData->role];
                        $sql = 'UPDATE users SET firstName = ?, lastName = ?, email = ?, role = ?';
                        if ($modalData->password) {
                            $sql .= ', password = ?';
                            $params[] = password_hash($modalData->password, PASSWORD_DEFAULT);
                        }
                        $sql .= ' WHERE id = ?';
                        $params[] = $id;
                        $db->prepare($sql)->execute($params);
                        $userId = $id;
                    } else {
                        $userPassword = password_hash($modalData->password, PASSWORD_DEFAULT);
                        $stmt = $db->prepare('INSERT INTO users (firstName, lastName, email, password, role) VALUES (?, ?, ?, ?, ?)');
                        $stmt->execute([$modalData->firstName, $modalData->lastName, $modalData->email, $userPassword, $modalData->role]);
                        $userId = $db->lastInsertId();
                    }

                    if ($modalData->role === 'Doctor') {
                        $doctorStmt = $db->prepare('SELECT id FROM doctors WHERE user_id = ?');
                        $doctorStmt->execute([$userId]);
                        $existingDoctor = $doctorStmt->fetch();
                        if ($existingDoctor) {
                            $db->prepare('UPDATE doctors SET speciality = ?, phone = ?, address = ? WHERE user_id = ?')
                               ->execute([$modalData->speciality, $modalData->phone, $modalData->address, $userId]);
                        } else {
                            $db->prepare('INSERT INTO doctors (user_id, speciality, phone, address) VALUES (?, ?, ?, ?)')
                               ->execute([$userId, $modalData->speciality, $modalData->phone, $modalData->address]);
                        }
                        $db->prepare('DELETE FROM patients WHERE user_id = ?')->execute([$userId]);
                    } else {
                        $patientStmt = $db->prepare('SELECT id FROM patients WHERE user_id = ?');
                        $patientStmt->execute([$userId]);
                        $existingPatient = $patientStmt->fetch();
                        if ($existingPatient) {
                            $db->prepare('UPDATE patients SET phone = ?, dateOfBirth = ? WHERE user_id = ?')
                               ->execute([$modalData->phone, $modalData->dateOfBirth ?: null, $userId]);
                        } else {
                            $db->prepare('INSERT INTO patients (user_id, phone, dateOfBirth) VALUES (?, ?, ?)')
                               ->execute([$userId, $modalData->phone, $modalData->dateOfBirth ?: null]);
                        }
                        $db->prepare('DELETE FROM doctors WHERE user_id = ?')->execute([$userId]);
                    }

                    $_SESSION['flash_success'] = $id ? 'Utilisateur mis à jour.' : 'Utilisateur créé.';
                    $this->redirect('/?url=admin/users');
                } else {
                    $modalMode = $id ? 'edit' : 'create';
                }
            } elseif ($action === 'delete' && $id) {
                $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
                $stmt->execute([$id]);
                $_SESSION['flash_success'] = 'Utilisateur supprimé.';
                $this->redirect('/?url=admin/users');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if ($action === 'create') {
                $modalMode = 'create';
            } elseif ($action === 'edit' && $id) {
                $stmt = $db->prepare('SELECT * FROM users WHERE id = ? AND role != "Admin"');
                $stmt->execute([$id]);
                $user = $stmt->fetch();
                if ($user) {
                    $modalMode = 'edit';
                    $modalData->id = $user->id;
                    $modalData->firstName = $user->firstName;
                    $modalData->lastName = $user->lastName;
                    $modalData->email = $user->email;
                    $modalData->role = $user->role;

                    if ($user->role === 'Doctor') {
                        $doctorStmt = $db->prepare('SELECT * FROM doctors WHERE user_id = ?');
                        $doctorStmt->execute([$user->id]);
                        $doctor = $doctorStmt->fetch();
                        if ($doctor) {
                            $modalData->speciality = $doctor->speciality;
                            $modalData->phone = $doctor->phone;
                            $modalData->address = $doctor->address;
                        }
                    } else {
                        $patientStmt = $db->prepare('SELECT * FROM patients WHERE user_id = ?');
                        $patientStmt->execute([$user->id]);
                        $patient = $patientStmt->fetch();
                        if ($patient) {
                            $modalData->phone = $patient->phone;
                            $modalData->dateOfBirth = $patient->dateOfBirth;
                        }
                    }
                } else {
                    $this->redirect('/?url=admin/users');
                }
            } elseif ($action === 'delete' && $id) {
                $stmt = $db->prepare('SELECT * FROM users WHERE id = ? AND role != "Admin"');
                $stmt->execute([$id]);
                $modalDeleteUser = $stmt->fetch();
                if ($modalDeleteUser) {
                    $modalMode = 'delete';
                } else {
                    $this->redirect('/?url=admin/users');
                }
            }
        }

        if ($roleFilter === 'Admin') {
            $sql = 'SELECT * FROM users WHERE role = ?';
            $params = [$roleFilter];
        } else {
            $sql    = "SELECT * FROM users WHERE role != 'Admin'";
            $params = [];
            if ($search) {
                $sql .= ' AND (firstName LIKE ? OR lastName LIKE ? OR email LIKE ?)';
                $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
            }
            if ($roleFilter) {
                $sql .= ' AND role = ?';
                $params[] = $roleFilter;
            }
            $sql .= ' ORDER BY id DESC';
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $users = $stmt->fetchAll();

        $data = [
            'pageTitle'      => 'Utilisateurs — Admin',
            'users'          => $users,
            'search'         => $search,
            'roleFilter'     => $roleFilter,
            'success'        => $success,
            'error'          => $error,
            'modalMode'      => $modalMode,
            'modalData'      => $modalData,
            'modalDeleteUser'=> $modalDeleteUser,
        ];

        $this->view('layouts/header', $data);
        $this->view('admin/users', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Delete user ─────────────────────────────────────────
    public function deleteUser($id)
    {
        $db   = Database::getInstance();
        $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = 'Utilisateur supprimé.';
        $this->redirect('/?url=admin/users');
    }

    // ── Doctors list ─────────────────────────────────────────
    public function doctors($action = '', $id = null)
    {
        $db = Database::getInstance();
        $doctorModel = $this->model('Doctor');
        $doctors = $doctorModel->getAllWithDetails();
        $success = $_SESSION['flash_success'] ?? '';
        $error = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $modalMode = '';
        $modalData = (object) [
            'id' => '',
            'firstName' => '',
            'lastName' => '',
            'email' => '',
            'speciality' => '',
            'phone' => '',
            'address' => '',
            'password' => '',
            'confirm_password' => '',
        ];
        $modalDeleteDoctor = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'save') {
                $id = $_POST['id'] ?? null;
                $modalData->id = $id;
                $modalData->firstName = trim($_POST['firstName'] ?? '');
                $modalData->lastName = trim($_POST['lastName'] ?? '');
                $modalData->email = trim($_POST['email'] ?? '');
                $modalData->speciality = trim($_POST['speciality'] ?? '');
                $modalData->phone = trim($_POST['phone'] ?? '');
                $modalData->address = trim($_POST['address'] ?? '');
                $modalData->password = $_POST['password'] ?? '';
                $modalData->confirm_password = $_POST['confirm_password'] ?? '';

                if (!$id || !$modalData->firstName || !$modalData->lastName || !$modalData->email || !$modalData->speciality) {
                    $error = 'Veuillez remplir tous les champs obligatoires.';
                }
                if ($modalData->password && $modalData->password !== $modalData->confirm_password) {
                    $error = 'Les mots de passe ne correspondent pas.';
                }

                if (!$error) {
                    $doctorStmt = $db->prepare('SELECT user_id FROM doctors WHERE id = ?');
                    $doctorStmt->execute([$id]);
                    $doctorRow = $doctorStmt->fetch();
                    if (!$doctorRow) {
                        $error = 'Médecin introuvable.';
                    }
                }

                if (!$error) {
                    $userId = $doctorRow->user_id;
                    $checkSql = 'SELECT id FROM users WHERE email = ? AND id != ?';
                    $checkStmt = $db->prepare($checkSql);
                    $checkStmt->execute([$modalData->email, $userId]);
                    if ($checkStmt->fetch()) {
                        $error = 'Cette adresse e-mail est déjà utilisée.';
                    }
                }

                if (!$error) {
                    $params = [$modalData->firstName, $modalData->lastName, $modalData->email];
                    $sql = 'UPDATE users SET firstName = ?, lastName = ?, email = ?';
                    if ($modalData->password) {
                        $sql .= ', password = ?';
                        $params[] = password_hash($modalData->password, PASSWORD_DEFAULT);
                    }
                    $sql .= ' WHERE id = ?';
                    $params[] = $userId;
                    $db->prepare($sql)->execute($params);

                    $db->prepare('UPDATE doctors SET speciality = ?, phone = ?, address = ? WHERE user_id = ?')
                       ->execute([$modalData->speciality, $modalData->phone, $modalData->address, $userId]);

                    $_SESSION['flash_success'] = 'Médecin mis à jour.';
                    $this->redirect('/?url=admin/doctors');
                } else {
                    $modalMode = 'edit';
                }
            } elseif ($action === 'delete' && $id) {
                $stmt = $db->prepare('SELECT user_id FROM doctors WHERE id = ?');
                $stmt->execute([$id]);
                $doc = $stmt->fetch();
                if ($doc) {
                    $db->prepare('DELETE FROM users WHERE id = ?')->execute([$doc->user_id]);
                    $_SESSION['flash_success'] = 'Médecin supprimé.';
                }
                $this->redirect('/?url=admin/doctors');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if ($action === 'edit' && $id) {
                $stmt = $db->prepare(
                    'SELECT d.id, d.user_id, d.speciality, d.phone, d.address, u.firstName, u.lastName, u.email
                     FROM doctors d
                     LEFT JOIN users u ON d.user_id = u.id
                     WHERE d.id = ?'
                );
                $stmt->execute([$id]);
                $doc = $stmt->fetch();
                if ($doc) {
                    $modalMode = 'edit';
                    $modalData->id = $doc->id;
                    $modalData->firstName = $doc->firstName;
                    $modalData->lastName = $doc->lastName;
                    $modalData->email = $doc->email;
                    $modalData->speciality = $doc->speciality;
                    $modalData->phone = $doc->phone;
                    $modalData->address = $doc->address;
                }
            } elseif ($action === 'delete' && $id) {
                $stmt = $db->prepare(
                    'SELECT d.id, u.firstName, u.lastName
                     FROM doctors d
                     LEFT JOIN users u ON d.user_id = u.id
                     WHERE d.id = ?'
                );
                $stmt->execute([$id]);
                $modalDeleteDoctor = $stmt->fetch();
                if ($modalDeleteDoctor) {
                    $modalMode = 'delete';
                }
            }
        }

        $doctors = $doctorModel->getAllWithDetails();

        $data = [
            'pageTitle' => 'Médecins — Admin',
            'doctors'   => $doctors,
            'success'   => $success,
            'error'     => $error,
            'modalMode' => $modalMode,
            'modalData' => $modalData,
            'modalDeleteDoctor' => $modalDeleteDoctor,
        ];

        $this->view('layouts/header', $data);
        $this->view('admin/doctors', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Delete doctor ────────────────────────────────────────
    public function deleteDoctor($id)
    {
        $db   = Database::getInstance();
        // Get user_id first
        $stmt = $db->prepare('SELECT user_id FROM doctors WHERE id = ?');
        $stmt->execute([$id]);
        $doc = $stmt->fetch();
        if ($doc) {
            $db->prepare('DELETE FROM users WHERE id = ?')->execute([$doc->user_id]);
        }
        $_SESSION['flash_success'] = 'Médecin supprimé.';
        $this->redirect('/?url=admin/doctors');
    }

    // ── All appointments ─────────────────────────────────────
    public function appointments()
    {
        $db     = Database::getInstance();
        $filter = $_GET['status'] ?? '';

        $sql    = "SELECT a.*,
                   CONCAT(pu.firstName,' ',pu.lastName) as patientName,
                   CONCAT(du.firstName,' ',du.lastName) as doctorName
                   FROM appointments a
                   LEFT JOIN patients p ON a.patient_id = p.id
                   LEFT JOIN users pu ON p.user_id = pu.id
                   LEFT JOIN doctors d ON a.doctor_id = d.id
                   LEFT JOIN users du ON d.user_id = du.id";
        $params = [];
        if ($filter) {
            $sql .= ' WHERE LOWER(a.status) = ?';
            $params[] = $filter;
        }
        $sql .= ' ORDER BY a.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $appointments = $stmt->fetchAll();

        $data = [
            'pageTitle'    => 'Rendez-vous — Admin',
            'appointments' => $appointments,
            'statusFilter' => $filter,
        ];

        $this->view('layouts/header', $data);
        $this->view('admin/appointments', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Statistiques ─────────────────────────────────────────
    public function stats()
    {
        $db = Database::getInstance();

        $rawByMonth = $db->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as cnt
             FROM users
             WHERE role != 'Admin'
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY month DESC
             LIMIT 6"
        );
        $rawByMonth->execute();
        $rawByMonth = $rawByMonth->fetchAll();

        $monthCounts = [];
        foreach ($rawByMonth as $row) {
            $monthCounts[$row->month] = $row->cnt;
        }

        $byMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = (new \DateTime("first day of -{$i} month"))->format('Y-m');
            $byMonth[] = (object)[
                'month' => $month,
                'cnt' => $monthCounts[$month] ?? 0,
            ];
        }

        $doctorPerformance = $db->prepare(
            "SELECT d.id, CONCAT(u.firstName,' ',u.lastName) AS doctorName, d.speciality,
                    COUNT(a.id) AS appointmentCount
             FROM doctors d
             LEFT JOIN users u ON d.user_id = u.id
             LEFT JOIN appointments a ON a.doctor_id = d.id
             GROUP BY d.id
             ORDER BY appointmentCount DESC"
        );
        $doctorPerformance->execute();
        $doctorPerformance = $doctorPerformance->fetchAll();

        $data = [
            'pageTitle'           => 'Statistiques — Admin',
            'byMonth'             => $byMonth,
            'doctorPerformance'   => $doctorPerformance,
        ];

        $this->view('layouts/header', $data);
        $this->view('admin/stats', $data);
        $this->view('layouts/footer', $data);
    }

    public function doctorStats($doctorId)
    {
        $db = Database::getInstance();

        $stmt = $db->prepare(
            "SELECT d.id, CONCAT(u.firstName,' ',u.lastName) AS doctorName, d.speciality, d.address, u.email
             FROM doctors d
             LEFT JOIN users u ON d.user_id = u.id
             WHERE d.id = ?"
        );
        $stmt->execute([$doctorId]);
        $doctor = $stmt->fetch();
        if (!$doctor) {
            $this->redirect('/?url=admin/doctors');
        }

        $statusCounts = $db->prepare(
            "SELECT LOWER(status) as status, COUNT(*) as cnt
             FROM appointments
             WHERE doctor_id = ?
             GROUP BY LOWER(status)"
        );
        $statusCounts->execute([$doctorId]);
        $statusCounts = $statusCounts->fetchAll();
        $statusSummary = [];
        foreach ($statusCounts as $row) {
            $statusSummary[$row->status] = $row->cnt;
        }

        $rawByMonth = $db->prepare(
            "SELECT DATE_FORMAT(date, '%Y-%m') as month, COUNT(*) as cnt
             FROM appointments
             WHERE doctor_id = ?
             GROUP BY DATE_FORMAT(date, '%Y-%m')
             ORDER BY month DESC
             LIMIT 6"
        );
        $rawByMonth->execute([$doctorId]);
        $rawByMonth = $rawByMonth->fetchAll();

        $monthCounts = [];
        foreach ($rawByMonth as $row) {
            $monthCounts[$row->month] = $row->cnt;
        }

        $byMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = (new \DateTime("first day of -{$i} month"))->format('Y-m');
            $byMonth[] = (object)[
                'month' => $month,
                'cnt' => $monthCounts[$month] ?? 0,
            ];
        }

        $data = [
            'pageTitle'        => 'Stats médecin — Admin',
            'doctor'           => $doctor,
            'statusSummary'    => $statusSummary,
            'appointmentsByMonth' => $byMonth,
        ];

        $this->view('layouts/header', $data);
        $this->view('admin/doctor_stats', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Profile ─────────────────────────────────────────────
    public function profile()
    {
        $db      = Database::getInstance();
        $userId  = Auth::getUser();
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['firstName'] ?? '');
            $lastName  = trim($_POST['lastName']  ?? '');
            $email     = trim($_POST['email']      ?? '');
            $newPw     = $_POST['new_password']   ?? '';
            $confirmPw = $_POST['confirm_password'] ?? '';

            if ($newPw && $newPw !== $confirmPw) {
                $error = 'Les mots de passe ne correspondent pas.';
            } elseif ($newPw && strlen($newPw) < 8) {
                $error = 'Mot de passe trop court (min. 8 caractères).';
            } else {
                if ($newPw) {
                    $hash = password_hash($newPw, PASSWORD_DEFAULT);
                    $db->prepare('UPDATE users SET firstName=?,lastName=?,email=?,password=? WHERE id=?')
                       ->execute([$firstName, $lastName, $email, $hash, $userId]);
                } else {
                    $db->prepare('UPDATE users SET firstName=?,lastName=?,email=? WHERE id=?')
                       ->execute([$firstName, $lastName, $email, $userId]);
                }
                $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                $success = 'Profil mis à jour.';
            }
        }

        $user = $db->prepare('SELECT * FROM users WHERE id=?');
        $user->execute([$userId]);
        $user = $user->fetch();

        $data = [
            'pageTitle' => 'Profil — Admin',
            'user'      => $user,
            'profile'   => (object)[],
            'error'     => $error,
            'success'   => $success,
        ];

        $this->view('layouts/header', $data);
        $this->view('shared/profile', $data);
        $this->view('layouts/footer', $data);
    }
}