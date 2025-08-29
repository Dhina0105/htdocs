<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h2>login</h2>
    <form id="loginForm">
        Email: <input type="email" name="email" required><br><br>
        password: <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
    <div id="message"></div>
    <p><a href="register.php">Register</a>

    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        $.post('backend/login.php', $(this).serialize(), function(response) {
            $('#message').html(response);
        });
    });
    document.getElementById("loginForm").addEventListener("submit", function (e){
    e.preventDefault();

    const formData = new FormData(this);

    fetch("backend/login.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if (data === "success") {
            window.location.href = "dashboard.php"; 
        } else {
            document.getElementById("message").innerText = data;
        }
    })
    .catch(() => {
        document.getElementById("message").innerText = "Login failed.";
    });
});
    </script>
</body>
</html>