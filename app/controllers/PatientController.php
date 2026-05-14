<?php
// app/controllers/PatientController.php
namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Database;

class PatientController extends Controller
{
    public function __construct()
    {
        Auth::redirectIfNotLoggedIn();
        if (Auth::getRole() !== 'Patient') {
            header('Location: ' . URLROOT . '/');
            exit;
        }
    }

    private function getPatientId(): int
    {
        $db   = Database::getInstance();
        $stmt = $db->prepare('SELECT id FROM patients WHERE user_id = ?');
        $stmt->execute([Auth::getUser()]);
        return $stmt->fetch()->id ?? 0;
    }

    // ── Dashboard ────────────────────────────────────────────
    public function dashboard()
    {
        $db        = Database::getInstance();
        $patientId = $this->getPatientId();

        $s = $db->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id=? AND LOWER(status) IN ('pending','confirmed')");
        $s->execute([$patientId]);
        $upcomingCount = $s->fetchColumn();

        $s = $db->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id=? AND LOWER(status)='completed'");
        $s->execute([$patientId]);
        $completedCount = $s->fetchColumn();

        $s = $db->prepare("SELECT COUNT(*) FROM reviews r INNER JOIN appointments a ON r.appointment_id=a.id WHERE a.patient_id=?");
        $s->execute([$patientId]);
        $reviewsGiven = $s->fetchColumn();

        $stats = compact('upcomingCount', 'completedCount', 'reviewsGiven');

        $s = $db->prepare(
            "SELECT a.*, LOWER(a.status) as status, av.date, av.startTime, av.endTime,
             CONCAT(du.firstName,' ',du.lastName) as doctorName, d.speciality
             FROM appointments a
             LEFT JOIN availabilities av ON a.availability_id = av.id
             LEFT JOIN doctors d ON a.doctor_id = d.id
             LEFT JOIN users du ON d.user_id = du.id
             WHERE a.patient_id=? AND LOWER(a.status) IN ('pending','confirmed')
             ORDER BY av.date ASC, av.startTime ASC
             LIMIT 5"
        );
        $s->execute([$patientId]);
        $upcomingAppointments = $s->fetchAll();

        $s = $db->prepare(
            "SELECT a.*, LOWER(a.status) as status, av.date,
             CONCAT(du.firstName,' ',du.lastName) as doctorName, d.speciality,
             (SELECT COUNT(*) FROM reviews r WHERE r.appointment_id = a.id) as hasReview
             FROM appointments a
             LEFT JOIN availabilities av ON a.availability_id = av.id
             LEFT JOIN doctors d ON a.doctor_id = d.id
             LEFT JOIN users du ON d.user_id = du.id
             WHERE a.patient_id=? AND LOWER(a.status) IN ('completed','cancelled')
             ORDER BY av.date DESC LIMIT 5"
        );
        $s->execute([$patientId]);
        $pastAppointments = $s->fetchAll();

        $data = [
            'pageTitle'            => 'Tableau de bord — Patient',
            'stats'                => $stats,
            'upcomingAppointments' => $upcomingAppointments,
            'pastAppointments'     => $pastAppointments,
        ];

        $this->view('layouts/header', $data);
        $this->view('patient/dashboard', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Appointments list ────────────────────────────────────
    public function appointments()
    {
        $db           = Database::getInstance();
        $patientId    = $this->getPatientId();
        $statusFilter = $_GET['status'] ?? '';
        $success      = $_SESSION['flash_success'] ?? '';
        $error        = $_SESSION['flash_error']   ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $sql    = "SELECT a.*, LOWER(a.status) as status, av.date, av.startTime, av.endTime,
                   CONCAT(du.firstName,' ',du.lastName) as doctorName, d.speciality,
                   (SELECT COUNT(*) FROM reviews r WHERE r.appointment_id=a.id) as hasReview
                   FROM appointments a
                   LEFT JOIN availabilities av ON a.availability_id = av.id
                   LEFT JOIN doctors d ON a.doctor_id = d.id
                   LEFT JOIN users du ON d.user_id = du.id
                   WHERE a.patient_id=?";
        $params = [$patientId];

        if ($statusFilter) {
            $sql .= ' AND LOWER(a.status) = ?';
            $params[] = $statusFilter;
        }
        $sql .= ' ORDER BY av.date DESC, av.startTime DESC';

        $s = $db->prepare($sql);
        $s->execute($params);
        $appointments = $s->fetchAll();

        $data = [
            'pageTitle'    => 'Mes rendez-vous — Patient',
            'appointments' => $appointments,
            'statusFilter' => $statusFilter,
            'success'      => $success,
            'error'        => $error,
        ];

        $this->view('layouts/header', $data);
        $this->view('patient/appointments', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Book appointment ─────────────────────────────────────
    public function book($availabilityId)
    {
        $db        = Database::getInstance();
        $patientId = $this->getPatientId();

        // Check slot still free
        $slot = $db->prepare('SELECT * FROM availabilities WHERE id=? AND isBooked=0 AND date >= CURDATE()');
        $slot->execute([$availabilityId]);
        $slot = $slot->fetch();

        if (!$slot) {
            $_SESSION['flash_error'] = 'Ce créneau n\'est plus disponible.';
            $this->redirect('/?url=patient/appointments');
        }

        // Create appointment with the selected slot date and time
        $db->prepare('INSERT INTO appointments (patient_id, doctor_id, availability_id, date, time, status) VALUES (?,?,?,?,?,\'PENDING\')')
           ->execute([$patientId, $slot->doctor_id, $availabilityId, $slot->date, $slot->startTime]);

        // Mark slot as booked
        $db->prepare('UPDATE availabilities SET isBooked=1 WHERE id=?')->execute([$availabilityId]);

        $_SESSION['flash_success'] = 'Rendez-vous demandé avec succès. En attente de confirmation.';
        $this->redirect('/?url=patient/appointments');
    }

    // ── Cancel appointment ───────────────────────────────────
    public function cancelAppointment($id)
    {
        $db        = Database::getInstance();
        $patientId = $this->getPatientId();

        // Verify ownership
        $s = $db->prepare('SELECT * FROM appointments WHERE id=? AND patient_id=?');
        $s->execute([$id, $patientId]);
        $appt = $s->fetch();

        if (!$appt || !in_array(strtolower($appt->status), ['pending', 'confirmed'])) {
            $_SESSION['flash_error'] = 'Impossible d\'annuler ce rendez-vous.';
            $this->redirect('/?url=patient/appointments');
        }

        // Free the slot
        $db->prepare('UPDATE availabilities SET isBooked=0 WHERE id=?')->execute([$appt->availability_id]);
        $db->prepare("UPDATE appointments SET status='CANCELLED' WHERE id=?")->execute([$id]);

        $_SESSION['flash_success'] = 'Rendez-vous annulé.';
        $this->redirect('/?url=patient/appointments');
    }

    // ── Leave review ─────────────────────────────────────────
    public function review($appointmentId)
    {
        $db        = Database::getInstance();
        $patientId = $this->getPatientId();
        $error     = '';

        // Verify ownership and completed status
        $s = $db->prepare("SELECT a.*, CONCAT(du.firstName,' ',du.lastName) as doctorName, d.speciality,
                            d.id as doctorProfileId
                            FROM appointments a
                            LEFT JOIN doctors d ON a.doctor_id = d.id
                            LEFT JOIN users du ON d.user_id = du.id
                            WHERE a.id=? AND a.patient_id=? AND LOWER(a.status)='completed'");
        $s->execute([$appointmentId, $patientId]);
        $appointment = $s->fetch();

        if (!$appointment) {
            $this->redirect('/?url=patient/appointments');
        }

        // Check no existing review
        $existing = $db->prepare('SELECT id FROM reviews WHERE appointment_id=?');
        $existing->execute([$appointmentId]);
        if ($existing->fetch()) {
            $_SESSION['flash_error'] = 'Vous avez déjà laissé un avis pour ce rendez-vous.';
            $this->redirect('/?url=patient/appointments');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rating  = (int) ($_POST['rating']  ?? 0);
            $comment = trim($_POST['comment'] ?? '');

            if ($rating < 1 || $rating > 5) {
                $error = 'Veuillez sélectionner une note entre 1 et 5.';
            } else {
                $db->prepare('INSERT INTO reviews (appointment_id, rating, comment, date) VALUES (?,?,?,CURDATE())')
                   ->execute([$appointmentId, $rating, $comment]);
                $_SESSION['flash_success'] = 'Merci pour votre avis !';
                $this->redirect('/?url=patient/appointments');
            }
        }

        $doctorModel = $this->model('Doctor');
        $doctor      = $doctorModel->getById($appointment->doctor_id);

        $data = [
            'pageTitle'   => 'Donner un avis',
            'appointment' => $appointment,
            'doctor'      => $doctor,
            'error'       => $error,
        ];

        $this->view('layouts/header', $data);
        $this->view('patient/review', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Stats ────────────────────────────────────────────────
    public function stats()
    {
        $db        = Database::getInstance();
        $patientId = $this->getPatientId();

        $s = $db->prepare("SELECT status, COUNT(*) as cnt FROM appointments WHERE patient_id=? GROUP BY status");
        $s->execute([$patientId]);
        $byStatus = [];
        foreach ($s->fetchAll() as $row) {
            $byStatus[$row->status] = $row->cnt;
        }

        $s = $db->prepare(
            "SELECT month_key, MONTHNAME(STR_TO_DATE(CONCAT(month_key, '-01'), '%Y-%m-%d')) as month, cnt
             FROM (
                 SELECT DATE_FORMAT(av.date, '%Y-%m') as month_key, COUNT(*) as cnt
                 FROM appointments a
                 LEFT JOIN availabilities av ON a.availability_id = av.id
                 WHERE a.patient_id=? AND YEAR(av.date)=YEAR(CURDATE())
                 GROUP BY month_key
             ) AS monthly_stats
             ORDER BY month_key"
        );
        $s->execute([$patientId]);
        $byMonth = $s->fetchAll();

        $data = [
            'pageTitle' => 'Mes statistiques — Patient',
            'byStatus'  => $byStatus,
            'byMonth'   => $byMonth,
        ];

        $this->view('layouts/header', $data);
        $this->view('patient/stats', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Patient reviews ───────────────────────────────────────
    public function reviews()
    {
        $db        = Database::getInstance();
        $patientId = $this->getPatientId();

        $s = $db->prepare(
            "SELECT r.id, r.rating, r.comment, r.date as reviewDate,
                    a.date as appointmentDate, CONCAT(du.firstName,' ',du.lastName) as doctorName,
                    d.speciality
             FROM reviews r
             INNER JOIN appointments a ON r.appointment_id = a.id
             INNER JOIN doctors d ON a.doctor_id = d.id
             INNER JOIN users du ON d.user_id = du.id
             WHERE a.patient_id = ?
             ORDER BY r.date DESC"
        );
        $s->execute([$patientId]);
        $reviews = $s->fetchAll();

        $data = [
            'pageTitle' => 'Mes avis — Patient',
            'reviews'   => $reviews,
        ];

        $this->view('layouts/header', $data);
        $this->view('patient/reviews', $data);
        $this->view('layouts/footer', $data);
    }

    // ── Profile ──────────────────────────────────────────────
    public function profile()
    {
        $db     = Database::getInstance();
        $userId = Auth::getUser();
        $error  = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName   = trim($_POST['firstName']   ?? '');
            $lastName    = trim($_POST['lastName']    ?? '');
            $email       = trim($_POST['email']       ?? '');
            $phone       = trim($_POST['phone']       ?? '');
            $dateOfBirth = trim($_POST['dateOfBirth'] ?? '') ?: null;
            $newPw       = $_POST['new_password']     ?? '';
            $confirmPw   = $_POST['confirm_password'] ?? '';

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
                $db->prepare('UPDATE patients SET phone=?,dateOfBirth=? WHERE user_id=?')
                   ->execute([$phone, $dateOfBirth, $userId]);
                $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                $success = 'Profil mis à jour.';
            }
        }

        $user = $db->prepare('SELECT * FROM users WHERE id=?');
        $user->execute([$userId]);
        $user = $user->fetch();

        $profile = $db->prepare('SELECT * FROM patients WHERE user_id=?');
        $profile->execute([$userId]);
        $profile = $profile->fetch();

        $data = [
            'pageTitle' => 'Mon Profil — Patient',
            'user'      => $user,
            'profile'   => $profile,
            'error'     => $error,
            'success'   => $success,
        ];

        $this->view('layouts/header', $data);
        $this->view('shared/profile', $data);
        $this->view('layouts/footer', $data);
    }
}