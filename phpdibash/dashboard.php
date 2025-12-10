<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Administrator Details</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

   <style>
      .requests-container {
         padding: 20px;
         background-color: #f9f9f9;
         border-radius: 10px;
         margin: 20px;
      }
      
      .request-card {
         background-color: white;
         border-radius: 8px;
         padding: 20px;
         margin-bottom: 20px;
         box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      
      .request-header {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin-bottom: 15px;
         border-bottom: 1px solid #eee;
         padding-bottom: 10px;
         font-size: 14px;
      }
      
      .request-details {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
         gap: 15px;
         margin-bottom: 15px;
         font-size: 14px;
      }
      
      .detail-item {
         margin-bottom: 8px;
         font-size: 16px;
      }
      
      .detail-label {
         font-weight: bold;
         color: #555;
         font-size: 16px;
      }
      
      .status-badge {
         display: inline-block;
         padding: 5px 10px;
         border-radius: 20px;
         font-size: 14px;
         font-weight: bold;
      }
      
      .status-received {
         background-color: #e3f2fd;
         color: #1976d2;
      }
      
      .status-progress {
         background-color: #fff8e1;
         color: #f57c00;
      }
      
      .status-ready {
         background-color: #e8f5e9;
         color: #388e3c;
      }
      
      .status-completed {
         background-color: #e8f5e9;
         color: #2e7d32;
      }
      
      .status-cancelled {
         background-color: #ffebee;
         color: #d32f2f;
      }
      
      .status-form {
         margin-top: 15px;
         text-align: right;
      }
      
      .submit-btn {
         background-color: #4CAF50;
         color: white;
         border: none;
         padding: 10px 20px;
         border-radius: 5px;
         cursor: pointer;
         font-size: 16px;
      }
      
      .submit-btn:hover {
         background-color: #45a049;
      }
      
      .no-requests {
         text-align: center;
         padding: 30px;
         color: #777;
      }
      
      .message {
         padding: 10px;
         margin: 10px 0;
         border-radius: 5px;
         text-align: center;
      }
      
      .success {
         background-color: #d4edda;
         color: #155724;
         border: 1px solid #c3e6cb;
      }
      
      .error {
         background-color: #f8d7da;
         color: #721c24;
         border: 1px solid #f5c6cb;
      }
   </style>
</head>
<body>
<section class="header">
   <a href="dashboard.php" class="logo">Laundry Management System</a>
   <nav class="navbar">
      <a href="admin.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<section class="packages">
   <div class="heading" style="background:url(images/footer-bg.jpg) no-repeat">
      <h1>Administrator Page</h1>
   </div>

   <div class="requests-container">
      <h2 style="text-transform: none;">
         <?php
         // Display messages
         if (isset($_GET['message'])) {
            echo '<div class="message success">' . $_GET['message'] . '</div>';
         }
         if (isset($_GET['error'])) {
            echo '<div class="message error">' . $_GET['error'] . '</div>';
         }
         
         echo'<h1>Laundry Requests:</h1>';
         $mysqli = new mysqli("localhost","root","","laundry_db");

         if ($mysqli->connect_errno) {
            echo "Failed to connect to MySQL: " . $mysqli->connect_error;
            exit();
         }

         // Check if status column exists, if not, add it
         $check_column = $mysqli->query("SHOW COLUMNS FROM book_form LIKE 'status'");
         if ($check_column->num_rows == 0) {
            $mysqli->query("ALTER TABLE book_form ADD status VARCHAR(50) DEFAULT 'Order Received'");
         }
         
         $sql = "SELECT * FROM book_form ORDER BY date DESC;";
         $result = $mysqli->query($sql);

         if ($result->num_rows > 0) {
            while($row = mysqli_fetch_assoc($result)){
               // Determine status class
               $status_class = 'status-received';
               if (isset($row['status'])) {
                  if ($row['status'] == 'In Progress') $status_class = 'status-progress';
                  else if ($row['status'] == 'Ready for Pickup') $status_class = 'status-ready';
                  else if ($row['status'] == 'Completed') $status_class = 'status-completed';
                  else if ($row['status'] == 'Cancelled') $status_class = 'status-cancelled';
               }
         ?>
               <div class="request-card">
                  <div class="request-header">
                     <h3>Order from: <?php echo $row["name"]; ?></h3>
                     <div>
                        <span class="order-date"><?php echo $row["date"]; ?></span>
                        <span class="status-badge <?php echo $status_class; ?>">
                           <?php echo isset($row['status']) ? $row['status'] : 'Order Received'; ?>
                        </span>
                     </div>
                  </div>
                  
                  <div class="request-details">
                     <div class="detail-item">
                        <span class="detail-label">Service Type:</span>
                        <span><?php echo ucfirst($row["servicetype"]); ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Topwear:</span>
                        <span><?php echo $row["topwear"] > 0 ? $row["topwear"] : '0'; ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Bottomwear:</span>
                        <span><?php echo $row["bottomwear"] > 0 ? $row["bottomwear"] : '0'; ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Woolen:</span>
                        <span><?php echo $row["woolen"] > 0 ? $row["woolen"] : '0'; ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Other Items:</span>
                        <span><?php echo !empty($row["others"]) ? $row["others"] : 'None'; ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Email:</span>
                        <span><?php echo $row["email"]; ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Phone:</span>
                        <span><?php echo $row["phone"]; ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">Address:</span>
                        <span><?php echo $row["address"]; ?></span>
                     </div>
                  </div>
                  
                  <?php if (!empty($row["description"])) { ?>
                     <div class="detail-item">
                        <span class="detail-label">Special Instructions:</span>
                        <p><?php echo $row["description"]; ?></p>
                     </div>
                  <?php } ?>
                  
                  <?php if (!empty($row["admin_notes"])) { ?>
                     <div class="detail-item">
                        <span class="detail-label">Admin Notes:</span>
                        <p style="color: #666; font-style: italic;"><?php echo $row["admin_notes"]; ?></p>
                     </div>
                  <?php } ?>
                  
                  <div class="status-form">
                     <form action="admin-status.php" method="post">
                        <input type="submit" value="Update Status" class="submit-btn" name="status">
                        <input type="hidden" name="email" value="<?php echo $row["email"]; ?>">
                     </form>
                  </div>
               </div>
         <?php 
            }
         } else {
            echo '<div class="no-requests">No laundry requests found.</div>';
         }
         
         $mysqli->close();
         ?>
      </h2>
   </div>
</section>

<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>