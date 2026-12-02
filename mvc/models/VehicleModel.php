<?php
/**
 * models/VehicleModel.php — module Mes véhicules (Amen Allah).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class VehicleModel extends Model
{
    protected static $table = 'vehicles';

    public static function all()
    {
        return array(
            array('id' => 'V-01', 'plate' => '123 TUN 4567', 'brand' => 'Peugeot 308',
                  'type' => 'Citadine', 'ev' => false, 'primary' => true),
            array('id' => 'V-02', 'plate' => '456 TUN 8910', 'brand' => 'Tesla Model 3',
                  'type' => 'Électrique', 'ev' => true, 'primary' => false),
        );
    }

    public static function find($id)
    {
        foreach (self::all() as $v) {
            if ($v['id'] === (string) $id) { return $v; }
        }
        return null;
    }

    public static function primary()
    {
        foreach (self::all() as $v) {
            if ($v['primary']) { return $v; }
        }
        return null;
    }

    public static function stats()
    {
        $ev = 0;
        foreach (self::all() as $v) { if ($v['ev']) { $ev++; } }
        return array('total' => count(self::all()), 'ev' => $ev);
    }
}
