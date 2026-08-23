<?php
include 'db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Password ekk hash krl save krnna (security ekt)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Email eka dnma register wela thiynwd check krnna
    $check_sql = "SELECT * FROM users WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Me email eka dnma register wela thiynwa.";
    } else {
        $insert_sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sss", $full_name, $email, $hashed_password);

        if ($insert_stmt->execute()) {
            $success = "Register success! Dan login krnna puluwan.";
        } else {
            $error = "Error ekk una, try krnna ayet.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Register - EcoLanka</h1>

    <?php if ($error != ""): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <p style="color:green; text-align:center;"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="POST" action="register.php" style="max-width:400px; margin:0 auto;">
        <input type="text" name="full_name" placeholder="Full Name" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <input type="email" name="email" placeholder="Email" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <input type="password" name="password" placeholder="Password" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <button type="submit" style="width:100%;">Register</button>
    </form>

    <p style="text-align:center;">Account ekk dnma thiynwnm - <a href="login.php">Login karanna</a></p>

</body>
</html>