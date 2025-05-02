<?php

use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;

require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/StripWriter.php";

$defaultConfig = (new ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$pdf = new Mpdf([
    'tempDir' => __DIR__ . '/custom/temp/dir/path',
    'fontDir' => array_merge($fontDirs, [
        __DIR__ . '/font/',
    ]),
    'fontdata' => $fontData + [ // lowercase letters only in font key
            'markazitext' => [
                'R' => 'MarkaziText-Regular.ttf',
                'B' => 'MarkaziText-Bold.ttf',
            ],
            'scheherazade' => [
                'R' => 'Scheherazade-Regular.ttf',
                'B' => 'Scheherazade-Bold.ttf',
            ]
        ],
    'default_font' => 'scheherazade'
]);

$pdf->AddPage();

$stripWriter = new StripWriter();
$csv = array_map('str_getcsv', file('php://input'));
foreach ($csv as $line) {
    if ($line != "") {
        $stripWriter->writeStrip($pdf, $line);
    }
}

$pdf->Output();