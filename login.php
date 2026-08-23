<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Hash krl thiyna password eka, user danapu password eka ekk match wenwd check krnna
        if (password_verify($password, $user['password'])) {
            // Session ekt user details save krnna
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];

            header("Location: index.php");
            exit();
        } else {
            $error = "Password eka wrdi.";
        }
    } else {
        $error = "Me email eken account ekk na.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - EcoLanka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Login - EcoLanka</h1>

    <?php if ($error != ""): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php" style="max-width:400px; margin:0 auto;">
        <input type="email" name="email" placeholder="Email" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <input type="password" name="password" placeholder="Password" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
        <button type="submit" style="width:100%;">Login</button>
    </form>

    <p style="text-align:center;">Account ekk na nm - <a href="register.php">Register karanna</a></p>

</body>
</html>