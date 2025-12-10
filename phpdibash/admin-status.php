<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Status</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

   <style>
      .status-container {
         max-width: 800px;
         margin: 0 auto;
         padding: 20px;
      }
      
      .status-info {
         background-color: #f8f9fa;
         padding: 15px;
         border-radius: 5px;
         margin-bottom: 20px;
         font-size: 14px;
      }
      
      .status-form {
         background-color: white;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0 2px 10px rgba(0,0,0,0.1);
         font-size:12px;
      }
      
      .drp_btn {
         min-width: 100%;
         padding: 1.2rem 1.4rem;
         font-size: 1.6rem;
         color: var(--light-black);
         text-transform: none;
         margin-top: 1.5rem;
         border: 1px solid black;
      }
   </style>
</head>
<body>
<?php
// Database connection
$mysqli = new mysqli("localhost", "root", "", "laundry_db");

if ($mysqli->connect_errno) {
   echo "Failed to connect to MySQL: " . $mysqli->connect_error;
   exit();
}

// Get email from POST data
$email = "";
if (isset($_POST['status'])) {
   $email = $_POST['email'];
}

// Fetch order details for this email
$order_details = array();
if (!empty($email)) {
   $sql = "SELECT * FROM book_form WHERE email = '$email'";
   $result = $mysqli->query($sql);
   
   if ($result->num_rows > 0) {
      $order_details = $result->fetch_assoc();
   }
}

// Check if status column exists, if not, add it
$check_column = $mysqli->query("SHOW COLUMNS FROM book_form LIKE 'status'");
if ($check_column->num_rows == 0) {
   $mysqli->query("ALTER TABLE book_form ADD status VARCHAR(50) DEFAULT 'Order Received'");
}

// Check if admin_notes column exists, if not, add it
$check_notes = $mysqli->query("SHOW COLUMNS FROM book_form LIKE 'admin_notes'");
if ($check_notes->num_rows == 0) {
   $mysqli->query("ALTER TABLE book_form ADD admin_notes TEXT");
}
?>

<section class="header">
   <a href="dashboard.php" class="logo">Laundry Management System</a>
   <nav class="navbar">
      <a href="dashboard.php">Dashboard</a>
      <a href="admin.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<section class="booking">
   <h1 class="heading-title">Update Order Status</h1>

   <div class="status-container">
      <?php if (!empty($order_details)): ?>
         <div class="status-info">
            <h3>Order Details:</h3>
            <p><strong>Customer:</strong> <?php echo $order_details['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $order_details['email']; ?></p>
            <p><strong>Service Type:</strong> <?php echo ucfirst($order_details['servicetype']); ?></p>
            <p><strong>Order Date:</strong> <?php echo $order_details['date']; ?></p>
            <p><strong>Current Status:</strong> 
               <?php 
               if (isset($order_details['status'])) {
                  echo $order_details['status']; 
               } else {
                  echo "Order Received";
               }
               ?>
            </p>
         </div>

         <form action="post_status.php" method="post" class="status-form">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            
            <div class="flex">
               <div class="inputBox">
                  <span>Update Status:</span>
                  <select name="statusType" class="box drp_btn">
                     <option value="Order Received" <?php echo (isset($order_details['status']) && $order_details['status'] == 'Order Received') ? 'selected' : ''; ?>>Order Received</option>
                     <option value="In Progress" <?php echo (isset($order_details['status']) && $order_details['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                     <option value="Ready for Pickup" <?php echo (isset($order_details['status']) && $order_details['status'] == 'Ready for Pickup') ? 'selected' : ''; ?>>Ready for Pickup</option>
                     <option value="Completed" <?php echo (isset($order_details['status']) && $order_details['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                     <option value="Cancelled" <?php echo (isset($order_details['status']) && $order_details['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                  </select>
               </div>
            </div>
            
            <div class="inputBox">
               <span>Additional Notes (Optional):</span>
               <textarea name="notes" placeholder="Add any additional notes here" class="box" rows="3"><?php echo isset($order_details['admin_notes']) ? $order_details['admin_notes'] : ''; ?></textarea>
            </div>
            
            <center>
               <input type="submit" value="Update Status" class="btn" name="send_status">
            </center>
         </form>
      <?php else: ?>
         <div class="status-info">
            <p>No order found with the provided email address.</p>
            <a href="dashboard.php" class="btn">Return to Dashboard</a>
         </div>
      <?php endif; ?>
   </div>
</section>

<section class="footer">
   <div class="box-container">
      <div class="box">
         <h3>Quick Links</h3>
         <a href="home.php"> <i class="fas fa-angle-right"></i> Home</a>
         <a href="about.php"> <i class="fas fa-angle-right"></i> About</a>
         <a href="package.php"> <i class="fas fa-angle-right"></i> Package</a>
         <a href="book.php"> <i class="fas fa-angle-right"></i> Book</a>
      </div>

      <div class="box">
         <h3>HelpDesk</h3>
         <a href="about.php"> <i class="fas fa-angle-right"></i> About us</a>
         <a href="https://en.wikipedia.org/wiki/Privacy_policy"> <i class="fas fa-angle-right"></i> Privacy policy</a>
         <a href="terms.php"> <i class="fas fa-angle-right"></i> Terms of use</a>
      </div>

      <div class="box">
         <h3>Contact Us</h3>
         <a href="contact.php"> <i class="fas fa-phone"></i> Dibash Giri </a>
         <a> <i class="fas fa-envelope"></i> laundrymanagement@gmail.com </a>
         <a> <i class="fas fa-map"></i> Nagarjun, Kathmandu</a>
      </div>

      <div class="box">
         <h3>Social Media Handles</h3>
         <a href="www.facebook.com"> <i class="fab fa-facebook-f"></i> Facebook </a>
         <a href="www.twitter.com"> <i class="fab fa-twitter"></i> Twitter </a>
         <a href="www.instagram.com"> <i class="fab fa-instagram"></i> Instagram </a>
      </div>
   </div>

   <div class="credit">All rights reserved!</div>
</section>

<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>