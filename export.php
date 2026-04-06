<?php
include 'auth.php';
include 'db.php';

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=expenses_'.$month.'-'.$year.'.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Title','Amount','Currency','Category','Date']);

$res = $conn->query("SELECT * FROM expenses WHERE user_id=".$_SESSION['user_id']."
 AND MONTH(expense_date)=$month AND YEAR(expense_date)=$year ORDER BY expense_date DESC");

while($row = $res->fetch_assoc()){
    fputcsv($output, [$row['title'],$row['amount'],$row['currency'],$row['category'],
    $row['expense_date']]);
}

fclose($output);
?>