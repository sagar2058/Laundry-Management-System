<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>LogIn</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   
<section class="header">
   <a href="index.php" class="logo">Laundry Management</a>
   <nav class="navbar">
      <a href="admin.php">Admin Page</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<div class="heading" style="background:url(images/footer-bg.jpg) no-repeat">
   <h1>Laundry Management</h1>
</div>

<section class="booking">
   <h1 class="heading-title">Please Login</h1>

   <form action="login.php" method="post" class="login-form">
      <div class="flex">
         <div class="inputBox">
            <h3>Email: </h3>
            <input type="email" placeholder="Enter Your Email" name="email" required>
         </div>
         <div class="inputBox">
            <h3>Password :</h3>
            <input type="password" placeholder="Enter Your Password" name="password" required>
         </div>
         <input type="submit" value="Login" class="btn" name="send">
      </div>   

      <center>
         <p>Are you an existing user? If NOT please Sign-up.</p>
         <div class="btn" onclick="location.href='signup.php';">Sign-up</div>
         <div class="btn" onclick="location.href='forgetpassword.php';">Forgot Password</div>
      </center>
   </form>

<?php
include 'connect.php';
session_start();

if(isset($_POST['send'])){
   $email = $_POST['email'];
   $pass = $_POST['password'];

   if(empty($email) || empty($pass)){
      echo "<script>alert('Fields cannot be empty');</script>";
   } else {
      // Fetch user by email
      $select_user = $conn->prepare("SELECT * FROM signup_form WHERE email = ?");
      $select_user->execute([$email]);
      $row = $select_user->fetch(PDO::FETCH_ASSOC);

      if($row && password_verify($pass, $row['password'])) {
         // ✅ Correct password
         $_SESSION["user_id"] = $row["email"]; 
         header('Location: home.php');
         exit();
      } else {
         // ❌ Wrong login
         echo "<script>alert('Login Failed! Try Again.'); window.location.href='login.php';</script>";
         exit();
      }
   }
}
?>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
