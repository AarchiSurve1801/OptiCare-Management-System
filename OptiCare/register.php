<?php
include "includes/db.php";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$pass')";

    if($conn->query($sql)){
        echo "Registration Successful!";
    }else{
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Register</h2>

<form method="POST">
<input type="text" name="name" placeholder="Name" required><br><br>
<input type="email" name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button type="submit" name="register">Register</button>
</form>

</body>
</html>