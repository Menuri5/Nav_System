<?php
session_start();
include 'db.php';

// Login wela ne nm booking krnna one - login page ekt yawnna
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['place_id'])) {
    die("Place ekk select krla na.");
}

$place_id = $_GET['place_id'];

// Place eke nama gnnna
$stmt = $conn->prepare("SELECT * FROM places WHERE place_id = ?");
$stmt->bind_param("i", $place_id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $booking_date = $_POST['booking_date'];
    $number_of_people = $_POST['number_of_people'];

    $insert_sql = "INSERT INTO bookings (user_id, place_id, booking_date, number_of_people) VALUES (?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("iisi", $user_id, $place_id, $booking_date, $number_of_people);

    if ($insert_stmt->execute()) {
        $success = "Booking success! My Bookings page eken balnna puluwan.";
    } else {
        $error = "Error ekk una, try krnna ayet.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Book <?php echo htmlspecialchars($place['place_name']); ?></h1>

    <?php if ($error != ""): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <p style="color:green; text-align:center;"><?php echo $success; ?></p>
        <p style="text-align:center;"><a href="my_bookings.php">My Bookings balnna</a></p>
    <?php else: ?>
        <form method="POST" action="booking.php?place_id=<?php echo $place_id; ?>" style="max-width:400px; margin:0 auto;">
            <label>Travel Date:</label><br>
            <input type="date" name="booking_date" required style="width:100%; padding:10px; margin-bottom:10px;"><br>

            <label>Number of People:</label><br>
            <input type="number" name="number_of_people" min="1" required style="width:100%; padding:10px; margin-bottom:10px;"><br>

            <button type="submit" style="width:100%;">Book Now</button>
        </form>
    <?php endif; ?>

</body>
</html>