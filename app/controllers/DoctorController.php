<?php
// app/controllers/DoctorController.php
namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Database;
use PDO;

class DoctorController extends Controller
{
    private $doctorModel;

    public function __construct()
    {
        $this->doctorModel = $this->model('Doctor');
    }

    // ── Public: list doctors ─────────────────────────────────
    public function list()
    {
        $doctors = $this->doctorModel->getAllWithDetails();
        $data    = ['pageTitle' => 'Médecins — Allo-Tabib', 'doctors' => $doctors];
        $this->view('layouts/header', $data);
        $this->view('doctor/list', $data);
        
    }

    // ── Public: doctor availabilities (for patients to book) ─
    public function availabilities($doctorId = null)
    {
        if (!$doctorId) {
            $this->redirect('/?url=doctor/list');
        }
        if (!Auth::isLoggedIn()) {
            header('Location: ' . URLROOT . '/?url=auth/login');
            exit;
        }
        $doctor         = $this->doctorModel->getById($doctorId);
        $availabilities = $this->doctorModel->getAvailabilities($doctorId);
        $data = [
            'pageTitle'      => 'Disponibilités — ' . ($doctor['firstName'] ?? '') . ' ' . ($doctor['lastName'] ?? ''),
            'doctor'         => $doctor,
            'availabilities' => $availabilities,
        ];
        $this->view('layouts/header', $data);
        $this->view('doctor/availabilities_public', $data);
        
    }

    // ── Doctor: dashboard ────────────────────────────────────
    public function dashboard()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Doctor') { $this->redirect('/'); }

        $db      = Database::getInstance();
        $userId  = Auth::getUser();

        // Get doctor id
        $stmt = $db->prepare('SELECT id FROM doctors WHERE user_id = ?');
        $stmt->execute([$userId]);
        $doctorRow = $stmt->fetch();
        $doctorId  = $doctorRow->id ?? 0;

        $stats = [
            'pendingAppointments' => 0,
            'confirmedToday'      => 0,
            'totalPatients'       => 0,
            'averageRating'       => 0,
            'totalReviews'        => 0,
        ];

        // Proper stats queries
        $s = $db->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND LOWER(status)='pending'");
        $s->execute([$doctorId]);
        $stats['pendingAppointments'] = $s->fetchColumn();

        $s = $db->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND LOWER(status)='confirmed' AND DATE(created_at)=CURDATE()");
        $s->execute([$doctorId]);
        $stats['confirmedToday'] = $s->fetchColumn();

        $s = $db->prepare("SELECT COUNT(DISTINCT patient_id) FROM appointments WHERE doctor_id=?");
        $s->execute([$doctorId]);
        $stats['totalPatients'] = $s->fetchColumn();

        $s = $db->prepare("SELECT AVG(r.rating), COUNT(r.id) FROM reviews r INNER JOIN appointments a ON r.appointment_id=a.id WHERE a.doctor_id=?");
        $s->execute([$doctorId]);
        $row = $s->fetch(PDO::FETCH_NUM);
        $stats['averageRating'] = round($row[0] ?? 0, 1);
        $stats['totalReviews']  = $row[1] ?? 0;

        $s = $db->prepare(
            "SELECT a.*, LOWER(a.status) as status, av.date, av.startTime, av.endTime,
             CONCAT(pu.firstName,' ',pu.lastName) as patientName
             FROM appointments a
             LEFT JOIN availabilities av ON a.availability_id = av.id
             LEFT JOIN patients p ON a.patient_id = p.id
             LEFT JOIN users pu ON p.user_id = pu.id
             WHERE a.doctor_id=? AND av.date >= CURDATE()
             ORDER BY av.date ASC, av.startTime ASC
             LIMIT 10"
        );
        $s->execute([$doctorId]);
        $upcomingAppointments = $s->fetchAll();

        // Appointments by status (for donut chart)
$s = $db->prepare("SELECT LOWER(status) as status, COUNT(*) as cnt FROM appointments WHERE doctor_id=? GROUP BY status");
$s->execute([$doctorId]);
$statusRows = $s->fetchAll(PDO::FETCH_ASSOC);
$appointmentsByStatus = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
foreach ($statusRows as $r) {
    if (isset($appointmentsByStatus[$r['status']])) {
        $appointmentsByStatus[$r['status']] = (int)$r['cnt'];
    }
}

// Appointments per day — last 7 days (for line chart)
$s = $db->prepare("
    SELECT DATE(av.date) as day, COUNT(*) as cnt
    FROM appointments a
    LEFT JOIN availabilities av ON a.availability_id = av.id
    WHERE a.doctor_id = ?
      AND av.date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
      AND av.date <= CURDATE()
    GROUP BY DATE(av.date)
    ORDER BY day ASC
");
$s->execute([$doctorId]);
$dayRows = $s->fetchAll(PDO::FETCH_ASSOC);

// Build a full 7-day array (fill gaps with 0)
$last7 = [];
for ($i = 6; $i >= 0; $i--) {
    $last7[date('Y-m-d', strtotime("-$i days"))] = 0;
}
foreach ($dayRows as $r) {
    if (isset($last7[$r['day']])) {
        $last7[$r['day']] = (int)$r['cnt'];
    }
}

        $data = [
            'pageTitle'            => 'Tableau de bord — Médecin',
            'stats'                => $stats,
            'upcomingAppointments' => $upcomingAppointments,
            'appointmentsByStatus' => $appointmentsByStatus,   // ← nouveau
    'last7'                => $last7,      
        ];

        $this->view('layouts/header', $data);
        $this->view('doctor/dashboard', $data);
        
    }

    // ── Doctor: manage own availabilities ───────────────────
    public function manageAvailabilities()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Doctor') { $this->redirect('/'); }

        $db      = Database::getInstance();
        $userId  = Auth::getUser();
        $stmt    = $db->prepare('SELECT id FROM doctors WHERE user_id = ?');
        $stmt->execute([$userId]);
        $doctorId = $stmt->fetch()->id ?? 0;

        $error   = $_SESSION['flash_error'] ?? '';
        $success = $_SESSION['flash_success'] ?? '';
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $date      = $_POST['date']      ?? '';
            $startTime = $_POST['startTime'] ?? '';
            $endTime   = $_POST['endTime']   ?? '';

            if (empty($date) || empty($startTime) || empty($endTime)) {
                $error = 'Tous les champs sont obligatoires.';
            } elseif ($startTime >= $endTime) {
                $error = 'L\'heure de fin doit être après l\'heure de début.';
            } else {
                $ins = $db->prepare('INSERT INTO availabilities (doctor_id, date, startTime, endTime, isBooked) VALUES (?,?,?,?,0)');
                $ins->execute([$doctorId, $date, $startTime, $endTime]);
                $success = 'Créneau ajouté avec succès.';
            }
        }

        $s = $db->prepare('SELECT av.*, a.id as appointment_id, a.status, CONCAT(pu.firstName,\' \',pu.lastName) as patientName FROM availabilities av LEFT JOIN appointments a ON av.id = a.availability_id LEFT JOIN patients p ON a.patient_id = p.id LEFT JOIN users pu ON p.user_id = pu.id WHERE av.doctor_id=? AND av.date >= CURDATE() ORDER BY av.date, av.startTime');
        $s->execute([$doctorId]);
        $availabilities = $s->fetchAll(\PDO::FETCH_ASSOC);

        $data = [
            'pageTitle'      => 'Mes disponibilités — Médecin',
            'availabilities' => $availabilities,
            'error'          => $error,
            'success'        => $success,
        ];

        $this->view('layouts/header', $data);
        $this->view('doctor/availabilities', $data);
        
    }

    // ── Doctor: delete availability ─────────────────────────
    public function deleteAvailability($id)
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Doctor') { $this->redirect('/'); }

        $db     = Database::getInstance();
        $userId = Auth::getUser();
        
        // Get doctor ID
        $stmt = $db->prepare('SELECT id FROM doctors WHERE user_id = ?');
        $stmt->execute([$userId]);
        $doctorId = $stmt->fetch()->id ?? 0;
        
        // Verify ownership and delete only if not booked
        $s = $db->prepare('DELETE FROM availabilities WHERE id=? AND doctor_id=? AND isBooked=0');
        $result = $s->execute([$id, $doctorId]);
        
        if ($s->rowCount() > 0) {
            $_SESSION['flash_success'] = 'Créneau supprimé avec succès.';
        } else {
            $_SESSION['flash_error'] = 'Impossible de supprimer ce créneau (il est peut-être réservé ou n\'existe pas).';
        }
        
        $this->redirect('/?url=doctor/manageAvailabilities');
    }

    // ── Doctor: appointments list ────────────────────────────
    public function appointments()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Doctor') { $this->redirect('/'); }

        $db      = Database::getInstance();
        $userId  = Auth::getUser();
        $stmt    = $db->prepare('SELECT id FROM doctors WHERE user_id = ?');
        $stmt->execute([$userId]);
        $doctorId    = $stmt->fetch()->id ?? 0;
        $statusFilter = $_GET['status'] ?? '';
        $success      = $_SESSION['flash_success'] ?? '';
        unset($_SESSION['flash_success']);

        $sql    = "SELECT a.*, LOWER(a.status) as status, av.date, av.startTime, av.endTime,
                   CONCAT(pu.firstName,' ',pu.lastName) as patientName
                   FROM appointments a
                   LEFT JOIN availabilities av ON a.availability_id = av.id
                   LEFT JOIN patients p ON a.patient_id = p.id
                   LEFT JOIN users pu ON p.user_id = pu.id
                   WHERE a.doctor_id=?";
        $params = [$doctorId];
        if ($statusFilter) {
            $sql .= ' AND LOWER(a.status) = ?';
            $params[] = $statusFilter;
        }
        $sql .= ' ORDER BY av.date DESC, av.startTime DESC';

        $s = $db->prepare($sql);
        $s->execute($params);
        $appointments = $s->fetchAll();

        $data = [
            'pageTitle'    => 'Mes rendez-vous — Médecin',
            'appointments' => $appointments,
            'statusFilter' => $statusFilter,
            'success'      => $success,
        ];

        $this->view('layouts/header', $data);
        $this->view('doctor/appointments', $data);
        
    }

    // ── Doctor: confirm appointment ──────────────────────────
    public function confirmAppointment($id)
    {
        Auth::redirectIfNotLoggedIn();
        $db = Database::getInstance();
        $db->prepare("UPDATE appointments SET status='CONFIRMED' WHERE id=?")->execute([$id]);
        $_SESSION['flash_success'] = 'Rendez-vous confirmé.';
        $this->redirect('/?url=doctor/appointments');
    }

    // ── Doctor: cancel appointment ───────────────────────────
    public function cancelAppointment($id)
    {
        Auth::redirectIfNotLoggedIn();
        $db = Database::getInstance();
        // Free the slot
        $s = $db->prepare('SELECT availability_id FROM appointments WHERE id=?');
        $s->execute([$id]);
        $row = $s->fetch();
        if ($row) {
            $db->prepare('UPDATE availabilities SET isBooked=0 WHERE id=?')->execute([$row->availability_id]);
        }
        $db->prepare("UPDATE appointments SET status='CANCELLED' WHERE id=?")->execute([$id]);
        $_SESSION['flash_success'] = 'Rendez-vous annulé.';
        $this->redirect('/?url=doctor/appointments');
    }

    // ── Doctor: complete appointment ─────────────────────────
    public function completeAppointment($id)
    {
        Auth::redirectIfNotLoggedIn();
        $db = Database::getInstance();
        $db->prepare("UPDATE appointments SET status='COMPLETED' WHERE id=?")->execute([$id]);
        $_SESSION['flash_success'] = 'Rendez-vous marqué comme terminé.';
        $this->redirect('/?url=doctor/appointments');
    }

    // ── Doctor: reviews ──────────────────────────────────────
    public function reviews()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Doctor') { $this->redirect('/'); }

        $db     = Database::getInstance();
        $userId = Auth::getUser();
        $stmt   = $db->prepare('SELECT id FROM doctors WHERE user_id = ?');
        $stmt->execute([$userId]);
        $doctorId = $stmt->fetch()->id ?? 0;

        $s = $db->prepare(
            "SELECT r.*, CONCAT(pu.firstName,' ',pu.lastName) as patientName
             FROM reviews r
             INNER JOIN appointments a ON r.appointment_id = a.id
             INNER JOIN patients p ON a.patient_id = p.id
             INNER JOIN users pu ON p.user_id = pu.id
             WHERE a.doctor_id = ?
             ORDER BY r.id DESC"
        );
        $s->execute([$doctorId]);
        $reviews = $s->fetchAll();

        $avg = $db->prepare("SELECT AVG(r.rating), COUNT(r.id) FROM reviews r INNER JOIN appointments a ON r.appointment_id=a.id WHERE a.doctor_id=?");
        $avg->execute([$doctorId]);
        $avgRow = $avg->fetch(PDO::FETCH_NUM);

        // Distribution
        $dist = [];
        for ($i = 1; $i <= 5; $i++) {
            $q = $db->prepare("SELECT COUNT(*) FROM reviews r INNER JOIN appointments a ON r.appointment_id=a.id WHERE a.doctor_id=? AND r.rating=?");
            $q->execute([$doctorId, $i]);
            $dist[$i] = $q->fetchColumn();
        }

        $data = [
            'pageTitle'           => 'Avis patients — Médecin',
            'reviews'             => $reviews,
            'averageRating'       => round($avgRow[0] ?? 0, 1),
            'totalReviews'        => $avgRow[1] ?? 0,
            'ratingDistribution'  => $dist,
        ];

        $this->view('layouts/header', $data);
        $this->view('doctor/reviews', $data);
        
    }

    // ── Doctor: profile ──────────────────────────────────────
    public function profile()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Doctor') { $this->redirect('/'); }

        $db      = Database::getInstance();
        $userId  = Auth::getUser();
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName  = trim($_POST['firstName'] ?? '');
            $lastName   = trim($_POST['lastName']  ?? '');
            $email      = trim($_POST['email']     ?? '');
            $speciality = trim($_POST['speciality'] ?? '');
            $phone      = trim($_POST['phone']     ?? '');
            $address    = trim($_POST['address']   ?? '');
            $newPw      = $_POST['new_password']   ?? '';
            $confirmPw  = $_POST['confirm_password'] ?? '';

            if ($newPw && $newPw !== $confirmPw) {
                $error = 'Les mots de passe ne correspondent pas.';
            } else {
                if ($newPw && strlen($newPw) >= 8) {
                    $hash = password_hash($newPw, PASSWORD_DEFAULT);
                    $db->prepare('UPDATE users SET firstName=?,lastName=?,email=?,password=? WHERE id=?')
                       ->execute([$firstName, $lastName, $email, $hash, $userId]);
                } else {
                    $db->prepare('UPDATE users SET firstName=?,lastName=?,email=? WHERE id=?')
                       ->execute([$firstName, $lastName, $email, $userId]);
                }
                $db->prepare('UPDATE doctors SET speciality=?,phone=?,address=? WHERE user_id=?')
                   ->execute([$speciality, $phone, $address, $userId]);
                $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                $success = 'Profil mis à jour.';
            }
        }

        $user = $db->prepare('SELECT * FROM users WHERE id=?');
        $user->execute([$userId]);
        $user = $user->fetch();

        $profile = $db->prepare('SELECT * FROM doctors WHERE user_id=?');
        $profile->execute([$userId]);
        $profile = $profile->fetch();

        $data = [
            'pageTitle' => 'Profil — Médecin',
            'user'      => $user,
            'profile'   => $profile,
            'error'     => $error,
            'success'   => $success,
        ];

        $this->view('layouts/header', $data);
        $this->view('shared/profile', $data);
        
    }
}