<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM donations WHERE user_id = ? ORDER BY donated_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$donations = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Donations - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="index.php">Home ekt yanna</a></p>

    <h1>My Donations</h1>

    <?php if ($donations->num_rows == 0): ?>
        <p style="text-align:center;">Donation ekkth krla na tama.</p>
    <?php endif; ?>

    <?php while ($donation = $donations->fetch_assoc()): ?>
        <div class="place-card">
            <h3>LKR <?php echo htmlspecialchars($donation['amount']); ?></h3>
            <p><strong>Purpose:</strong> <?php echo htmlspecialchars($donation['purpose']); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($donation['donated_at']); ?></p>
        </div>
    <?php endwhile; ?>

</body>
</html>