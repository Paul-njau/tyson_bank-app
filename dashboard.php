<?php include('db.php'); 
if(!isset($_SESSION['user_id'])) header("Location: index.php");
$uid = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
    <h2>Welcome, <?php echo $user['username']; ?></h2>
    <div class="balance">Balance: $<?php echo $user['balance']; ?></div>
    
    <form action="actions.php" method="POST">
        <input type="number" name="amount" placeholder="Amount" min="1" required>
        <button type="submit" name="deposit" class="btn deposit">Deposit</button>
        <button type="submit" name="withdraw" class="btn withdraw" style="margin-top:5px;">Withdraw</button>
    </form>

    <hr>
    <h3>Feedback</h3>
    <form action="actions.php" method="POST">
        <textarea name="msg" placeholder="Tell us something..."></textarea>
        <button type="submit" name="feedback" class="btn login">Send Feedback</button>
    </form>
    <br>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>