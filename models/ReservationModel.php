<?php
/**
 * ReservationModel — réservation côté conducteur, PDO et règles métier.
 */
require_once __DIR__ . '/Model.php';

class ReservationModel extends Model
{
    const SERVICE_FEE = 0.500;

    public static function forUser($userId)
    {
        return self::fetchAll(
            'SELECT r.*, s.label AS spot_label, s.level, p.name AS parking_name,
                    p.address, p.city
             FROM reservations r
             INNER JOIN parking_spots s ON s.id = r.parking_spot_id
             INNER JOIN parkings p ON p.id = s.parking_id
             WHERE r.user_id = :user_id ORDER BY r.starts_at DESC',
            array(':user_id' => (int) $userId)
        );
    }

    public static function create($userId, $spotId, $parkingId, $startsAt, $endsAt)
    {
        $pdo = self::db();
        if ($pdo === false) {
            return array('ok' => false, 'error' => 'La base de données est indisponible. Réessayez plus tard.');
        }
        $pdo->beginTransaction();
        try {
            $spot = self::fetchOne(
                "SELECT s.*, p.status AS parking_status FROM parking_spots s
                 INNER JOIN parkings p ON p.id = s.parking_id
                 WHERE s.id = :id FOR UPDATE",
                array(':id' => (int) $spotId)
            );
            if (!$spot || (int) $spot['parking_id'] !== (int) $parkingId
                || $spot['status'] !== 'Active' || $spot['parking_status'] !== 'Active') {
                $pdo->rollBack();
                return array('ok' => false, 'error' => 'Cette place n’est pas disponible.');
            }

            $overlap = self::fetchOne(
                "SELECT id FROM reservations
                 WHERE parking_spot_id = :spot_id
                   AND status = 'Confirmed'
                   AND starts_at < :ends_at AND ends_at > :starts_at
                 LIMIT 1",
                array(
                    ':spot_id' => (int) $spotId,
                    ':starts_at' => $startsAt,
                    ':ends_at' => $endsAt,
                )
            );
            if ($overlap) {
                $pdo->rollBack();
                return array('ok' => false, 'error' => 'Cette place est déjà réservée sur ce créneau.');
            }

            $hours = (strtotime($endsAt) - strtotime($startsAt)) / 3600;
            $total = round(((float) $spot['hourly_rate'] * $hours) + self::SERVICE_FEE, 3);
            self::run(
                'INSERT INTO reservations
                 (user_id, parking_spot_id, starts_at, ends_at, hourly_rate, service_fee, total_price, status)
                 VALUES (:user_id, :spot_id, :starts_at, :ends_at, :rate, :fee, :total, :status)',
                array(
                    ':user_id' => (int) $userId, ':spot_id' => (int) $spotId,
                    ':starts_at' => $startsAt, ':ends_at' => $endsAt,
                    ':rate' => $spot['hourly_rate'], ':fee' => self::SERVICE_FEE,
                    ':total' => $total, ':status' => 'Confirmed',
                )
            );
            $id = (int) $pdo->lastInsertId();
            $pdo->commit();
            return array('ok' => true, 'id' => $id);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function cancel($id, $userId, $admin = false)
    {
        $reservation = self::fetchOne(
            'SELECT * FROM reservations WHERE id = :id',
            array(':id' => (int) $id)
        );
        if (!$reservation || (!$admin && (int) $reservation['user_id'] !== (int) $userId)) {
            return false;
        }
        if ($reservation['status'] !== 'Confirmed' || strtotime($reservation['starts_at']) <= time()) {
            return false;
        }
        return self::run(
            "UPDATE reservations SET status = 'Cancelled' WHERE id = :id",
            array(':id' => (int) $id)
        );
    }

    public static function all()
    {
        return self::fetchAll(
            'SELECT r.*, u.name AS customer_name, u.email AS customer_email,
                    s.label AS spot_label, s.level, p.name AS parking_name
             FROM reservations r
             INNER JOIN users u ON u.id = r.user_id
             INNER JOIN parking_spots s ON s.id = r.parking_spot_id
             INNER JOIN parkings p ON p.id = s.parking_id
             ORDER BY r.created_at DESC'
        );
    }
}

