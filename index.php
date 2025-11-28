<?php
session_start();
include "db.php"; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  $res = mysqli_query($conn, $sql);
  $user = mysqli_fetch_assoc($res);

  if ($user) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    if ($user['role'] == 'admin') {
      header("Location: admin/dashboard.php");
    } else {
      header("Location: user/dashboard.php");
    }
  } else {
    echo "<script>alert('Invalid Username or Password');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>College Admission System - Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
      font-family: Arial, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
      width: 350px;
    }
    .login-box h3 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
  </style>
</head>

<body>
  <div class="login-box">
    <h3>College Admission Login</h3>
    <form method="POST" onsubmit="return validateForm()">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="Enter Username">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password">
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

  <!-- JS Validation -->
  <script>
    function validateForm() {
      let user = document.getElementById("username").value.trim();
      let pass = document.getElementById("password").value.trim();

      if (user === "" || pass === "") {
        alert("Please enter both username and password!");
        return false;
      }

      // simple user feedback animation
      document.querySelector('.login-box').style.boxShadow = "0px 0px 25px rgba(0, 123, 255, 0.6)";
      setTimeout(() => {
        document.querySelector('.login-box').style.boxShadow = "0px 0px 15px rgba(0,0,0,0.2)";
      }, 800);

      return true; // continue with form submit
    }
  </script>

  <!-- Bootstrap JS (Optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
