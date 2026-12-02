<?php
/**
 * models/ReservationModel.php — module Réservation & Paiement (Aziz).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class ReservationModel extends Model
{
    protected static $table = 'reservations';

    public static function all()
    {
        return array(
            array('id' => 'RS-1042', 'driver' => 'Karim Trabelsi', 'parking' => 'Lafayette',
                  'spot' => 'B04', 'date' => 'Mar. 17 nov. 2026', 'slot' => '14:00 – 16:00',
                  'amount' => 3.5, 'payment' => 'Payé', 'status' => 'Confirmée'),
            array('id' => 'RS-1043', 'driver' => 'Karim Trabelsi', 'parking' => 'Habib Bourguiba',
                  'spot' => 'A07', 'date' => 'Mar. 17 nov. 2026', 'slot' => '14:30 – 17:30',
                  'amount' => 6.5, 'payment' => 'À régler', 'status' => 'En attente'),
            array('id' => 'RS-1031', 'driver' => 'Karim Trabelsi', 'parking' => 'Habib Bourguiba',
                  'spot' => 'A12', 'date' => 'Lun. 9 nov. 2026', 'slot' => '09:00 – 11:00',
                  'amount' => 4.5, 'payment' => 'Payé', 'status' => 'Terminée'),
            array('id' => 'RS-1019', 'driver' => 'Karim Trabelsi', 'parking' => 'Berges du Lac',
                  'spot' => 'D21', 'date' => 'Mer. 4 nov. 2026', 'slot' => '10:00 – 12:00',
                  'amount' => 5.5, 'payment' => 'Remboursé', 'status' => 'Annulée'),
        );
    }

    public static function find($id)
    {
        foreach (self::all() as $r) {
            if ($r['id'] === (string) $id) {
                return $r;
            }
        }
        return null;
    }

    public static function stats()
    {
        $paid = 0; $pending = 0; $amount = 0;
        foreach (self::all() as $r) {
            if ($r['payment'] === 'Payé') { $paid++; }
            if ($r['status'] === 'En attente') { $pending++; }
            $amount += $r['amount'];
        }
        return array('total' => count(self::all()), 'paid' => $paid,
                     'pending' => $pending, 'amount' => $amount);
    }
}
