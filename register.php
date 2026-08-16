<?php


$host = "localhost";
$user = "Nic";
$pass = "Guipo1161?idk";
$dbname = "test_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST["register"])) {
   $fullname = trim($_POST["fullname"]);
   $email = trim($_POST["email"]);
   $password = $_POST["password"];
   $confirm_password = $_POST["confirm_password"];

   if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
       die("All fields are required.");
   }

   if ($password !== $confirm_password) {
       die("Passwords do not match.");
   }

   $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
   $check->bind_param("s", $email);
   $check->execute();
   $result = $check->get_result();

   if ($result->num_rows > 0) {
       die("Email already exists.");
   }

   $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
   $stmt->bind_param("sss", $fullname, $email, $hashed_password);

   if ($stmt->execute()) {
       echo "Registration successful!";
   } else {
       echo "Error: " . $stmt->error;
   }

   $stmt->close();
   $check->close();
   $conn->close();
}
?>