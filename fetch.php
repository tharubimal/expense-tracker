<?php
include 'auth.php';
include 'db.php';

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

$res = $conn->query("SELECT * FROM expenses WHERE user_id=".$_SESSION['user_id']."
 AND MONTH(expense_date)=$month AND YEAR(expense_date)=$year ORDER BY id DESC");
$data=[];
while($row = $res->fetch_assoc()) $data[] = $row;
echo json_encode($data);
?>