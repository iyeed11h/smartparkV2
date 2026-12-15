<?php
/**
 * models/ServiceModel.php — module Services complémentaires (Iyeed).
 *
 * Le catalogue affiché sur ?page=services est désormais alimenté par la table
 * réelle `service_records` (mêmes données que le CRUD service/manage et
 * admin/service), via la jointure users de ModuleCrudModel::allWithOwner().
 * Repli sur un catalogue de démonstration uniquement si la table est vide.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/ServiceRecordModel.php';

class ServiceModel extends Model
{
    protected static $table = 'services';

    /** Catalogue = enregistrements réels de service_records (jointure users). */
    public static function all()
    {
        $rows = ServiceRecordModel::allWithOwner();
        if ($rows) {
            $out = array();
            foreach ($rows as $r) {
                $out[] = self::decorate($r);
            }
            return $out;
        }
        return self::demoCatalog();
    }

    /** Historique de commandes (démonstration, pas une entité CRUD). */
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

    /** Ajoute icône / couleur / description à un enregistrement BDD pour l'UI. */
    private static function decorate($r)
    {
        $category = (isset($r['category']) && $r['category'] !== '') ? $r['category'] : 'Entretien';
        $palette = array(
            'Entretien' => array('✨', '#38e8d0'),
            'Énergie'   => array('⚡', '#8b7cff'),
            'Nettoyage' => array('🧽', '#c6f24e'),
        );
        $icon  = isset($palette[$category]) ? $palette[$category][0] : '🛠';
        $color = isset($palette[$category]) ? $palette[$category][1] : '#4da3ff';
        $name  = isset($r['name']) ? $r['name'] : 'Service';

        return array(
            'id'       => self::slug($name) . '-' . (isset($r['id']) ? $r['id'] : ''),
            'name'     => $name,
            'icon'     => $icon,
            'price'    => isset($r['price']) ? (float) $r['price'] : 0,
            'duration' => isset($r['duration']) ? $r['duration'] : '',
            'color'    => $color,
            'category' => $category,
            'desc'     => self::description($category),
            'owner'    => isset($r['owner_name']) ? $r['owner_name'] : '',
        );
    }

    private static function description($category)
    {
        $map = array(
            'Entretien' => 'Lavage, maintenance et contrôle pendant votre stationnement.',
            'Énergie'   => 'Recharge rapide compatible CCS et Type 2.',
            'Nettoyage' => 'Nettoyage intérieur et extérieur de votre véhicule.',
        );
        return isset($map[$category]) ? $map[$category] : 'Prestation complémentaire SmartPark.';
    }

    private static function slug($text)
    {
        $map = array(
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'œ' => 'oe', 'æ' => 'ae',
        );
        $text = strtr(strtolower(trim((string) $text)), $map);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    /** Repli : catalogue de démonstration (uniquement si service_records est vide). */
    private static function demoCatalog()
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
}
