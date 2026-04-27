<?php
require 'vendor/autoload.php';
include 'db.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if(isset($_FILES['file'])) {

    $file = $_FILES['file']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $data = $sheet->toArray();

    foreach ($data as $index => $row) {

        if ($index == 0) continue; // skip header

        $name = $row[0];
        $department = $row[1];
        $salary = $row[2];
        $email = $row[3];

        $stmt = $conn->prepare("INSERT INTO employees (name, department, salary, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $department, $salary, $email);
        $stmt->execute();
    }

    echo "Upload successful!";
}
?>