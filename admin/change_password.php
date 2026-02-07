<?php
session_start();
if (!isset($_SESSION['department_admin_id'])) {
    header("Location: subadmin_login.php");
    exit();
}

include("db.php");

$admin_id = $_SESSION['department_admin_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    $query = "SELECT password FROM department_admins WHERE id = $admin_id";
    $result = mysqli_query($conn, $query);
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($current_password, $admin['password'])) {
        if ($new_password === $confirm_password) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update = "UPDATE department_admins SET password = '$hashed' WHERE id = $admin_id";
            if (mysqli_query($conn, $update)) {
                $message = "Password updated successfully!";
            } else {
                $message = "Failed to update password.";
            }
        } else {
            $message = "New passwords do not match.";
        }
    } else {
        $message = "Current password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password - Complaint HUB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f1f1;
            margin: 0;
            padding: 0;
        }
        header, footer {
            background-color: #002147;
            color: white;
            text-align: center;
            padding: 15px 0;
        }
        .box {
            max-width: 500px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #002147;
        }
        .input-group {
            position: relative;
        }
        input[type=password] {
            width: 90%;
            padding: 12px 40px 12px 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .input-group i {
            position: absolute;
            top: 35%;
            right: 12px;
            cursor: pointer;
            color: #666;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #002147;
            color: white;
            margin-top: 10px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-left: 10px;
        }
        button:hover {
            background: #00102a;
        }
        .msg {
            text-align: center;
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-top: -15px;
            margin-bottom: 15px;
        }
   
    .input-group i {
        position: absolute;
        top: 35%;
        right: 12px;
        cursor: pointer;
        color: #666;
        transition: color 0.3s ease;
    }
    .input-group i.active {
        color: #002147; /* Change color when toggled */
    }
        .input-group {
    position: relative;
    box-sizing: border-box;
    max-width: 500px;
    margin: auto;
}

input[type=password], input[type=text] {
    width: 100%;
    padding: 12px 40px 12px 12px;
    border-radius: 6px;
    margin: 10px;
    border: 1px solid #ccc;
    box-sizing: border-box;
    font-size: 16px;
}

.back-button {
    display: block;
    text-align: center;
    margin-top: 20px;
}

.back-button a {
    text-decoration: none;
    color: #002147;
    font-weight: bold;
    background-color: #e0e0e0;
    padding: 10px 20px;
    border-radius: 6px;
    transition: background-color 0.3s ease;
}

.back-button a:hover {
    background-color: #ccc;
}
        .error {
    color: red;
    font-size: 14px;
    text-align: center;
    margin-top: -10px;
    margin-bottom: 15px;
}


</style>

</head>
<body>

<header>
    <h1>Complaint HUB - Admin Panel</h1>
</header>

<div class="box">
    <h2>Change Password</h2>
    <?php if ($message) echo "<p class='msg'>$message</p>"; ?>
    <form method="POST" onsubmit="return validateForm()">
        <div class="input-group">
            <input type="password" id="current_password" name="current_password" placeholder="Current Password" required>
            <i class="fa-solid fa-eye" onclick="togglePassword(this, 'current_password')"></i>
        </div>
        <div class="input-group">
            <input type="password" id="new_password" name="new_password" placeholder="New Password" minlength="6" maxlength="16" required>
            <i class="fa-solid fa-eye" onclick="togglePassword(this, 'new_password')"></i>
        </div>
        <div class="input-group">
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" minlength="6" maxlength="16" required>
            <i class="fa-solid fa-eye" onclick="togglePassword(this, 'confirm_password')"></i>
        </div>
        <p class="error" id="error_msg"></p>
        <button type="submit">Update Password</button>
    </form>
    
</div>

<footer>
    <p>&copy; 2025 Complaint HUB | All rights reserved.</p>
</footer>
<script>
    function validateForm() {
        const newPass = document.getElementById("new_password").value;
        const confirmPass = document.getElementById("confirm_password").value;
        const error = document.getElementById("error_msg");

        const passwordRegex = /^(?=.*[a-z])(?=.{6,}$/;

        if (!passwordRegex.test(newPass)) {
            error.textContent = "Password must be at least 6 characters, including uppercase, lowercase, number, and special character.";
            return false;
        }

        if (newPass !== confirmPass) {
            error.textContent = "New passwords do not match.";
            return false;
        }

        error.textContent = ""; // Clear error if everything is valid
        return true;
    }

    function togglePassword(icon, fieldId) {
        const field = document.getElementById(fieldId);
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            field.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }


    function togglePassword(icon, fieldId) {
        const field = document.getElementById(fieldId);
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
            icon.classList.add("active");  // Add active styling
        } else {
            field.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
            icon.classList.remove("active");  // Remove active styling
        }
    }
</script>

</body>
</html>
