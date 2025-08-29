<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
</head>
<body>
    <h2>Register</h2>
    <form method="post" action="backend/register.php" onsubmit="return validateForm();"><br>
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" id="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        mobile: <input type="text" id="mobile" name="mobile" required><br><br>
        DOB: <input type="date" id="dob" name="dob" required><br><br>
        Age: <input type="text" id="age" name="age" required><br><br>
        <button type="submit">Register</button>
    </form>

    <script>
        document.getElementById('dob'),addEventListener('change', function () {
        let dob = new Date(this.value);
       });

       function validateForm(){
        const email = document.getElementById('email').value;
        const mobile = document.getElementById('mobile').value;

        const emailpattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.text(email)){
            alert("Invalid email format");
            return false;
        }
        if(!/^\d{10}$/.test(mobile)){
            alert("mobile must be 10 digits");
            return false;
        }
        return true;
       }
    </script>
</body>
</html>