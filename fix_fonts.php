<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Dompdf\Dompdf;
use Dompdf\Options;

echo "Registering fonts as separate families...\n";

$options = new Options();
$options->set('fontDir', storage_path('fonts'));
$options->set('fontCache', storage_path('fonts'));

$dompdf = new Dompdf($options);
$fontMetrics = $dompdf->getFontMetrics();

$normalFile = public_path('fonts/THSarabunNew.ttf');
$boldFile = public_path('fonts/THSarabunNew-Bold.ttf');

// Register Normal family
$fontMetrics->registerFont(
    ['family' => 'thsarabunnew', 'style' => 'normal', 'weight' => 'normal'],
    $normalFile
);

// Register Bold family as its own "normal" style
$fontMetrics->registerFont(
    ['family' => 'thsarabunbold', 'style' => 'normal', 'weight' => 'normal'],
    $boldFile
);

// Trigger persistence
$dompdf->loadHTML("<style>.n { font-family: 'thsarabunnew'; } .b { font-family: 'thsarabunbold'; }</style><div class='n'>Thai</div><div class='b'>Thai Bold</div>");
$dompdf->render();

echo "Done.\n";
