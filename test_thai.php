<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Barryvdh\DomPDF\Facade\Pdf;

$regPath = public_path('fonts/Sarabun-Regular.ttf');
$boldPath = public_path('fonts/Sarabun-Bold.ttf');

$html = '<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @font-face {
            font-family: "Sarabun";
            src: url("' . $regPath . '") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: "Sarabun";
            src: url("' . $boldPath . '") format("truetype");
            font-weight: bold;
            font-style: normal;
        }
        body { 
            font-family: "Sarabun", sans-serif;
            font-size: 20px; 
        }
    </style>
</head>
<body>
    <p>Normal: รายงานสินค้าคงเหลือ ภาษาไทย (Regular)</p>
    <p><b>Bold: หัวข้อ รายงาน ภาษาไทย (Bold)</b></p>
    <p><strong>Strong: ทดสอบตัวหนาเพิ่มเติม</strong></p>
    <table border="1" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>ชื่อสินค้า</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>ยาสระผม</td>
                <td>ปกติ</td>
            </tr>
        </tbody>
    </table>
</body>
</html>';

$pdf = Pdf::loadHTML($html);
$pdf->save(public_path('test_sarabun.pdf'));

echo "PDF saved to public/test_sarabun.pdf\n";
