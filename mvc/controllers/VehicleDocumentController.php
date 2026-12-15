<?php
/**
 * controllers/VehicleDocumentController.php — documents du véhicule.
 * 2e table du module Véhicule (assurance, carte grise, visite technique, vignette).
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/ModuleCrudController.php';
require_once __DIR__ . '/../models/VehicleRecordModel.php';
require_once __DIR__ . '/../models/VehicleDocumentRecordModel.php';

class VehicleDocumentController extends ModuleCrudController
{
    protected static $model = 'VehicleDocumentRecordModel';
    protected static $label = 'Document de véhicule';
    protected static $baseRoute = 'vehicule-documents';
    protected static $frontView = 'views/front/modules/vehicule_document/manage.php';
    protected static $backView = 'views/back/modules/vehicule_document/manage.php';
    protected static $ruleTexts = array(
        'Un seul document par type et par véhicule (pas deux assurances).',
        'Numéro de document unique.',
        'Indiquez si le document est valide ; le statut est ensuite calculé (Expiré, Expire bientôt, Non valide, Valide).',
        'Un véhicule qui possède des documents ne peut pas être supprimé.',
    );

    /** Ajoute la liste des véhicules et les types de documents aux vues. */
    protected function crudData($extra = array())
    {
        $data = parent::crudData(array_merge(array(
            'vehicles'        => VehicleDocumentRecordModel::vehicleChoices(),
            'docTypes'        => VehicleDocumentRecordModel::types(),
            'selectedVehicle' => isset($_GET['vehicle_id']) ? (string) $_GET['vehicle_id'] : '',
        ), $extra));

        /* Le conducteur ne voit que ses propres statistiques. */
        if (!has_role(array('Admin'))) {
            $u = current_user();
            $data['stats'] = VehicleDocumentRecordModel::statsForUser($u ? $u['id'] : 0);
        }
        return $data;
    }
}
