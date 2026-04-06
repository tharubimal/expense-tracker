<?php 
include 'auth.php';
include 'db.php';

$uid = $_SESSION['user_id'];

// Validate inputs
if (
    isset($_POST['title'], $_POST['amount'], $_POST['currency'], $_POST['category'], 
    $_POST['date']) &&
    !empty($_POST['title']) &&
    is_numeric($_POST['amount'])
) {
    $title = trim($_POST['title']);
    $amount = floatval($_POST['amount']);
    $currency = $_POST['currency'];
    $category = $_POST['category'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO expenses (user_id, title, amount, currency,
     category, expense_date) VALUES (?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("isdsss", $uid, $title, $amount, $currency, $category, $date);

        if ($stmt->execute()) {
            header("Location: ../Frontend/dashboard.php?success=1");
            exit;
        } else {
            header("Location: ../Frontend/dashboard.php?error=save");
            exit;
        }

        $stmt->close();
    } else {
        header("Location: ../Frontend/dashboard.php?error=prepare");
        exit;
    }
} else {
    header("Location: ../Frontend/dashboard.php?error=validation");
    exit;
}
?>