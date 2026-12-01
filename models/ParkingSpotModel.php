<?php
/**
 * ParkingSpotModel — CRUD des places et jointure avec leur parking.
 */
require_once __DIR__ . '/Model.php';

class ParkingSpotModel extends Model
{
    public static function forParking($parkingId, $activeOnly = false)
    {
        $sql = 'SELECT s.*, p.name AS parking_name, p.status AS parking_status
                FROM parking_spots s
                INNER JOIN parkings p ON p.id = s.parking_id
                WHERE s.parking_id = :parking_id';
        if ($activeOnly) {
            $sql .= " AND s.status = 'Active' AND p.status = 'Active'";
        }
        $sql .= ' ORDER BY s.level, s.label';
        return self::fetchAll($sql, array(':parking_id' => (int) $parkingId));
    }

    public static function find($id)
    {
        return self::fetchOne(
            'SELECT s.*, p.name AS parking_name FROM parking_spots s
             INNER JOIN parkings p ON p.id = s.parking_id WHERE s.id = :id',
            array(':id' => (int) $id)
        );
    }

    public static function create($data)
    {
        self::run(
            'INSERT INTO parking_spots (parking_id, label, level, hourly_rate, status)
             VALUES (:parking_id, :label, :level, :hourly_rate, :status)',
            self::parameters($data)
        );
        return (int) self::db()->lastInsertId();
    }

    public static function update($id, $data)
    {
        return self::run(
            'UPDATE parking_spots SET parking_id = :parking_id, label = :label, level = :level,
             hourly_rate = :hourly_rate, status = :status WHERE id = :id',
            self::parameters($data) + array(':id' => (int) $id)
        );
    }

    public static function delete($id)
    {
        $count = self::fetchOne(
            "SELECT COUNT(*) AS total FROM reservations
             WHERE parking_spot_id = :id",
            array(':id' => (int) $id)
        );
        if ((int) $count['total'] > 0) {
            return false;
        }
        return self::run('DELETE FROM parking_spots WHERE id = :id', array(':id' => (int) $id));
    }

    public static function isLabelTaken($parkingId, $label, $exceptId = 0)
    {
        $row = self::fetchOne(
            'SELECT id FROM parking_spots
             WHERE parking_id = :parking_id AND label = :label AND id <> :except_id LIMIT 1',
            array(':parking_id' => (int) $parkingId, ':label' => $label, ':except_id' => (int) $exceptId)
        );
        return (bool) $row;
    }

    private static function parameters($data)
    {
        return array(
            ':parking_id' => (int) $data['parking_id'],
            ':label' => strtoupper(trim((string) $data['label'])),
            ':level' => (int) $data['level'],
            ':hourly_rate' => number_format((float) $data['hourly_rate'], 3, '.', ''),
            ':status' => $data['status'],
        );
    }
}

