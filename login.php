<?php
session_start();
include "db.php";

if(isset($_POST['login']))
{
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email' AND password='$password'"
    );

    if(mysqli_num_rows($query) == 1)
    {
        $_SESSION['user'] = $email;
        header("location:dashboard.php");
    }
    else
    {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }
        .box