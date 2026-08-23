<?php
session_start();
include 'db.php';

$success = "";
$error = "";

// Volunteer register krnna form submit unoth
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        $error = "Volunteer wenna login wenna one.";
    } else {
        $user_id = $_SESSION['user_id'];
        $activity_id = $_POST['activity_id'];

        // Dnma register wela thiynwd check krnna
        $check_stmt = $conn->prepare("SELECT * FROM volunteers WHERE user_id = ? AND activity_id = ?");
        $check_stmt->bind_param("ii", $user_id, $activity_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "Me activity ekt dnma register wela thiynwa.";
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO volunteers (user_id, activity_id) VALUES (?, ?)");
            $insert_stmt->bind_param("ii", $user_id, $activity_id);
            if ($insert_stmt->execute()) {
                $success = "Volunteer registration success!";
            } else {
                $error = "Error ekk una.";
            }
        }
    }
}

// Activities okkoma, place nama ekkama gnnna
$sql = "SELECT activities.*, places.place_name 
        FROM activities 
        JOIN places ON activities.place_id = places.place_id
        ORDER BY activities.activity_date ASC";
$activities = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Activities - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <p style="text-align:center;"><a href="index.php">Home ekt yanna</a></p>

    <h1>Activities & Volunteering</h1>

    <?php if ($error != ""): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <p style="color:green; text-align:center;"><?php echo $success; ?></p>
    <?php endif; ?>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:15px;">
        <?php while ($activity = $activities->fetch_assoc()): ?>
            <div class="place-card" style="max-width:300px;">
                <h3><?php echo htmlspecialchars($activity['activity_name']); ?></h3>
                <p><strong>Type:</strong> <?php echo htmlspecialchars($activity['activity_type']); ?></p>
                <p><strong>Place:</strong> <?php echo htmlspecialchars($activity['place_name']); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($activity['activity_date']); ?></p>
                <p><?php echo htmlspecialchars($activity['description']); ?></p>

                <form method="POST" action="activities.php">
                    <input type="hidden" name="activity_id" value="<?php echo $activity['activity_id']; ?>">
                    <button type="submit">Volunteer wenna</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>