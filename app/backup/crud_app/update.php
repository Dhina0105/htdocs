<?php include "db.php";?>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD']== 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    mysqli_query($conn, "UPDATE users SET name='name', email='$email'WHERE id=$id");
    header("Location: read.php");
    exit;
}
?>
<form method="POST" action="">
    <input type="text" name="name" value="<?php echo $user['name'];?>" required><br><br>
    <input type="email" name="name" value="<?php echo $user['email'];?>" required><br><br>
    <button type="submit">Update User</button>
</form>