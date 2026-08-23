<?php
session_start();
include 'db.php';

// Places okkoma database eken gnnna
$sql = "SELECT * FROM places";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>EcoLanka - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>EcoLanka Ecotourism</h1>

    <?php if (isset($_SESSION['user_id'])): ?>
        <p style="text-align:center;">Ayubowan, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
        <p style="text-align:center;"><a href="logout.php">Logout</a></p>
    <?php else: ?>
        <p style="text-align:center;">
            <a href="login.php">Login</a> | <a href="register.php">Register</a>
        </p>
    <?php endif; ?>

    <p style="text-align:center;">
        <a href="search.php">Places Search karanna</a>
        | <a href="activities.php">Activities</a>
        | <a href="donate.php">Donate</a>
    </p>

    <h2 style="text-align:center;">Ecotourism Places</h2>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:15px;">
        <?php while ($place = $result->fetch_assoc()): ?>
            <div class="place-card" style="max-width:250px;">
                <h3><?php echo htmlspecialchars($place['place_name']); ?></h3>
                <p><?php echo htmlspecialchars($place['location']); ?></p>
                <a href="place_detail.php?id=<?php echo $place['place_id']; ?>">Danganna</a>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>