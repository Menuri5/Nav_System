<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Place ekk select krla na.");
}

$place_id = $_GET['id'];

// Place eke details gnnna
$sql = "SELECT * FROM places WHERE place_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $place_id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();

if (!$place) {
    die("Me place eka hambe una ne.");
}

// Restaurants gnnna
$rest_stmt = $conn->prepare("SELECT * FROM restaurants WHERE place_id = ?");
$rest_stmt->bind_param("i", $place_id);
$rest_stmt->execute();
$restaurants = $rest_stmt->get_result();

// Guiders gnnna
$guide_stmt = $conn->prepare("SELECT * FROM guiders WHERE place_id = ?");
$guide_stmt->bind_param("i", $place_id);
$guide_stmt->execute();
$guiders = $guide_stmt->get_result();

// Hotels gnnna
$hotel_stmt = $conn->prepare("SELECT * FROM hotels WHERE place_id = ?");
$hotel_stmt->bind_param("i", $place_id);
$hotel_stmt->execute();
$hotels = $hotel_stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($place['place_name']); ?> - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="index.php">Home ekt yanna</a></p>

    <div class="place-card">
        <h2><?php echo htmlspecialchars($place['place_name']); ?></h2>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($place['location']); ?></p>
        <p><?php echo htmlspecialchars($place['description']); ?></p>
        <p style="text-align:center;"><a href="booking.php?place_id=<?php echo $place['place_id']; ?>">Book Now</a></p>
        <h3>Restaurants</h3>
        <?php while ($rest = $restaurants->fetch_assoc()): ?>
            <p>- <?php echo htmlspecialchars($rest['restaurant_name']); ?> (<?php echo htmlspecialchars($rest['contact_no']); ?>)</p>
        <?php endwhile; ?>

        <h3>Guiders</h3>
        <?php while ($guide = $guiders->fetch_assoc()): ?>
            <p>- <?php echo htmlspecialchars($guide['guider_name']); ?> (<?php echo htmlspecialchars($guide['contact_no']); ?>)</p>
        <?php endwhile; ?>

        <h3>Hotels</h3>
        <?php while ($hotel = $hotels->fetch_assoc()): ?>
            <p>- <?php echo htmlspecialchars($hotel['hotel_name']); ?> (<?php echo htmlspecialchars($hotel['price_range']); ?>)</p>
        <?php endwhile; ?>
    </div>

</body>
</html>