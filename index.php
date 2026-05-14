<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
    <h2>Bank Login / Join</h2>
    <form method="POST">
        <input type="text" name="user" placeholder="Username" required>
        <input type="password" name="pass" placeholder="Password" required>
        <button type="submit" name="login" class="btn login">Login</button>
        <button type="submit" name="register" class="btn" style="background:#6c757d; margin-top:5px;">Register New Account</button>
    </form>
    <?php
    if(isset($_POST['register'])){
        $u = $_POST['user']; $p = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users (username, password, balance) VALUES ('$u', '$p', 100.00)"); // $100 bonus
        echo "Account Created! Please Login.";
    }
    if(isset($_POST['login'])){
        $u = $_POST['user'];
        $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
        $user = mysqli_fetch_assoc($res);
        if($user && password_verify($_POST['pass'], $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
        } else { echo "Invalid Credentials"; }
    }
    ?>
</div>
</body>
</html>