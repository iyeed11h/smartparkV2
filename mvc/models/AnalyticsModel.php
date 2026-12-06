<?php
/**
 * mvc/models/AnalyticsModel.php — agrégation analytique admin (tickets + réservations).
 */

require_once __DIR__ . '/TicketModel.php';
require_once __DIR__ . '/ReservationRecordModel.php';
require_once __DIR__ . '/ParkingModel.php';

class AnalyticsModel
{
    private static function clampDays($days)
    {
        $days = (int) $days;
        if ($days < 7) {
            $days = 7;
        }
        if ($days > 90) {
            $days = 90;
        }
        return $days;
    }

    private static function periodBounds($days)
    {
        $days = self::clampDays($days);
        $end = date('Y-m-d');
        $start = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
        $prevEnd = date('Y-m-d', strtotime($start . ' -1 day'));
        $prevStart = date('Y-m-d', strtotime($prevEnd . ' -' . ($days - 1) . ' days'));
        return array(
            'days' => $days,
            'start' => $start,
            'end' => $end,
            'prev_start' => $prevStart,
            'prev_end' => $prevEnd,
        );
    }

    private static function inRange($date, $start, $end)
    {
        $d = self::normalizeDate($date);
        return $d !== '' && $d >= $start && $d <= $end;
    }

    private static function normalizeDate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $value, $m)) {
            return $m[0];
        }
        $ts = strtotime($value);
        return $ts ? date('Y-m-d', $ts) : '';
    }

    private static function ticketDate($ticket)
    {
        $date = self::normalizeDate(isset($ticket['date']) ? $ticket['date'] : '');
        if ($date !== '') {
            return $date;
        }
        return self::normalizeDate(isset($ticket['created_at']) ? $ticket['created_at'] : '');
    }

    private static function reservationDate($row)
    {
        return self::normalizeDate(isset($row['date']) ? $row['date'] : '');
    }

    private static function ticketRevenueCounts($ticket)
    {
        $status = isset($ticket['status']) ? (string) $ticket['status'] : '';
        return !in_array($status, array('Annulé', 'Expiré'), true);
    }

    private static function reservationRevenueCounts($row)
    {
        return isset($row['payment']) && (string) $row['payment'] === 'Payé';
    }

    private static function tickets()
    {
        return class_exists('TicketModel') ? TicketModel::all('id DESC') : array();
    }

    private static function reservations()
    {
        if (!class_exists('ReservationRecordModel')) {
            return array();
        }
        $rows = ReservationRecordModel::all();
        return is_array($rows) ? $rows : array();
    }

    /** Références de réservation déjà facturées via un billet (un seul paiement). */
    private static function linkedReservationRefs($tickets)
    {
        $refs = array();
        foreach ($tickets as $t) {
            $ref = isset($t['reservation_ref']) ? strtoupper(trim((string) $t['reservation_ref'])) : '';
            if ($ref !== '') {
                $refs[$ref] = true;
            }
        }
        return $refs;
    }

    private static function reservationIsLinked($row, $refs)
    {
        if (!isset($row['id'])) {
            return false;
        }
        return isset($refs['RS-' . strtoupper(trim((string) $row['id']))]);
    }

    private static function parkings()
    {
        return class_exists('ParkingModel') ? ParkingModel::all() : array();
    }

    private static function parkingIndex()
    {
        $index = array();
        foreach (self::parkings() as $p) {
            $id = isset($p['id']) ? (string) $p['id'] : '';
            $name = isset($p['name']) ? (string) $p['name'] : '';
            $short = isset($p['short']) ? (string) $p['short'] : $name;
            if ($id !== '') {
                $index['id:' . $id] = $p;
            }
            if ($name !== '') {
                $index['name:' . self::normKey($name)] = $p;
            }
            if ($short !== '') {
                $index['name:' . self::normKey($short)] = $p;
            }
        }
        return $index;
    }

    private static function normKey($value)
    {
        $value = strtolower(trim((string) $value));
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if ($converted !== false && $converted !== '') {
            $value = $converted;
        }
        $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
        return trim((string) $value);
    }

    private static function resolveParking($row, $index)
    {
        $pid = isset($row['parking_id']) ? (string) $row['parking_id'] : '';
        if ($pid !== '' && isset($index['id:' . $pid])) {
            return $index['id:' . $pid];
        }
        $name = isset($row['parking']) ? (string) $row['parking'] : '';
        $key = 'name:' . self::normKey($name);
        if ($name !== '' && isset($index[$key])) {
            return $index[$key];
        }
        return null;
    }

    private static function aggregate($start, $end)
    {
        $tickets = self::tickets();
        $reservations = self::reservations();
        $linkedRefs = self::linkedReservationRefs($tickets);
        $revenue = 0.0;
        $bookings = 0;
        $entries = 0;
        $exits = 0;

        foreach ($tickets as $t) {
            $d = self::ticketDate($t);
            if (!self::inRange($d, $start, $end)) {
                continue;
            }
            $bookings++;
            if (self::ticketRevenueCounts($t)) {
                $revenue += (float) (isset($t['amount']) ? $t['amount'] : 0);
            }
            $entryAt = self::normalizeDate(isset($t['entry_at']) ? $t['entry_at'] : '');
            $exitAt = self::normalizeDate(isset($t['exit_at']) ? $t['exit_at'] : '');
            if ($entryAt !== '' && self::inRange($entryAt, $start, $end)) {
                $entries++;
            }
            if ($exitAt !== '' && self::inRange($exitAt, $start, $end)) {
                $exits++;
            }
        }

        foreach ($reservations as $r) {
            if (self::reservationIsLinked($r, $linkedRefs)) {
                continue;
            }
            $d = self::reservationDate($r);
            if (!self::inRange($d, $start, $end)) {
                continue;
            }
            $bookings++;
            if (self::reservationRevenueCounts($r)) {
                $revenue += (float) (isset($r['amount']) ? $r['amount'] : 0);
            }
        }

        return array(
            'revenue' => round($revenue, 2),
            'bookings' => $bookings,
            'entries' => $entries,
            'exits' => $exits,
        );
    }

    private static function deltaPct($current, $previous)
    {
        $current = (float) $current;
        $previous = (float) $previous;
        if (abs($previous) < 0.00001) {
            if (abs($current) < 0.00001) {
                return 0.0;
            }
            return 100.0;
        }
        return round((($current - $previous) / abs($previous)) * 100, 1);
    }

    public static function summary($days = 30)
    {
        $p = self::periodBounds($days);
        $cur = self::aggregate($p['start'], $p['end']);
        $prev = self::aggregate($p['prev_start'], $p['prev_end']);

        $parkings = self::parkings();
        $totalCapacity = 0;
        foreach ($parkings as $pk) {
            $totalCapacity += (int) (isset($pk['total']) ? $pk['total'] : 0);
        }
        $parked = class_exists('TicketModel') ? count(TicketModel::parked()) : 0;
        $occupancy = $totalCapacity > 0 ? round(($parked / $totalCapacity) * 100, 1) : 0.0;
        if ($occupancy < 0) {
            $occupancy = 0.0;
        }
        if ($occupancy > 100) {
            $occupancy = 100.0;
        }

        $prevParked = 0;
        foreach (self::tickets() as $t) {
            $entry = self::normalizeDate(isset($t['entry_at']) ? $t['entry_at'] : '');
            $exit = self::normalizeDate(isset($t['exit_at']) ? $t['exit_at'] : '');
            if ($entry !== '' && $entry <= $p['prev_end'] && ($exit === '' || $exit > $p['prev_end'])) {
                $prevParked++;
            }
        }
        $prevOccupancy = $totalCapacity > 0 ? round(($prevParked / $totalCapacity) * 100, 1) : 0.0;
        if ($prevOccupancy < 0) {
            $prevOccupancy = 0.0;
        }
        if ($prevOccupancy > 100) {
            $prevOccupancy = 100.0;
        }

        $avgBasket = $cur['bookings'] > 0 ? round($cur['revenue'] / $cur['bookings'], 2) : 0.0;
        $ticketsInPeriod = 0;
        foreach (self::tickets() as $t) {
            if (self::inRange(self::ticketDate($t), $p['start'], $p['end'])) {
                $ticketsInPeriod++;
            }
        }

        return array(
            'revenue' => $cur['revenue'],
            'bookings' => $cur['bookings'],
            'tickets' => $ticketsInPeriod,
            'occupancy' => $occupancy,
            'avg_basket' => $avgBasket,
            'entries' => $cur['entries'],
            'exits' => $cur['exits'],
            'revenue_delta' => self::deltaPct($cur['revenue'], $prev['revenue']),
            'bookings_delta' => self::deltaPct($cur['bookings'], $prev['bookings']),
            'occupancy_delta' => round($occupancy - $prevOccupancy, 1),
            'active_parkings' => count($parkings),
        );
    }

    public static function revenueSeries($days = 30)
    {
        $p = self::periodBounds($days);
        $map = array();
        $cursor = strtotime($p['start']);
        $endTs = strtotime($p['end']);
        while ($cursor <= $endTs) {
            $d = date('Y-m-d', $cursor);
            $map[$d] = array(
                'date' => $d,
                'label' => date('d/m', $cursor),
                'revenue' => 0.0,
                'bookings' => 0,
            );
            $cursor = strtotime('+1 day', $cursor);
        }

        $tickets = self::tickets();
        $linkedRefs = self::linkedReservationRefs($tickets);
        foreach ($tickets as $t) {
            $d = self::ticketDate($t);
            if (!isset($map[$d])) {
                continue;
            }
            $map[$d]['bookings']++;
            if (self::ticketRevenueCounts($t)) {
                $map[$d]['revenue'] += (float) (isset($t['amount']) ? $t['amount'] : 0);
            }
        }
        foreach (self::reservations() as $r) {
            if (self::reservationIsLinked($r, $linkedRefs)) {
                continue;
            }
            $d = self::reservationDate($r);
            if (!isset($map[$d])) {
                continue;
            }
            $map[$d]['bookings']++;
            if (self::reservationRevenueCounts($r)) {
                $map[$d]['revenue'] += (float) (isset($r['amount']) ? $r['amount'] : 0);
            }
        }

        $out = array();
        foreach ($map as $row) {
            $row['revenue'] = round((float) $row['revenue'], 2);
            $row['bookings'] = (int) $row['bookings'];
            $out[] = $row;
        }
        return $out;
    }

    public static function parkingBreakdown($days = 30)
    {
        $p = self::periodBounds($days);
        $index = self::parkingIndex();
        $rows = array();
        foreach (self::parkings() as $pk) {
            $id = isset($pk['id']) ? (string) $pk['id'] : '';
            $rows[$id] = array(
                'id' => $id,
                'name' => isset($pk['name']) ? (string) $pk['name'] : $id,
                'revenue' => 0.0,
                'bookings' => 0,
                'occupancy' => 0.0,
                'color' => isset($pk['color']) ? (string) $pk['color'] : '#38e8d0',
                'free' => (int) (isset($pk['free']) ? $pk['free'] : 0),
                'total' => (int) (isset($pk['total']) ? $pk['total'] : 0),
            );
        }

        $ensure = function ($key, $label, $color) use (&$rows) {
            if (!isset($rows[$key])) {
                $rows[$key] = array(
                    'id' => $key,
                    'name' => $label,
                    'revenue' => 0.0,
                    'bookings' => 0,
                    'occupancy' => 0.0,
                    'color' => $color,
                    'free' => 0,
                    'total' => 0,
                );
            }
            return $key;
        };

        $tickets = self::tickets();
        $linkedRefs = self::linkedReservationRefs($tickets);
        foreach ($tickets as $t) {
            $d = self::ticketDate($t);
            if (!self::inRange($d, $p['start'], $p['end'])) {
                continue;
            }
            $pk = self::resolveParking($t, $index);
            if ($pk) {
                $key = (string) $pk['id'];
            } else {
                $name = isset($t['parking']) ? (string) $t['parking'] : 'Autre';
                $key = $ensure('unknown-' . self::normKey($name), $name !== '' ? $name : 'Autre', '#8b7cff');
            }
            if (!isset($rows[$key])) {
                continue;
            }
            $rows[$key]['bookings']++;
            if (self::ticketRevenueCounts($t)) {
                $rows[$key]['revenue'] += (float) (isset($t['amount']) ? $t['amount'] : 0);
            }
        }
        foreach (self::reservations() as $r) {
            if (self::reservationIsLinked($r, $linkedRefs)) {
                continue;
            }
            $d = self::reservationDate($r);
            if (!self::inRange($d, $p['start'], $p['end'])) {
                continue;
            }
            $pk = self::resolveParking($r, $index);
            if ($pk) {
                $key = (string) $pk['id'];
            } else {
                $name = isset($r['parking']) ? (string) $r['parking'] : 'Autre';
                $key = $ensure('unknown-' . self::normKey($name), $name !== '' ? $name : 'Autre', '#8b7cff');
            }
            if (!isset($rows[$key])) {
                continue;
            }
            $rows[$key]['bookings']++;
            if (self::reservationRevenueCounts($r)) {
                $rows[$key]['revenue'] += (float) (isset($r['amount']) ? $r['amount'] : 0);
            }
        }

        foreach ($rows as &$row) {
            $total = (int) $row['total'];
            $free = (int) $row['free'];
            $occ = $total > 0 ? (($total - $free) / $total) * 100 : 0;
            if ($occ < 0) {
                $occ = 0;
            }
            if ($occ > 100) {
                $occ = 100;
            }
            $row['occupancy'] = round($occ, 1);
            $row['revenue'] = round((float) $row['revenue'], 2);
            $row['bookings'] = (int) $row['bookings'];
        }
        unset($row);

        $out = array_values($rows);
        usort($out, function ($a, $b) {
            if ($a['revenue'] == $b['revenue']) {
                return $b['bookings'] - $a['bookings'];
            }
            return ($a['revenue'] < $b['revenue']) ? 1 : -1;
        });
        return $out;
    }

    public static function peakHours($days = 30)
    {
        $p = self::periodBounds($days);
        $hours = array();
        for ($h = 0; $h < 24; $h++) {
            $hours[$h] = array(
                'hour' => $h,
                'label' => sprintf('%02dh', $h),
                'entries' => 0,
                'intensity' => 0,
            );
        }

        foreach (self::tickets() as $t) {
            $entry = isset($t['entry_at']) ? (string) $t['entry_at'] : '';
            $d = self::normalizeDate($entry);
            if ($d === '' || !self::inRange($d, $p['start'], $p['end'])) {
                continue;
            }
            $ts = strtotime($entry);
            if (!$ts) {
                continue;
            }
            $h = (int) date('G', $ts);
            if (isset($hours[$h])) {
                $hours[$h]['entries']++;
            }
        }

        $max = 0;
        foreach ($hours as $row) {
            if ($row['entries'] > $max) {
                $max = $row['entries'];
            }
        }
        foreach ($hours as &$row) {
            $row['intensity'] = $max > 0 ? (int) round(($row['entries'] / $max) * 100) : 0;
        }
        unset($row);

        return array_values($hours);
    }

    public static function statusBreakdown($days = 30)
    {
        $p = self::periodBounds($days);
        $defs = array(
            'Réservé' => array('tone' => 'violet', 'color' => '#8b7cff'),
            'Entré' => array('tone' => 'mint', 'color' => '#38e8d0'),
            'Sorti' => array('tone' => 'blue', 'color' => '#4da3ff'),
            'Annulé' => array('tone' => 'red', 'color' => '#ff6b6b'),
            'Expiré' => array('tone' => 'orange', 'color' => '#ffb84d'),
        );
        $counts = array();
        foreach ($defs as $status => $_) {
            $counts[$status] = 0;
        }
        foreach (self::tickets() as $t) {
            $d = self::ticketDate($t);
            if (!self::inRange($d, $p['start'], $p['end'])) {
                continue;
            }
            $status = isset($t['status']) ? (string) $t['status'] : '';
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
        }
        $out = array();
        foreach ($defs as $status => $meta) {
            $out[] = array(
                'status' => $status,
                'count' => (int) $counts[$status],
                'tone' => $meta['tone'],
                'color' => $meta['color'],
            );
        }
        return $out;
    }

    public static function recentTickets($limit = 8)
    {
        $limit = max(1, (int) $limit);
        if (class_exists('TicketModel') && method_exists('TicketModel', 'recent')) {
            return TicketModel::recent($limit);
        }
        $all = self::tickets();
        return array_slice($all, 0, $limit);
    }

    public static function exportCsv($days = 30)
    {
        $p = self::periodBounds($days);
        $rows = array();

        $tickets = self::tickets();
        $linkedRefs = self::linkedReservationRefs($tickets);
        foreach ($tickets as $t) {
            $d = self::ticketDate($t);
            if (!self::inRange($d, $p['start'], $p['end'])) {
                continue;
            }
            $rows[] = array(
                'date' => $d,
                'ref' => isset($t['code']) ? (string) $t['code'] : '',
                'parking' => isset($t['parking']) ? (string) $t['parking'] : '',
                'spot' => isset($t['spot']) ? (string) $t['spot'] : '',
                'amount' => (float) (isset($t['amount']) ? $t['amount'] : 0),
                'status' => isset($t['status']) ? (string) $t['status'] : '',
                'entry' => isset($t['entry_at']) ? (string) $t['entry_at'] : '',
                'exit' => isset($t['exit_at']) ? (string) $t['exit_at'] : '',
                'type' => 'Billet',
                'sort' => $d . ' ' . (isset($t['created_at']) ? $t['created_at'] : ''),
            );
        }

        foreach (self::reservations() as $r) {
            if (self::reservationIsLinked($r, $linkedRefs)) {
                continue;
            }
            $d = self::reservationDate($r);
            if (!self::inRange($d, $p['start'], $p['end'])) {
                continue;
            }
            $ref = isset($r['id']) ? 'RS-' . $r['id'] : 'RS';
            $status = isset($r['payment']) ? (string) $r['payment'] : '';
            $rows[] = array(
                'date' => $d,
                'ref' => $ref,
                'parking' => isset($r['parking']) ? (string) $r['parking'] : '',
                'spot' => isset($r['spot']) ? (string) $r['spot'] : '',
                'amount' => (float) (isset($r['amount']) ? $r['amount'] : 0),
                'status' => $status,
                'entry' => '',
                'exit' => '',
                'type' => 'Réservation',
                'sort' => $d,
            );
        }

        usort($rows, function ($a, $b) {
            if ($a['sort'] === $b['sort']) {
                return strcmp((string) $a['ref'], (string) $b['ref']);
            }
            return ($a['sort'] < $b['sort']) ? 1 : -1;
        });

        $out = "\xEF\xBB\xBF";
        $out .= implode(';', array('Date', 'Référence', 'Parking', 'Place', 'Montant (DT)', 'Statut', 'Entrée', 'Sortie', 'Type')) . "\r\n";
        foreach ($rows as $r) {
            $out .= implode(';', array(
                self::csvField($r['date']),
                self::csvField($r['ref']),
                self::csvField($r['parking']),
                self::csvField($r['spot']),
                self::csvField(number_format((float) $r['amount'], 2, ',', '')),
                self::csvField($r['status']),
                self::csvField($r['entry']),
                self::csvField($r['exit']),
                self::csvField($r['type']),
            )) . "\r\n";
        }
        return $out;
    }

    private static function csvField($value)
    {
        $value = (string) $value;
        $value = str_replace('"', '""', $value);
        if (strpos($value, ';') !== false || strpos($value, '"') !== false || strpos($value, "\n") !== false || strpos($value, "\r") !== false) {
            return '"' . $value . '"';
        }
        return $value;
    }
}
