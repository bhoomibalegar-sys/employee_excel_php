<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php';
include 'db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$result = $conn->query("SELECT * FROM employees");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->fromArray(['Name','Department','Salary','Email'], NULL, 'A1');

$rowNum = 2;

while($row = $result->fetch_assoc()){
    $sheet->fromArray([
        $row['name'],
        $row['department'],
        $row['salary'],
        $row['email']
    ], NULL, 'A'.$rowNum++);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="employees.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>