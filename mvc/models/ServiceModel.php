<?php
/**
 * models/ServiceModel.php — catalogue du module Services complémentaires.
 *
 * Le catalogue n'est plus codé en dur : il lit la table service_records.
 * Ainsi, un service ajouté par un administrateur apparaît immédiatement
 * sur la page ?page=services et dans les formulaires de réservation.
 */
require_once __DIR__ . '/ServiceRecordModel.php';

class ServiceModel
{
    /** Icône et couleur associées à une catégorie. */
    private static function meta($category)
    {
        switch ($category) {
            case 'Énergie':
                return array('icon' => '⚡', 'color' => '#8b7cff');
            case 'Nettoyage':
                return array('icon' => '🧼', 'color' => '#4da3ff');
            default:
                return array('icon' => '✨', 'color' => '#38e8d0');
        }
    }

    /** Catalogue prêt pour la vue : ajoute icône, couleur et description. */
    public static function all()
    {
        $out = array();
        foreach (ServiceRecordModel::all() as $row) {
            $meta = self::meta((string) $row['category']);
            $out[] = array(
                'id'       => (string) $row['id'],
                'name'     => (string) $row['name'],
                'icon'     => $meta['icon'],
                'price'    => (float) $row['price'],
                'duration' => (string) $row['duration'],
                'color'    => $meta['color'],
                'category' => (string) $row['category'],
                'desc'     => 'Prestation « ' . $row['name'] . ' » — ' . $row['duration'] . '.',
            );
        }
        return $out;
    }

    public static function categories()
    {
        $out = array();
        foreach (self::all() as $service) {
            if (!in_array($service['category'], $out, true)) {
                $out[] = $service['category'];
            }
        }
        return $out;
    }

    /** Retrouve un service du catalogue par son identifiant. */
    public static function find($id)
    {
        foreach (self::all() as $service) {
            if ($service['id'] === (string) $id) {
                return $service;
            }
        }
        return null;
    }
}
