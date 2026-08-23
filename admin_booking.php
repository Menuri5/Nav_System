<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$check_stmt = $conn->prepare("SELECT is_admin FROM users WHERE user_id = ?");
$check_stmt->bind_param("i", $_SESSION['user_id']);
$check_stmt->execute();
$user = $check_stmt->get_result()->fetch_assoc();

if ($user['is_admin'] != 1) {
    die("Admin access witarai.");
}

$success = "";

// Status update krnna (Confirm/Cancel)
if (isset($_POST['booking_id']) && isset($_POST['status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $status, $booking_id);
    if ($stmt->execute()) {
        $success = "Booking status update wela!";
    }
}

// Bookings okkoma, user name + place name ekkama gnnna
$sql = "SELECT bookings.*, users.full_name, places.place_name 
        FROM bookings 
        JOIN users ON bookings.user_id = users.user_id
        JOIN places ON bookings.place_id = places.place_id
        ORDER BY bookings.created_at DESC";
$bookings = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="admin.php">Admin Dashboard ekt yanna</a></p>

    <h1>Manage Bookings</h1>

    <?php if ($success != ""): ?>
        <p style="color:green; text-align:center;"><?php echo $success; ?></p>
    <?php endif; ?>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:15px;">
        <?php while ($booking = $bookings->fetch_assoc()): ?>
            <div class="place-card" style="max-width:280px;">
                <h3><?php echo htmlspecialchars($booking['place_name']); ?></h3>
                <p><strong>User:</strong> <?php echo htmlspecialchars($booking['full_name']); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></p>
                <p><strong>People:</strong> <?php echo htmlspecialchars($booking['number_of_people']); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($booking['status']); ?></p>

                <form method="POST" action="admin_bookings.php">
                    <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                    <select name="status">
                        <option value="Pending" <?php echo $booking['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Confirmed" <?php echo $booking['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="Cancelled" <?php echo $booking['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>