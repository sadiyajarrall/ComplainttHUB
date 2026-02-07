<?php
session_start();
include('db.php');  // Make sure this file sets up $conn with mysqli connection

$errors = array();

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['login_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];  // no need to escape password for verification

    // Query user by username
    $query = "SELECT * FROM users WHERE username='$username'";
    $results = mysqli_query($conn, $query);

    if (!$results) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($results) == 1) {
        $user = mysqli_fetch_assoc($results);
        
        // Verify password
        if (password_verify($password, $user['password'])) {
    // Check if email is verified
    if ($user['is_verified'] == 0) {
        $errors[] = "Email not verified. Please check your inbox for a verification link.";
        $_SESSION['verify_email'] = $user['email']; // Optional: for later resend
    } else {
        $_SESSION['user_id'] = $user['id'];  
        $_SESSION['username'] = $user['username'];
        header('location: index.php');
        exit();
    }
} else {
    $errors[] = "Wrong password";
}

    } else {
        $errors[] = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
      <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Complaint HUB</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php" class="active">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            </ul>
        </nav>
    </header>
<!-- Login Form -->
<section class="form-container">
    <div class="form-section">
        <h2>User Login</h2>

        <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form action="login.php" method="POST" novalidate>
            <label for="username">Username</label>
            <input type="text" maxlength="15" name="username" id="username" placeholder="Enter your username" required>

          <label for="password">Password</label>
<div class="password-wrapper">
    <input type="password" placeholder="Enter your password" name="password" id="password"maxlength="16" minlength="6" required>
    <i class="fa-solid fa-eye" id="togglePassword" style="cursor:pointer;"></i>
</div>


            <button class="btn" type="submit" name="login_user">Login</button>
            <?php if (isset($_SESSION['verify_email'])): ?>
    <p style="margin-top:10px;">
        <a href="verify_email.php".php?email=<?php echo urlencode($_SESSION['verify_email']); ?>">Resend verification email</a>
    </p>
<?php endif; ?>

        </form>
        <p>
            Not yet a member? <a href="signup.php">Sign up</a>
        </p>
    </div>
</section>


    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
        <p>Contact: support@complainthub.com | +92 123 4567890</p>
    </footer>
    <style>
    /* Admin Page Styling */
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
    text-align: center;
    font-size: 1.5rem;
    font-weight: bold;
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
}.password-wrapper {
    position: relative;
    width: 100%;  /* fill container width */
    margin-bottom: 15px;
}

.password-wrapper input {
    width: 100%; /* same as your other inputs */
    padding-right: 40px; /* space for eye */
    box-sizing: border-box; /* include padding in width */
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
        // Toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle the icon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
