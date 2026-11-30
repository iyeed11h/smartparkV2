<?php
/**
 * config/QrCode.php — génération de QR code pour les cartes famille.
 *
 * Deux modes :
 *  - url() : service externe (qrserver.com) quand Internet est disponible ;
 *  - svg() : rendu local déterministe, utilisable en démo hors ligne.
 * Le mode local est un visuel de démonstration, pas un QR scannable certifié.
 */
class QrCode
{
    public static function url($data, $size = 200)
    {
        $size = max(80, min(600, (int) $size));
        return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size
            . '&data=' . rawurlencode((string) $data);
    }

    public static function img($data, $size = 200, $alt = 'QR code')
    {
        return '<img class="qr" width="' . (int) $size . '" height="' . (int) $size
            . '" src="' . e(self::url($data, $size)) . '" alt="' . e($alt) . '">';
    }

    /** SVG local (21x21) avec coins de repérage — suffisant pour la démo. */
    public static function svg($data, $size = 200)
    {
        $n = 21;
        $hash = md5((string) $data);
        $cells = '';
        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                $finder = (($x < 7 && $y < 7) || ($x > $n - 8 && $y < 7) || ($x < 7 && $y > $n - 8));
                $on = false;
                if ($finder) {
                    $ox = $x < 7 ? $x : $x - ($n - 7);
                    $oy = $y < 7 ? $y : $y - ($n - 7);
                    $on = ($ox === 0 || $ox === 6 || $oy === 0 || $oy === 6)
                        || ($ox >= 2 && $ox <= 4 && $oy >= 2 && $oy <= 4);
                } else {
                    $bit = hexdec($hash[($y * $n + $x) % 32]);
                    $on = (($bit >> ($x % 4)) & 1) === 1;
                }
                if ($on) {
                    $cells .= '<rect x="' . ($x * 2) . '" y="' . ($y * 2) . '" width="2" height="2"/>';
                }
            }
        }
        return '<svg class="qr" viewBox="0 0 42 42" width="' . (int) $size . '" height="' . (int) $size
            . '" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="QR code">'
            . '<rect width="42" height="42" fill="#fff"/><g fill="#0b1220">' . $cells . '</g></svg>';
    }
}
