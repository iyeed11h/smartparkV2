<?php
/**
 * models/Model.php — classe de base des modèles MVC.
 * Fournit l'accès PDO et deux helpers de requêtes préparées.
 */
abstract class Model
{
    protected static $table = '';

    protected static function db()
    {
        return db();
    }

    protected static function fetchAll($sql, $params = array())
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected static function fetchOne($sql, $params = array())
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    protected static function run($sql, $params = array())
    {
        $stmt = self::db()->prepare($sql);
        return $stmt->execute($params);
    }
}
