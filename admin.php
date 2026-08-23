<?php
session_start();
include 'db.php';

// Login wela ne nm, admin nathnm access denne ne
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// User admin dad kiyala check krnna
$check_stmt = $conn->prepare("SELECT is_admin FROM users WHERE user_id = ?");
$check_stmt->bind_param("i", $_SESSION['user_id']);
$check_stmt->execute();
$user = $check_stmt->get_result()->fetch_assoc();

if ($user['is_admin'] != 1) {
    die("Admin access witarai. Oyt me page ekt yanna puluwan kam ne.");
}

// Counts gnnna dashboard ekt
$total_users = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];
$total_places = $conn->query("SELECT COUNT(*) as cnt FROM places")->fetch_assoc()['cnt'];
$total_bookings = $conn->query("SELECT COUNT(*) as cnt FROM bookings")->fetch_assoc()['cnt'];
$total_donations = $conn->query("SELECT SUM(amount) as total FROM donations")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="index.php">Home ekt yanna</a></p>

    <h1>Admin Dashboard</h1>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:15px;">
        <div class="place-card" style="max-width:200px; text-align:center;">
            <h2><?php echo $total_users; ?></h2>
            <p>Total Users</p>
        </div>
        <div class="place-card" style="max-width:200px; text-align:center;">
            <h2><?php echo $total_places; ?></h2>
            <p>Total Places</p>
        </div>
        <div class="place-card" style="max-width:200px; text-align:center;">
            <h2><?php echo $total_bookings; ?></h2>
            <p>Total Bookings</p>
        </div>
        <div class="place-card" style="max-width:200px; text-align:center;">
            <h2>LKR <?php echo $total_donations ?? 0; ?></h2>
            <p>Total Donations</p>
        </div>
    </div>

    <h2 style="text-align:center;">Manage</h2>
    <p style="text-align:center;">
        <a href="admin_places.php">Places Manage karanna</a> | 
        <a href="admin_bookings.php">Bookings Manage karanna</a>
    </p>

</body>
</html>