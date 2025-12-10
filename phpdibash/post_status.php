<?php
// post_status.php
$mysqli = new mysqli("localhost", "root", "", "laundry_db");

if ($mysqli->connect_errno) {
   echo "Failed to connect to MySQL: " . $mysqli->connect_error;
   exit();
}

if (isset($_POST['send_status'])) {
   $email = $_POST['email'];
   $status = $_POST['statusType'];
   $notes = isset($_POST['notes']) ? $_POST['notes'] : '';
   
   // Check if status column exists, if not, add it
   $check_column = $mysqli->query("SHOW COLUMNS FROM book_form LIKE 'status'");
   if ($check_column->num_rows == 0) {
      $mysqli->query("ALTER TABLE book_form ADD status VARCHAR(50) DEFAULT 'Order Received'");
   }
   
   // Check if notes column exists, if not, add it
   $check_notes = $mysqli->query("SHOW COLUMNS FROM book_form LIKE 'admin_notes'");
   if ($check_notes->num_rows == 0) {
      $mysqli->query("ALTER TABLE book_form ADD admin_notes TEXT");
   }
   
   // Update the status and notes
   $update_sql = "UPDATE book_form SET status = '$status'";
   
   if (!empty($notes)) {
      $notes_escaped = $mysqli->real_escape_string($notes);
      $update_sql .= ", admin_notes = '$notes_escaped'";
   }
   
   $update_sql .= " WHERE email = '$email'";
   
   if ($mysqli->query($update_sql)) {
      header("Location: dashboard.php?message=Status updated successfully");
   } else {
      header("Location: dashboard.php?error=Failed to update status: " . $mysqli->error);
   }
   
   $mysqli->close();
   exit();
} else {
   header("Location: dashboard.php");
   exit();
}
?>