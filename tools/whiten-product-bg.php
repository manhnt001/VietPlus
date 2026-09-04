<?php
/**
 * Flood the studio backdrop of a product photo out to pure white.
 *
 * The backdrop is a smooth light gradient, so the fill is allowed to travel any
 * distance across flat areas but is stopped by local contrast: an edge (the rim
 * of a white can against grey) has a high 3x3 range, a backdrop gradient has
 * almost none. That keeps white products from dissolving into the background.
 *
 * Usage: php -d extension=gd whiten_bg.php <src> <dst> [lightMin] [edgeTol] [featherMin]
 */
ini_set('memory_limit', '2048M');
set_time_limit(0);

list(, $src, $dst) = $argv + [null, null, null];
$LIGHT_MIN   = isset($argv[3]) ? (int) $argv[3] : 168; // a backdrop pixel is never darker than this
$EDGE_TOL    = isset($argv[4]) ? (int) $argv[4] : 9;   // max 3x3 contrast the fill may cross
$FEATHER_MIN = isset($argv[5]) ? (int) $argv[5] : 200; // light fringe pixels touching the fill are pulled to white
$WHITE_ENOUGH = 246;                                  // a backdrop this light already needs no fixing

$info = getimagesize($src);
if (!$info) { fwrite(STDERR, "cannot read $src\n"); exit(1); }

switch ($info[2]) {
    case IMAGETYPE_JPEG: $im = imagecreatefromjpeg($src); break;
    case IMAGETYPE_PNG:  $im = imagecreatefrompng($src);  break;
    case IMAGETYPE_WEBP: $im = imagecreatefromwebp($src); break;
    default: fwrite(STDERR, "unsupported type $src\n"); exit(1);
}
if (!$im) { fwrite(STDERR, "decode failed $src\n"); exit(1); }

$w = imagesx($im);
$h = imagesy($im);
$n = $w * $h;

$R = new SplFixedArray($n);
$G = new SplFixedArray($n);
$B = new SplFixedArray($n);
$L = new SplFixedArray($n);   // min channel, used for the "is it light" test
$transparent = 0;
for ($y = 0, $i = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++, $i++) {
        $c = imagecolorat($im, $x, $y);
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        $R[$i] = $r; $G[$i] = $g; $B[$i] = $b;
        $L[$i] = min($r, $g, $b);
        if ((($c >> 24) & 0x7F) > 8) $transparent++;
    }
}

// A backdrop that is already white has nothing to gain from this pass, and the
// fill could swallow white props (a plate, a white surface) instead. Leave it.
$border = [];
for ($x = 0; $x < $w; $x++) { $border[] = $L[$x]; $border[] = $L[($h - 1) * $w + $x]; }
for ($y = 0; $y < $h; $y++) { $border[] = $L[$y * $w]; $border[] = $L[$y * $w + $w - 1]; }
sort($border);
$borderMedian = $border[intdiv(count($border), 2)];
if ($borderMedian >= $WHITE_ENOUGH) {
    imagedestroy($im);
    printf("%s  %dx%d  SKIPPED (backdrop already white, median %d)\n", basename($src), $w, $h, $borderMedian);
    exit(0);
}

// Images that already carry an alpha channel are cut out; leave them alone.
if ($transparent > $n * 0.02) {
    imagedestroy($im);
    printf("%s  %dx%d  SKIPPED (already transparent)\n", basename($src), $w, $h);
    exit(0);
}

// Local contrast: range of each channel over the 3x3 neighbourhood.
$E = new SplFixedArray($n);
for ($y = 0; $y < $h; $y++) {
    $y0 = max(0, $y - 1); $y1 = min($h - 1, $y + 1);
    for ($x = 0; $x < $w; $x++) {
        $x0 = max(0, $x - 1); $x1 = min($w - 1, $x + 1);
        $rMin = 255; $rMax = 0; $gMin = 255; $gMax = 0; $bMin = 255; $bMax = 0;
        for ($yy = $y0; $yy <= $y1; $yy++) {
            $row = $yy * $w;
            for ($xx = $x0; $xx <= $x1; $xx++) {
                $k = $row + $xx;
                $v = $R[$k]; if ($v < $rMin) $rMin = $v; if ($v > $rMax) $rMax = $v;
                $v = $G[$k]; if ($v < $gMin) $gMin = $v; if ($v > $gMax) $gMax = $v;
                $v = $B[$k]; if ($v < $bMin) $bMin = $v; if ($v > $bMax) $bMax = $v;
            }
        }
        $E[$y * $w + $x] = max($rMax - $rMin, $gMax - $gMin, $bMax - $bMin);
    }
}

$mask = new SplFixedArray($n);
$queue = new SplQueue();
$seed = static function ($i) use ($mask, $queue, $L, $E, $LIGHT_MIN, $EDGE_TOL) {
    if ($mask[$i] || $L[$i] < $LIGHT_MIN || $E[$i] > $EDGE_TOL) return;
    $mask[$i] = 1;
    $queue->enqueue($i);
};
for ($x = 0; $x < $w; $x++) { $seed($x); $seed(($h - 1) * $w + $x); }
for ($y = 0; $y < $h; $y++) { $seed($y * $w); $seed($y * $w + $w - 1); }

while (!$queue->isEmpty()) {
    $i = $queue->dequeue();
    $x = $i % $w;
    $y = intdiv($i, $w);
    if ($x > 0)      { $j = $i - 1;  if (!$mask[$j] && $L[$j] >= $LIGHT_MIN && $E[$j] <= $EDGE_TOL) { $mask[$j] = 1; $queue->enqueue($j); } }
    if ($x < $w - 1) { $j = $i + 1;  if (!$mask[$j] && $L[$j] >= $LIGHT_MIN && $E[$j] <= $EDGE_TOL) { $mask[$j] = 1; $queue->enqueue($j); } }
    if ($y > 0)      { $j = $i - $w; if (!$mask[$j] && $L[$j] >= $LIGHT_MIN && $E[$j] <= $EDGE_TOL) { $mask[$j] = 1; $queue->enqueue($j); } }
    if ($y < $h - 1) { $j = $i + $w; if (!$mask[$j] && $L[$j] >= $LIGHT_MIN && $E[$j] <= $EDGE_TOL) { $mask[$j] = 1; $queue->enqueue($j); } }
}

$filled = 0;
for ($i = 0; $i < $n; $i++) if ($mask[$i]) $filled++;

// A backdrop that barely fills the frame means the fill was blocked, not that
// the photo is already clean: bail out rather than paint speckles onto it.
$ratio = $filled / $n;
if ($ratio < 0.05) {
    imagedestroy($im);
    printf("%s  %dx%d  SKIPPED (only %.1f%% matched)\n", basename($src), $w, $h, 100 * $ratio);
    exit(0);
}

// The fill stops one pixel short of the subject, on the anti-aliased rim. Pull
// the light half of that rim to white so no grey outline survives.
for ($pass = 0; $pass < 2; $pass++) {
    $grow = [];
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $i = $y * $w + $x;
            if ($mask[$i] || $L[$i] < $FEATHER_MIN) continue;
            if (($x > 0 && $mask[$i - 1]) || ($x < $w - 1 && $mask[$i + 1])
             || ($y > 0 && $mask[$i - $w]) || ($y < $h - 1 && $mask[$i + $w])) {
                $grow[] = $i;
            }
        }
    }
    foreach ($grow as $i) $mask[$i] = 1;
}

$white = imagecolorallocate($im, 255, 255, 255);
for ($i = 0; $i < $n; $i++) {
    if ($mask[$i]) imagesetpixel($im, $i % $w, intdiv($i, $w), $white);
}

@mkdir(dirname($dst), 0777, true);
switch ($info[2]) {
    case IMAGETYPE_JPEG: imagejpeg($im, $dst, 92); break;
    case IMAGETYPE_PNG:  imagepng($im, $dst, 6);   break;
    case IMAGETYPE_WEBP: imagewebp($im, $dst, 92); break;
}
imagedestroy($im);

printf("%s  %dx%d  whitened %.1f%%\n", basename($src), $w, $h, 100 * $ratio);

/*
 * Notes from the first run over the product catalogue:
 *   - php -d extension=gd tools/whiten-product-bg.php <src> <dst> [lightMin] [edgeTol]
 *   - default edgeTol 9 suits studio shots of cans and boxes
 *   - white cartons (a white cap against a grey backdrop) need edgeTol 3, or the
 *     cap dissolves into the fill
 *   - photos of a white plate on an almost-white backdrop are not worth running:
 *     the plate goes with the backdrop. The backdrop-median guard catches most,
 *     always eyeball the result.
 *   - originals from that run: wp-content/uploads/.bg-original-backup/
 */
