<?php
require __DIR__.'/../../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
$file = tempnam(sys_get_temp_dir(), 'pefy-xlsx-');
try {
    $book = new Spreadsheet();
    $book->getActiveSheet()->setCellValue('A1', 'Éducation');
    $book->getActiveSheet()->setCellValue('B1', 42);
    (new Xlsx($book))->save($file);
    $loaded = IOFactory::load($file);
    if ($loaded->getActiveSheet()->getCell('A1')->getValue() !== 'Éducation' ||
        $loaded->getActiveSheet()->getCell('B1')->getValue() !== 42) {
        throw new RuntimeException('Spreadsheet round-trip failed');
    }
    echo "Spreadsheet round-trip passed\n";
} finally {
    if (is_file($file)) { unlink($file); }
}
