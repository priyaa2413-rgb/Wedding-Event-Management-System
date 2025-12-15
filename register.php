<?php
include "db.php";

if(isset($_POST['register']))
{
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Check if email already exists
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already registered');</script>";
    } else {
        $query = "INSERT INTO users(name,email,password) 
                  VALUES('$name','$email','$password')";
        mysqli_query($conn,$query);
        echo "<script>alert('Registration Successful');</script>";
        header("refresh:1;url=login.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }
        .box{
            width: 400px;
            margin: 100px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }
        h2{
            text-align:center;
            color:#b30059;
        }
        input,button{
            width:100%;
            padding:10px;
            margin:8px 0;
        }
        button{
            background:#b30059;
            color:white;
            border:none;
        }
    </style>
</head>

<body>
<div class="box">
    <h2>User Registration