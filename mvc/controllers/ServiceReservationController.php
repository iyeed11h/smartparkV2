<?php
/**
 * controllers/ServiceReservationController.php — 2e CRUD du module Services.
 *
 * Front  : ?page=service-reservations/manage (le conducteur voit ses réservations)
 * Back   : ?page=admin/service-reservations (l'admin voit toutes les réservations)
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/ServiceReservationRecordModel.php';

class ServiceReservationController extends ModuleCrudController
{
    protected static $model = 'ServiceReservationRecordModel';
    protected static $label = 'Réservation de service';
    protected static $baseRoute = 'service-reservations';
    protected static $frontView = 'views/front/modules/service_reservation/manage.php';
    protected static $backView = 'views/back/modules/service_reservation/manage.php';
    protected static $ruleTexts = array(
        'Validation : service du catalogue, parking, date, créneau, montant entier > 0 et statut admis.',
        'Règle métier : une réservation terminée est conservée dans l’historique.',
    );
    protected static $deleteDeniedMessage = 'Une réservation terminée est conservée dans l’historique : suppression impossible.';
}
