<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $amount = $_POST['amount'];
    $purpose = $_POST['purpose'];

    if ($amount <= 0) {
        $error = "Amount eka 0 ta wda ekk danna one.";
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO donations (user_id, amount, purpose) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("ids", $user_id, $amount, $purpose);

        if ($insert_stmt->execute()) {
            $success = "Donation eket bohoma sthuthi! Environment ekt help karapu ekt.";
        } else {
            $error = "Error ekk una, try krnna ayet.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Donate - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="index.php">Home ekt yanna</a></p>

    <h1>Donate - EcoLanka</h1>

    <?php if ($error != ""): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <p style="color:green; text-align:center;"><?php echo $success; ?></p>
        <p style="text-align:center;"><a href="my_donations.php">My Donations balnna</a></p>
    <?php else: ?>
        <form method="POST" action="donate.php" style="max-width:400px; margin:0 auto;">
            <label>Amount (LKR):</label><br>
            <input type="number" name="amount" min="1" step="0.01" required style="width:100%; padding:10px; margin-bottom:10px;"><br>

            <label>Purpose:</label><br>
            <select name="purpose" required style="width:100%; padding:10px; margin-bottom:10px;">
                <option value="Wildlife Conservation">Wildlife Conservation</option>
                <option value="Beach Cleaning">Beach Cleaning</option>
                <option value="Cultural Preservation">Cultural Preservation</option>
                <option value="General Fund">General Fund</option>
            </select><br>

            <button type="submit" style="width:100%;">Donate Now</button>
        </form>
    <?php endif; ?>

</body>
</html>