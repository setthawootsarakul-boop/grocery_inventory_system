<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Dompdf\Dompdf;
use Dompdf\Options;

echo "Metric Generation Script...\n";

$fontDir = storage_path('fonts');
$normalFile = public_path('fonts/THSarabunNew.ttf');
$boldFile = public_path('fonts/THSarabunNew-Bold.ttf');

function generate_metrics($file, $family, $weight)
{
    echo "Generating metrics for $family ($weight)...\n";
    $options = new Options();
    $options->set('fontDir', storage_path('fonts'));
    $options->set('fontCache', storage_path('fonts'));
    $dompdf = new Dompdf($options);

    // We use loadHTML with a specific font weight to force metric generation
    $html = "<html><head><style>@font-face { font-family: '$family'; src: url('$file'); font-weight: $weight; }</style></head><body><div style='font-family: \"$family\"; font-weight: $weight;'>Thai</div></body></html>";
    $dompdf->loadHTML($html);
    $dompdf->render();
}

generate_metrics($normalFile, 'thsarabunnew', 'normal');
generate_metrics($boldFile, 'thsarabunnew', 'bold');

echo "Metrics generated. Checking storage/fonts...\n";
