<?php
  include 'backend/db.php';

  if (!isset($_GET['id'])){
    echo "User ID not provided.";
    exit;
  }
  $id = intval($_GET['id']);

  $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 0){
    echo "User not found. ";
    exit;
  }
  $user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <form method="post" action="" onsubmit="return validateForm();">
        <label>Name:</label>
        <input type="text"  name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile" id="mobile" value="<?= htmlspecialchars($user['mobile']) ?>" required>

        <label>Date of birth</label>
        <input type="date" name="dob" id="dob" value="<?= $user['dob'] ?>" required>

        <label>Age:<label>
            <input type="text" name="age" id="age" value="<?= $user['age'] ?>" required>

            <button type="submit">Update</button>
    </form>
    <p><a href="admin.php">Back to Admin Panel</a></p>

    <script>
        document.getElementById('dob').addEventListener('change', function(){
            const dobValue = this.value;
            const ageInput = document.getElementById('age');
            if (!dobvalue){
                ageInput.value = '';
                return;
            }
            const dob = new Date(dobvalue);
            const today = new Date();

            if (isNaN(dob.getTime())){
                ageInput.value = '';
                return;
            }

            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();

            if (m < 0 || (m === 0 && today.getData() < dob.getData())){
                age--;
            }

            if (age < 0 || age > 120) {
                alert("Invalid Date of Birth. ");
                ageInput.value = '';
                return;
            }
            ageInput.value = age;
        });
         function validateForm() {
            const email = document.getElementById('email').value;
            const mobile = document.getElementById('mobile').value;

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                alert("Invalid email format");
                return false;
            }
            if (!/^\d{10}$/.test(mobile)){
                alert("mobile number must be exactly 10 digits");
                return false;
            }
            return true;
         }

        </script>
</body>
</html>