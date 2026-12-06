<?php
/**
 * models/ParkingModel.php — module Recherche & Parking (Maamoun).
 * Données serveur (MVC) ; la carte et les places restent animées par parking.js.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class ParkingModel extends Model
{
    protected static $table = 'parkings';

    /** Les 6 parkings de la démo. */
    public static function all()
    {
        return array(
            array('id' => 'habib-bourguiba', 'name' => 'Parking Habib Bourguiba', 'short' => 'Habib Bourguiba',
                  'address' => 'Avenue Habib Bourguiba, Tunis', 'lat' => 36.8008, 'lng' => 10.1815,
                  'distance' => '350 m', 'free' => 38, 'total' => 120,
                  'price' => 2.0, 'status' => 'Disponible', 'covered' => true, 'ev' => true, 'open24' => true,
                  'guarded' => true, 'color' => '#38e8d0'),
            array('id' => 'lafayette', 'name' => 'Parking Lafayette', 'short' => 'Lafayette',
                  'address' => 'Rue de Lafayette, Tunis', 'lat' => 36.8095, 'lng' => 10.1810,
                  'distance' => '1,5 km', 'free' => 12, 'total' => 60,
                  'price' => 1.5, 'status' => 'Presque complet', 'covered' => true, 'ev' => true, 'open24' => false,
                  'guarded' => true, 'color' => '#c6f24e'),
            array('id' => 'centre-urbain', 'name' => 'Parking Centre Urbain', 'short' => 'Centre Urbain',
                  'address' => 'Centre Urbain Nord, Ariana', 'lat' => 36.8380, 'lng' => 10.1970,
                  'distance' => '5,2 km', 'free' => 0, 'total' => 150,
                  'price' => 1.0, 'status' => 'Complet', 'covered' => false, 'ev' => false, 'open24' => true,
                  'guarded' => true, 'color' => '#ff6b6b'),
            array('id' => 'berges-du-lac', 'name' => 'Parking Berges du Lac', 'short' => 'Berges du Lac',
                  'address' => 'Berges du Lac 1, Tunis', 'lat' => 36.8385, 'lng' => 10.2660,
                  'distance' => '6 km', 'free' => 54, 'total' => 200,
                  'price' => 2.5, 'status' => 'Disponible', 'covered' => true, 'ev' => true, 'open24' => true,
                  'guarded' => true, 'color' => '#8b7cff'),
            array('id' => 'gare-de-tunis', 'name' => 'Parking Gare de Tunis', 'short' => 'Gare de Tunis',
                  'address' => 'Place de Barcelone, Tunis', 'lat' => 36.7950, 'lng' => 10.1810,
                  'distance' => '700 m', 'free' => 21, 'total' => 90,
                  'price' => 1.8, 'status' => 'Presque complet', 'covered' => false, 'ev' => false, 'open24' => true,
                  'guarded' => false, 'color' => '#ffb84d'),
            array('id' => 'la-marsa', 'name' => 'Parking La Marsa', 'short' => 'La Marsa',
                  'address' => 'Avenue Habib Bourguiba, La Marsa', 'lat' => 36.8780, 'lng' => 10.3240,
                  'distance' => '14 km', 'free' => 77, 'total' => 130,
                  'price' => 1.2, 'status' => 'Disponible', 'covered' => false, 'ev' => false, 'open24' => true,
                  'guarded' => true, 'color' => '#4da3ff'),
        );
    }

    public static function find($id)
    {
        foreach (self::all() as $p) {
            if ($p['id'] === (string) $id) {
                return $p;
            }
        }
        return null;
    }

    public static function slots()
    {
        return array('08:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00');
    }

    public static function durations()
    {
        return array('1 h', '2 h', '4 h', 'Journée');
    }

    /** Génère les 40 places A01…D10 (même logique que data.js). */
    public static function spots($freeCount)
    {
        $rows = array('A', 'B', 'C', 'D');
        $list = array();
        $seed = (int) $freeCount > 0 ? (int) $freeCount : 12;
        foreach ($rows as $row) {
            for ($i = 1; $i <= 10; $i++) {
                $seed = ($seed * 9301 + 49297) % 233280;
                $list[] = array(
                    'id'   => $row . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'free' => ($seed / 233280) > 0.55,
                );
            }
        }
        return $list;
    }

    public static function stats()
    {
        $free = 0; $total = 0;
        foreach (self::all() as $p) {
            $free += $p['free'];
            $total += $p['total'];
        }
        return array('parkings' => count(self::all()), 'free' => $free, 'total' => $total);
    }
}
