<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// User ekt adala bookings okkoma, place nama ekkama gnnna
$sql = "SELECT bookings.*, places.place_name 
        FROM bookings 
        JOIN places ON bookings.place_id = places.place_id 
        WHERE bookings.user_id = ?
        ORDER BY bookings.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="index.php">Home ekt yanna</a></p>

    <h1>My Bookings</h1>

    <?php if ($bookings->num_rows == 0): ?>
        <p style="text-align:center;">Booking ekkth krla na tama.</p>
    <?php endif; ?>

    <?php while ($booking = $bookings->fetch_assoc()): ?>
        <div class="place-card">
            <h3><?php echo htmlspecialchars($booking['place_name']); ?></h3>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></p>
            <p><strong>People:</strong> <?php echo htmlspecialchars($booking['number_of_people']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($booking['status']); ?></p>
        </div>
    <?php endwhile; ?>

</body>
</html>