<?php
/**
 * models/ServiceModel.php — module Services complémentaires (Iyeed).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class ServiceModel extends Model
{
    protected static $table = 'services';

    public static function all()
    {
        return array(
            array('id' => 'lavage', 'name' => 'Lavage véhicule', 'icon' => '✨', 'price' => 12,
                  'duration' => '30 min', 'color' => '#38e8d0', 'category' => 'Entretien',
                  'desc' => 'Lavage extérieur et intérieur pendant votre stationnement.'),
            array('id' => 'maintenance', 'name' => 'Maintenance véhicule', 'icon' => '🔧', 'price' => 25,
                  'duration' => '1 h', 'color' => '#ffb84d', 'category' => 'Entretien',
                  'desc' => 'Contrôle rapide : pneus, huile, freins et batterie.'),
            array('id' => 'recharge', 'name' => 'Borne de recharge', 'icon' => '⚡', 'price' => 8,
                  'duration' => '45 min', 'color' => '#8b7cff', 'category' => 'Énergie',
                  'desc' => 'Recharge rapide 22 kW compatible CCS et Type 2.'),
            array('id' => 'detailing', 'name' => 'Detailing premium', 'icon' => '💎', 'price' => 35,
                  'duration' => '1 h 30', 'color' => '#c6f24e', 'category' => 'Entretien',
                  'desc' => 'Nettoyage approfondi, cire et traitement des sièges.'),
        );
    }

    public static function history()
    {
        return array(
            array('id' => 'SR-201', 'service' => 'Lavage véhicule', 'date' => '14 nov. 2026',
                  'spot' => 'Lafayette · B04', 'amount' => 12, 'status' => 'Terminé'),
            array('id' => 'SR-198', 'service' => 'Borne de recharge', 'date' => '9 nov. 2026',
                  'spot' => 'Habib Bourguiba · A12', 'amount' => 8, 'status' => 'Terminé'),
        );
    }

    public static function categories()
    {
        $out = array();
        foreach (self::all() as $s) {
            if (!in_array($s['category'], $out, true)) { $out[] = $s['category']; }
        }
        return $out;
    }
}
