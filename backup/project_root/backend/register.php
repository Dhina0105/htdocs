<?php
   include 'db.php';

   $name = $_POST['name'];
   $email = $_POST['email'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
   $dob = $_POST['dob'];
   $age = $_POST['age'];
   $mobile = $_POST['mobile'];

   $isAdmin = 0;
   $result = $conn->query("SELECT COUNT(*) AS count FROM users");
   $row = $result->fetch_assoc();
   if($row['count'] == 0) $isAdmin = 1;
   $stmt = $conn->prepare("INSERT INTO users (name, email, password, dob, age, mobile, is_admin) VALUES (?, ?, ?, ?, ?, ?, ?)");
   $stmt->bind_param("ssssisi", $name, $email, $password, $dob, $age, $mobile, $isAdmin);

   if ($stmt->execute()){
    echo "Registerd successfully. <a href='../index.php'>Login here</a>";
   }else{
    echo "ERROR:" . $stmt->error;
   }
?>