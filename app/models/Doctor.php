<?php
namespace App\Models;

use Core\Model;
use PDO;

class Doctor extends Model
{
    protected $table = 'doctors';

    public function getAllWithDetails()
    {
        $sql = "SELECT d.*, u.firstName, u.lastName, u.email,
                COUNT(DISTINCT r.id) as reviewCount,
                AVG(r.rating) as averageRating,
                GROUP_CONCAT(r.comment SEPARATOR '|||') as reviews
                FROM {$this->table} d
                INNER JOIN users u ON d.user_id = u.id
                LEFT JOIN reviews r ON r.appointment_id IN (
                    SELECT a.id FROM appointments a WHERE a.doctor_id = d.id
                )
                GROUP BY d.id
                ORDER BY d.id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT d.*, u.firstName, u.lastName, u.email,
                COUNT(DISTINCT r.id) as reviewCount,
                AVG(r.rating) as averageRating
                FROM {$this->table} d
                INNER JOIN users u ON d.user_id = u.id
                LEFT JOIN appointments a ON a.doctor_id = d.id
                LEFT JOIN reviews r ON r.appointment_id = a.id
                WHERE d.id = :id
                GROUP BY d.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAvailabilities($doctorId)
    {
        $sql = "SELECT * FROM availabilities 
                WHERE doctor_id = :doctor_id 
                AND date >= CURDATE()
                AND isBooked = 0
                ORDER BY date, startTime";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':doctor_id' => $doctorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
