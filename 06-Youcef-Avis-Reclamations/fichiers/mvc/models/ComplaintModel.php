<?php
/**
 * models/ComplaintModel.php — module Avis & réclamations (Youcef).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class ComplaintModel extends Model
{
    protected static $table = 'complaints';

    public static function all()
    {
        return array(
            array('id' => 'RC-31', 'subject' => 'Éclairage insuffisant niveau 2',
                  'parking' => 'Lafayette', 'date' => '16 nov. 2026',
                  'status' => 'À traiter', 'priority' => 'Haute'),
            array('id' => 'RC-30', 'subject' => 'Borne de recharge indisponible',
                  'parking' => 'Berges du Lac', 'date' => '15 nov. 2026',
                  'status' => 'À traiter', 'priority' => 'Haute'),
            array('id' => 'RC-28', 'subject' => 'Tarif incorrect affiché',
                  'parking' => 'La Marsa', 'date' => '10 nov. 2026',
                  'status' => 'Résolu', 'priority' => 'Basse'),
        );
    }

    public static function stats()
    {
        $open = 0; $high = 0;
        foreach (self::all() as $c) {
            if ($c['status'] === 'À traiter') { $open++; }
            if ($c['priority'] === 'Haute') { $high++; }
        }
        return array('total' => count(self::all()), 'open' => $open, 'high' => $high);
    }
}
