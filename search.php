<?php
include 'db.php';

$results = [];
$searched = false;

if (isset($_GET['place_name']) && $_GET['place_name'] != '') {
    $searched = true;
    $search_term = $_GET['place_name'];

    // Places table eken matching places search krnna
    $sql = "SELECT * FROM places WHERE place_name LIKE ?";
    $stmt = $conn->prepare($sql);
    $like_term = "%" . $search_term . "%";
    $stmt->bind_param("s", $like_term);
    $stmt->execute();
    $places_result = $stmt->get_result();

    while ($place = $places_result->fetch_assoc()) {
        $place_id = $place['place_id'];

        // Restaurants gnnna
        $rest_sql = "SELECT * FROM restaurants WHERE place_id = ?";
        $rest_stmt = $conn->prepare($rest_sql);
        $rest_stmt->bind_param("i", $place_id);
        $rest_stmt->execute();
        $restaurants = $rest_stmt->get_result();

        // Guiders gnnna
        $guide_sql = "SELECT * FROM guiders WHERE place_id = ?";
        $guide_stmt = $conn->prepare($guide_sql);
        $guide_stmt->bind_param("i", $place_id);
        $guide_stmt->execute();
        $guiders = $guide_stmt->get_result();

        // Hotels gnnna
        $hotel_sql = "SELECT * FROM hotels WHERE place_id = ?";
        $hotel_stmt = $conn->prepare($hotel_sql);
        $hotel_stmt->bind_param("i", $place_id);
        $hotel_stmt->execute();
        $hotels = $hotel_stmt->get_result();

        $results[] = [
            'place' => $place,
            'restaurants' => $restaurants,
            'guiders' => $guiders,
            'hotels' => $hotels
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ecotourism Place Search</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Ecotourism Place Search</h1>

    <form method="GET" action="search.php">
        <input type="text" name="place_name" placeholder="Place name danna (e.g. Yala)" 
               value="<?php echo isset($_GET['place_name']) ? htmlspecialchars($_GET['place_name']) : ''; ?>">
        <button type="submit">Search</button>
    </form>

    <?php if ($searched && count($results) == 0): ?>
        <p>Kisima place ekk hambe una ne.</p>
    <?php endif; ?>

    <?php foreach ($results as $r): ?>
        <div class="place-card">
            <h2><?php echo htmlspecialchars($r['place']['place_name']); ?></h2>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($r['place']['location']); ?></p>
            <p><?php echo htmlspecialchars($r['place']['description']); ?></p>

            <h3>Restaurants</h3>
            <?php while ($rest = $r['restaurants']->fetch_assoc()): ?>
                <p>- <?php echo htmlspecialchars($rest['restaurant_name']); ?> (<?php echo htmlspecialchars($rest['contact_no']); ?>)</p>
            <?php endwhile; ?>

            <h3>Guiders</h3>
            <?php while ($guide = $r['guiders']->fetch_assoc()): ?>
                <p>- <?php echo htmlspecialchars($guide['guider_name']); ?> (<?php echo htmlspecialchars($guide['contact_no']); ?>)</p>
            <?php endwhile; ?>

            <h3>Hotels</h3>
            <?php while ($hotel = $r['hotels']->fetch_assoc()): ?>
                <p>- <?php echo htmlspecialchars($hotel['hotel_name']); ?> (<?php echo htmlspecialchars($hotel['price_range']); ?>)</p>
            <?php endwhile; ?>
        </div>
    <?php endforeach; ?>

</body>