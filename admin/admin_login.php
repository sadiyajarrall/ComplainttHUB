
<?php
session_start();
include("db.php");
if (isset($_SESSION['admin_id'])) {
    header("Location: master_dashboard.php"); // or master_dashboard.php
    exit();
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM master_admin WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            $_SESSION['master_admin_id'] = $admin['id'];
            $_SESSION['master_admin_name'] = $admin['full_name'];
            header("Location: master_dashboard.php");
            exit();
        } else {
            $errors[] = "Incorrect password.";
        }
    } else {
        $errors[] = "Admin not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<header>
    <h1>Complaint HUB - Admin Login</h1>
</header>
<section class="form-container">
    <div class="form-section">
        <h2>Admin Login</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="admin_login.php" method="POST" novalidate>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>

            <label for="password">Password</label>
            <div class="password-wrapper">
              <input type="password" name="password" id="password" placeholder="Enter your password" required maxlength="16">

                <i class="fa-solid fa-eye" id="togglePassword" style="cursor:pointer;"></i>
            </div>

            <button class="btn" type="submit" name="login_admin">Login</button>
        </form>
       
    </div>
</section>

<footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
    <p>Contact: support@complainthub.com | +92 123 4567890</p>
</footer>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #eef1f7;
    color: #333;
    text-align: center;
}

header {
    background: #002147;
    color: white;
    padding: 1.5rem 0;
    font-size: 1.5rem;
    font-weight: bold;
}
    

nav ul {
    list-style: none;
    padding: 0;
    display: flex;
    justify-content: center;
    gap: 20px;
}

nav a {
    color: white;
    text-decoration: none;
}

nav a.active {
    text-decoration: underline;
}

.form-container {
    width: 90%;
    max-width: 400px;
    margin: 50px auto;
    padding: 25px;
    background: white;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
    border-radius: 10px;
}

.error-box {
    background-color: #ffe6e6;
    border-left: 5px solid #e74c3c;
    color: #c0392b;
    padding: 12px 20px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: 600;
    box-shadow: 0 2px 6px rgba(231, 76, 60, 0.15);
    display: flex;
    align-items: center;
    gap: 10px;
}

.error-box::before {
    content: "⚠️";
    font-size: 1.2rem;
    flex-shrink: 0;
}

h2 {
    color: #002147;
}

label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 500;
    text-align: left;
}

input {
    width: 94%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8f9fc;
}

.password-wrapper {
    position: relative;
    width: 100%;
    margin-bottom: 15px;
}

.password-wrapper input {
    width: 100%;
    padding-right: 40px;
    box-sizing: border-box;
}

.password-wrapper i {
    position: absolute;
    top: 40%;
    right: 12px;
    transform: translateY(-50%);
    color: #888;
    font-size: 1.2rem;
    user-select: none;
    cursor: pointer;
}

.password-wrapper i:hover {
    color: #002147;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #ffcc00;
    color: #002147;
    margin-top: 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: bold;
    transition: background 0.3s ease-in-out, color 0.3s;
}

.btn:hover {
    background: #002147;
    color: white;
}

footer {
    margin-top: 30px;
    background: #002147;
    color: white;
    padding: 15px;
    font-size: 0.9rem;
}
</style>

<script>
const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#password');

togglePassword.addEventListener('click', function () {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>
<script>
const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#password');

// Create and insert error message spans
const emailError = document.createElement('p');
const passwordError = document.createElement('p');
emailError.style.color = 'red';
emailError.style.fontSize = '0.9rem';
passwordError.style.color = 'red';
passwordError.style.fontSize = '0.9rem';

emailInput.parentNode.insertBefore(emailError, emailInput.nextSibling);
passwordInput.parentNode.insertBefore(passwordError, passwordInput.nextSibling);

// Real-time email validation
emailInput.addEventListener('input', () => {
    const emailValue = emailInput.value.trim();
    const isValidEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue) && emailValue.includes('.com');

    if (!isValidEmail) {
        emailError.textContent = "Enter a valid email (e.g., user@example.com).";
    } else {
        emailError.textContent = "";
    }
});

// Real-time password length validation
passwordInput.addEventListener('input', () => {
    if (passwordInput.value.length > 16) {
        passwordError.textContent = "Password must not exceed 16 characters.";
        passwordInput.value = passwordInput.value.slice(0, 16); // truncate extra characters
    } else {
        passwordError.textContent = "";
    }
});
</script>
<script>
const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#password');

const emailError = document.createElement('p');
const passwordError = document.createElement('p');
emailError.style.color = 'red';
emailError.style.fontSize = '0.9rem';
passwordError.style.color = 'red';
passwordError.style.fontSize = '0.9rem';

emailInput.parentNode.insertBefore(emailError, emailInput.nextSibling);

const passwordWrapper = document.querySelector('.password-wrapper');
passwordWrapper.parentNode.insertBefore(passwordError, passwordWrapper.nextSibling);

emailInput.addEventListener('input', () => {
    const emailValue = emailInput.value.trim();
    const isValidEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue) && emailValue.includes('.com');

    if (!isValidEmail) {
        emailError.textContent = "Enter a valid email (e.g., user@example.com).";
    } else {
        emailError.textContent = "";
    }
});

passwordInput.addEventListener('input', () => {
    if (passwordInput.value.length > 16) {
        passwordError.textContent = "Password must not exceed 16 characters.";
        passwordInput.value = passwordInput.value.slice(0, 16); // truncate
    } else {
        passwordError.textContent = "";
    }
});
</script>

</body>
</html>
