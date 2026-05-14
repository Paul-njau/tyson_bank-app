<?php include('db.php');
$uid = $_SESSION['user_id'];

if(isset($_POST['deposit'])){
    $amt = $_POST['amount'];
    mysqli_query($conn, "UPDATE users SET balance = balance + $amt WHERE id = $uid");
    header("Location: dashboard.php");
}

if(isset($_POST['withdraw'])){
    $amt = $_POST['amount'];
    $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT balance FROM users WHERE id = $uid"));
    if($res['balance'] >= $amt){
        mysqli_query($conn, "UPDATE users SET balance = balance - $amt WHERE id = $uid");
    }
    header("Location: dashboard.php");
}

if(isset($_POST['feedback'])){
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);
    $user = $_SESSION['username'];
    mysqli_query($conn, "INSERT INTO feedback (username, message) VALUES ('$user', '$msg')");
    header("Location: dashboard.php?sent=1");
}
?>