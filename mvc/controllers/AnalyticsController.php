<?php
/**
 * mvc/controllers/AnalyticsController.php — pilotage analytique admin.
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/AnalyticsModel.php';

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    private function normalizeRange($value)
    {
        $days = (int) $value;
        if (!in_array($days, array(7, 30, 90), true)) {
            $days = 30;
        }
        return $days;
    }

    public function index()
    {
        $days = $this->normalizeRange(isset($_GET['range']) ? $_GET['range'] : 30);

        $this->render('views/back/pages/analytics.php', array(
            'title' => 'Analytique',
            'days' => $days,
            'summary' => AnalyticsModel::summary($days),
            'series' => AnalyticsModel::revenueSeries($days),
            'breakdown' => AnalyticsModel::parkingBreakdown($days),
            'peak' => AnalyticsModel::peakHours($days),
            'statuses' => AnalyticsModel::statusBreakdown($days),
            'recent' => AnalyticsModel::recentTickets(8),
            'exportUrl' => url('admin/analytics/export&range=' . $days),
        ), 'views/back/layout.php');
    }

    public function export()
    {
        $days = $this->normalizeRange(isset($_GET['range']) ? $_GET['range'] : 30);
        $filename = 'smartpark-analytique-' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo AnalyticsModel::exportCsv($days);
        exit;
    }
}
