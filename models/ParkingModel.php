<?php
/**
 * ParkingModel — gestion des parkings (PDO uniquement).
 */
require_once __DIR__ . '/Model.php';

class ParkingModel extends Model
{
    public static function allActive()
    {
        return self::fetchAll(
            "SELECT p.*, COUNT(s.id) AS spots_total,
                    SUM(CASE WHEN s.status = 'Active' THEN 1 ELSE 0 END) AS spots_active
             FROM parkings p
             LEFT JOIN parking_spots s ON s.parking_id = p.id
             WHERE p.status = 'Active'
             GROUP BY p.id
             ORDER BY p.name"
        );
    }

    public static function all()
    {
        return self::fetchAll(
            "SELECT p.*, COUNT(s.id) AS spots_total
             FROM parkings p LEFT JOIN parking_spots s ON s.parking_id = p.id
             GROUP BY p.id ORDER BY p.created_at DESC, p.id DESC"
        );
    }

    public static function find($id)
    {
        return self::fetchOne('SELECT * FROM parkings WHERE id = :id', array(':id' => (int) $id));
    }

    public static function create($data)
    {
        self::run(
            'INSERT INTO parkings (name, address, city, description, status)
             VALUES (:name, :address, :city, :description, :status)',
            self::parameters($data)
        );
        return (int) self::db()->lastInsertId();
    }

    public static function update($id, $data)
    {
        return self::run(
            'UPDATE parkings SET name = :name, address = :address, city = :city,
             description = :description, status = :status WHERE id = :id',
            self::parameters($data) + array(':id' => (int) $id)
        );
    }

    public static function delete($id)
    {
        $count = self::fetchOne(
            "SELECT COUNT(*) AS total FROM reservations r
             INNER JOIN parking_spots s ON s.id = r.parking_spot_id
             WHERE s.parking_id = :id",
            array(':id' => (int) $id)
        );
        if ((int) $count['total'] > 0) {
            return false;
        }
        return self::run('DELETE FROM parkings WHERE id = :id', array(':id' => (int) $id));
    }

    private static function parameters($data)
    {
        return array(
            ':name' => trim((string) $data['name']),
            ':address' => trim((string) $data['address']),
            ':city' => trim((string) $data['city']),
            ':description' => trim((string) $data['description']),
            ':status' => $data['status'],
        );
    }
}

