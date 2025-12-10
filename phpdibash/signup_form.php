<?php
$connection = new mysqli('localhost', 'root', '', 'laundry_db');

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if (isset($_POST['send'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $securityquestion = trim($_POST['securityquestion']);
    $securityanswer = trim($_POST['securityanswer']);

    // ✅ Empty field check
    if (empty($name) || empty($email) || empty($password) || empty($phone) || empty($address) || empty($securityquestion) || empty($securityanswer)) {
        echo '<script>alert("Fields cannot be empty"); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Check if email already exists
    $check = $connection->prepare("SELECT email FROM signup_form WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo '<script>alert("Email already registered! Please login."); location.href="index.php";</script>';
        exit();
    }
    $check->close();

    // ✅ Secure password hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert user with prepared statement
    $stmt = $connection->prepare("INSERT INTO signup_form (name, email, password, phone, address, securityquestion, securityanswer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $hashed_password, $phone, $address, $securityquestion, $securityanswer);

    if ($stmt->execute()) {
        echo '<script>alert("Account Created Successfully. Please Login."); location.href="index.php";</script>';
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
$connection->close();
?>
