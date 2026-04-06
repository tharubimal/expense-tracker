<?php
include 'auth.php';
include 'db.php';

if (
	!isset($_POST['id'], $_POST['title'], $_POST['amount'], $_POST['currency'], 
	$_POST['category'], $_POST['date']) ||
	!is_numeric($_POST['id']) ||
	!is_numeric($_POST['amount'])
) {
	header("Location: ../Frontend/dashboard.php?error=update_validation");
	exit;
}

$dateRaw = trim($_POST['date']);
$normalizedDate = '';

if ($dateRaw !== '') {
	$dateFormats = ['Y-m-d', 'm/d/Y', 'd/m/Y'];
	foreach ($dateFormats as $format) {
		$dateObj = DateTime::createFromFormat($format, $dateRaw);
		if ($dateObj && $dateObj->format($format) === $dateRaw) {
			$normalizedDate = $dateObj->format('Y-m-d');
			break;
		}
	}

	if ($normalizedDate === '') {
		$timestamp = strtotime($dateRaw);
		if ($timestamp !== false) {
			$normalizedDate = date('Y-m-d', $timestamp);
		}
	}
}

if ($normalizedDate === '') {
	header("Location: ../Frontend/dashboard.php?error=update_date");
	exit;
}

$stmt = $conn->prepare("UPDATE expenses SET title=?, amount=?, currency=?, category=?, expense_date=? WHERE id=? AND user_id=?");
$stmt->bind_param("sdsssii", $_POST['title'], $_POST['amount'], $_POST['currency'], $_POST['category'], 
$normalizedDate, $_POST['id'], $_SESSION['user_id']);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
	header("Location: ../Frontend/dashboard.php?success=updated");
} else {
	header("Location: ../Frontend/dashboard.php?error=update_failed");
}
exit;
?>