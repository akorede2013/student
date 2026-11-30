<?php

require_once "connect.php";


// ==================================================
// PHP SPREADSHEET
// ==================================================

require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;


// ==================================================
// GET ALL STUDENTS
// ==================================================

$result = $conn->query(
    "SELECT *
     FROM teachers
     ORDER BY id DESC"
);


if (!$result) {
    die("Unable to retrieve teachers records.");
}


// ==================================================
// CREATE EXCEL WORKBOOK
// ==================================================

$spreadsheet = new Spreadsheet();

$sheet = $spreadsheet->getActiveSheet();

$sheet->setTitle("teachers Records");


// ==================================================
// TITLE
// ==================================================

$sheet->mergeCells('A1:I1');

$sheet->setCellValue(
    'A1',
    'School teachers Records'
);

$sheet->getStyle('A1')
    ->getFont()
    ->setBold(true)
    ->setSize(16);

$sheet->getStyle('A1')
    ->getAlignment()
    ->setHorizontal(
        Alignment::HORIZONTAL_CENTER
    );


// ==================================================
// TABLE HEADERS
// ==================================================

$headers = [
    'ID',
    'Name',
    'Email',
    'Phone',
    'Course',
    'Gender',
    'Address',
    'Status',
    'Date Registered'
];


// ==================================================
// HEADER ROW
// ==================================================

$column = 'A';

foreach ($headers as $header) {

    $sheet->setCellValue(
        $column . '3',
        $header
    );

    $column++;
}


// ==================================================
// HEADER STYLE
// ==================================================

$sheet->getStyle('A3:J3')
    ->getFont()
    ->setBold(true);

$sheet->getStyle('A3:J3')
    ->getFill()
    ->setFillType(
        Fill::FILL_SOLID
    )
    ->getStartColor()
    ->setARGB('2C3E50');

$sheet->getStyle('A3:J3')
    ->getFont()
    ->getColor()
    ->setARGB('FFFFFF');

$sheet->getStyle('A3:J3')
    ->getAlignment()
    ->setHorizontal(
        Alignment::HORIZONTAL_CENTER
    );


// ==================================================
// WRITE ALL STUDENTS
// ==================================================

$row = 4;

while ($teachers = $result->fetch_assoc()) {

    $sheet->setCellValue(
        'A' . $row,
        $teachers['id']
    );

    $sheet->setCellValue(
        'B' . $row,
        $teachers['name']
 );
    $sheet->setCellValue(
        'C' . $row,
        $teachers['email']
    );

    $sheet->setCellValue(
        'D' . $row,
        $teachers['phone']
    );

    $sheet->setCellValue(
        'E' . $row,
        $teachers['course']
    );

    $sheet->setCellValue(
        'F' . $row,
        $teachers['gender']
    );

    $sheet->setCellValue(
        'H' . $row,
        $teachers['address']
    );

    $sheet->setCellValue(
        'I' . $row,
        $gteachers['status']
    );

    $sheet->setCellValue(
        'J' . $row,
        $teachers['created_at']
    );

    $row++;
}


// ==================================================
// BORDERS
// ==================================================

$lastRow = $row - 1;

if ($lastRow >= 3) {

    $sheet->getStyle(
        'A3:J' . $lastRow
    )
    ->getBorders()
    ->getAllBorders()
    ->setBorderStyle(
        Border::BORDER_THIN
    );
}


// ==================================================
// COLUMN WIDTHS
// ==================================================

$sheet->getColumnDimension('A')->setWidth(10);
$sheet->getColumnDimension('B')->setWidth(30);
$sheet->getColumnDimension('C')->setWidth(35);
$sheet->getColumnDimension('D')->setWidth(18);
$sheet->getColumnDimension('E')->setWidth(25);
$sheet->getColumnDimension('F')->setWidth(15);
$sheet->getColumnDimension('G')->setWidth(18);
$sheet->getColumnDimension('H')->setWidth(45);
$sheet->getColumnDimension('I')->setWidth(15);
$sheet->getColumnDimension('J')->setWidth(22);


// ==================================================
// FREEZE HEADER ROW
// ==================================================

$sheet->freezePane('A4');


// ==================================================
// DOWNLOAD EXCEL FILE
// ==================================================

$filename =
    "students_"
    . date('Y-m-d_H-i-s')
    . ".xlsx";


// ==================================================
// CLEAR OUTPUT BUFFER
// ==================================================

while (ob_get_level()) {
    ob_end_clean();
}


// ==================================================
// HEADERS
// ==================================================

header(
    'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
);

header(
    'Content-Disposition: attachment; filename="' .
    $filename .
    '"'
);

header(
    'Cache-Control: max-age=0'
);


// ==================================================
// CREATE EXCEL WRITER
// ==================================================

$writer = new Xlsx($spreadsheet);

$writer->save('php://output');

exit();

?>