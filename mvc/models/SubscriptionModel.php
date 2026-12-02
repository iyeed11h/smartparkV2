<?php
/**
 * models/SubscriptionModel.php — module Abonnement (Adem).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Model.php';

class SubscriptionModel extends Model
{
    protected static $table = 'subscriptions';

    public static function plans()
    {
        return array(
            array('id' => 'mensuel', 'name' => 'Mensuel', 'price' => 120, 'period' => '/ mois',
                  'tag' => 'Flexible', 'color' => '#38e8d0', 'popular' => false,
                  'perks' => array('–20 % sur les réservations', 'Réservation prioritaire',
                                   'Place garantie 24 h', 'Support prioritaire')),
            array('id' => 'trimestriel', 'name' => 'Trimestriel', 'price' => 320, 'period' => '/ 3 mois',
                  'tag' => 'Populaire', 'color' => '#c6f24e', 'popular' => true,
                  'perks' => array('–25 % sur les réservations', 'Réservation prioritaire',
                                   '2 annulations gratuites', 'Accès salon Premium')),
            array('id' => 'annuel', 'name' => 'Annuel', 'price' => 990, 'period' => '/ an',
                  'tag' => 'Meilleur prix', 'color' => '#8b7cff', 'popular' => false,
                  'perks' => array('–30 % sur les réservations', 'Réservation prioritaire',
                                   'Services –15 %', 'Facture annuelle groupée')),
        );
    }

    public static function advantages()
    {
        return array(
            array('💰', 'Tarifs préférentiels', 'Jusqu’à –30 % sur chaque réservation.'),
            array('⚡', 'Réservation prioritaire', 'Votre place est retenue avant les autres.'),
            array('📅', 'Place garantie 24 h', 'Même aux heures de pointe.'),
            array('🎧', 'Support prioritaire', 'Une équipe dédiée vous répond.'),
            array('🎁', 'Services à prix réduit', '–15 % sur le lavage et la recharge.'),
            array('🧾', 'Facturation simplifiée', 'Une seule facture groupée.'),
        );
    }

    public static function findPlan($id)
    {
        foreach (self::plans() as $p) {
            if ($p['id'] === (string) $id) { return $p; }
        }
        return null;
    }

    /** L'abonnement actif est géré côté navigateur (localStorage) par subscription.js. */
    public static function current()
    {
        return null;
    }
}
