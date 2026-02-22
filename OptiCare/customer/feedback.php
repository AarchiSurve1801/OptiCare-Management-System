<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user'];

if(isset($_POST['send'])){

    $msg = $_POST['message'];

    $conn->query("INSERT INTO feedback(user_id,message)
    VALUES('".$user['id']."','$msg')");

    echo "Feedback Submitted!";
}
?>

<h2>Give Feedback</h2>

<form method="POST">
<textarea name="message" rows="5" cols="40" placeholder="Write feedback"></textarea><br><br>
<button name="send">Submit</button>
</form>