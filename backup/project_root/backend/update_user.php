<?php
   include 'db.php';

   if ($_SERVER['REQUEST_METHOD'] === 'POST')
   {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $dob = $_POST['dob'];
    $age = intval($_POST['age']);

    if (empty($name) || empty($email)|| empty($mobile) || empty($dob) || $age <= 0){
        echo "All field are required and age must be valid";
        exit;
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo 'Invalid email format';
        exit;
    }
    if (!preg_match('?^\d{10}$/', $mobile)){
        echo "Mobile must be exactly 10 digits.";
        exit;
    }

    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, mobile = ?, dob = ?, age = ? WHERE id = ?");
    $stmt->bind_param("ssssii", $name, $email, $mobile, $dob, $age, $id);

    if ($stmt->execute()){
        header("Location: ../admin.php?success=1");
        exit;
    }else{
        echo "Error updating user: " . $stmt->error;
    }
    }else{
        echo "Invalid request. ";
    }
?>