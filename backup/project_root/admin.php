<?php
session_start();
if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) die("Access denied");
include 'backend/db.php';
$users = $conn->query("SELECT * FROM users");
?>
<h2> Admin Panel</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>DOB</th>
        <th>Mobile</th>
        <th>Action</th>
    </tr>
    <?php while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['dob'] ?></td>
            <td><?= $row['age'] ?></td>
            <td><?= $row['mobile'] ?></td>
            <td><a >Edit</a></td>
        </tr>
     <?php endwhile; ?>   
</table>