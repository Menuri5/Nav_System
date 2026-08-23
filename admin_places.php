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
$error = "";

// Aluth place ekk add krnna
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_place'])) {
    $place_name = $_POST['place_name'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO places (place_name, location, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $place_name, $location, $description);
    if ($stmt->execute()) {
        $success = "Place ekk add wela!";
    } else {
        $error = "Error ekk una.";
    }
}

// Place ekk delete krnna
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM places WHERE place_id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $success = "Place eka delete wela!";
    } else {
        $error = "Delete krnna bee - me place ekt bookings/restaurants link wela thiynwa wenna puluwan.";
    }
}

$places = $conn->query("SELECT * FROM places");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Places - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="admin.php">Admin Dashboard ekt yanna</a></p>

    <h1>Manage Places</h1>

    <?php if ($error != ""): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <p style="color:green; text-align:center;"><?php echo $success; ?></p>
    <?php endif; ?>

    <h2 style="text-align:center;">Aluth Place ekk Add Krnna</h2>
    <form method="POST" action="admin_places.php" style="max-width:400px; margin:0 auto;">
        <input type="text" name="place_name" placeholder="Place Name" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <input type="text" name="location" placeholder="Location" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <textarea name="description" placeholder="Description" required style="width:100%; padding:10px; margin-bottom:10px;"></textarea><br>
        <button type="submit" name="add_place" style="width:100%;">Add Place</button>
    </form>

    <h2 style="text-align:center;">Existing Places</h2>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:15px;">
        <?php while ($place = $places->fetch_assoc()): ?>
            <div class="place-card" style="max-width:250px;">
                <h3><?php echo htmlspecialchars($place['place_name']); ?></h3>
                <p><?php echo htmlspecialchars($place['location']); ?></p>
                <a href="admin_places.php?delete=<?php echo $place['place_id']; ?>" 
                   onclick="return confirm('Delete krnna hariyd?');">Delete</a>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>