<?php
session_start();
include 'db.php';

// Optional: session check for an existing admin (customize as needed)
// if (!isset($_SESSION['some_admin_session_id'])) {
//     header("Location: login.php");
//     exit();
// }

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $department = $_POST['department'];
    $status = $_POST['status'];

    // Validate input
    if (empty($full_name)) $errors[] = "Full name is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if (empty($department)) $errors[] = "Department selection is required";
if (empty($status)) $errors[] = "Status selection is required";


    // Check if email already exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM department_admins WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = "Email already exists";
            }
            $stmt->close();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }

    // Insert admin if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO department_admins (full_name, email, password, department, status) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $full_name, $email, $hashed_password, $department, $status);
            if ($stmt->execute()) {
                $success = "✅ Admin created successfully!";
            } else {
                $errors[] = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Admin - Complaint HUB</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6fa;
            margin: 0;
            padding: 0;
        }
             header {
            background-color: #002147;
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 2.5rem;
            
        }

        header .btn {
            background-color: red;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            transition: 0.3s ease-in-out;
        }

        header .btn:hover {
            background-color: #ffcc00;
            color: white;
        }
      .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #004080;
            color: white;
            padding: 10px 20px;
            position: relative;
        }

     
        .hamburger {
            font-size: 24px;
            cursor: pointer;
        }

        .menu {
            display: none;
            position: absolute;
            top: 53px;
            left: 10px;
            background-color: #ffffff;
            color: #000;
            border: 1px solid #ccc;
            width: 200px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .menu a {
            display: block;
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-decoration: none;
            color: #333;
        }

        .menu a:hover {
       background-color: #ffcc00;
            color: #002147;
        }
.menu {
    display: none;
    flex-direction: column;
    background-color: white;
    border: 1px solid #ccc;
    
    padding: 10px;
    position: absolute;
    top: 70px; /* adjust as needed */
    right: 10px; /* adjust as needed */
    z-index: 999;
}

.menu a {
    padding: 8px 12px;
    text-decoration: none;
    color: #333;
}

.menu a:hover {
   background-color: #ffcc00;
            color: #002147;
}

.menu.show {
    display: flex;
}
        .btn {
            background-color: #ff3333;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
        }
        .form-container {
            max-width: 500px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #002147;
            text-align: center;
            margin-bottom: 20px;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1rem;
            margin-bottom: 10px;
        }
        small {
            color: red;
            font-size: 0.85em;
        }
        .form-group {
    margin-bottom: 15px;
}
.form-group small {
    display: block;
    margin-top: 5px;
}

        .valid {
            color: green;
        }
        button {
            background-color: #002147;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 15px;
        }
        button:hover {
            background-color: #ffcc00;
            color: #002147;
        }
        .message, .error {
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }
        .message {
            color: green;
        }
        .error {
            color: red;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background-color: #ffcc00;
            color: #002147;
            border-radius: 50px;
            font-weight: bold;
            padding: 5px;
        }
         footer {
      background-color: #1c2331;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 50px;
    }
    </style>
</head>
<body>

  <!-- Header -->
<header>
    <span class="hamburger" onclick="toggleMenu()">☰</span>
      <!-- Hamburger Dropdown Menu -->
    <div id="menu" class="menu">
        <a href="master_dashboard.php">📋 View Feedbacks</a>
        <a href="view_admins.php">📋 View All Admins</a>
        <a href="create_admin.php">➕ Add New Department Admin</a>
        <a href="police_reportt.php">🚓 View Police Department Report</a>
        <a href="wapda_reportt.php">💡 View WAPDA Department Report</a>
        <a href="municipal_reportt.php">🏙️ View Municipal Department Report</a>
    </div>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['master_admin_name']) ?></h1>
    <a href="admin_login.php" class="btn">Logout</a>
</header>

<div class="form-container">
    <h2>Create New Department Admin</h2>

    <?php if ($success): ?>
        <p class="message"><?= $success ?></p>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p class="error"><?= $error ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" action="" id="adminForm" novalidate>
        
      <div class="form-group"> 
    <label for="full_name">Full Name</label>
<input type="text" id="full_name" maxlength="30" name="full_name" 
       required 
       pattern="^[A-Za-z]+(?:\s+[A-Za-z]+)+$" 
       title="Enter only letters (first and last name, e.g., John Doe)">
<small id="name-msg"></small>
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" id="email" required>
    <small id="email-msg"></small>
</div>
       
        <div class="form-group" style="position: relative;">
  <label for="password">Password</label>
  <input type="password" name="password" id="password" class="form-control" required>

  <i class="fa-solid fa-eye" id="togglePassword" style="position: absolute; right: 10px; top: 50px; cursor: pointer;"></i>
  <small id="password-msg"></small>
</div>

        <small id="password-msg"></small>
<div class="form-group">
        <label>Department</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="Municipal">Municipal</option>
            <option value="Police">Police</option>
            <option value="WAPDA">WAPDA</option>
                  <option value="OneFive">OneFive</option>
        </select>
        </div>

        <label >Status</label>
        <select name="status" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <button type="submit">Create Admin</button>
    </form>

    <a class="back-link" href="master_dashboard.php">← Back to Dashboard</a>
</div>
   
  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
    <p>Contact: support@complainthub.com | +92 123 4567890</p>
  </footer>
<script>
function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.classList.toggle("show"); // Add or remove the 'show' class
}
</script>
    <script>
    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    const nameMsg = document.getElementById('name-msg');
    const emailMsg = document.getElementById('email-msg');
    const passwordMsg = document.getElementById('password-msg');

    // BLOCK typing of numbers/special characters in Full Name
    fullName.addEventListener('keypress', function(e) {
        const char = String.fromCharCode(e.which);
        if (!/^[a-zA-Z\s]$/.test(char)) {
            e.preventDefault();
        }
    });

    // Real-time validation for full name (letters + at least two words)
    fullName.addEventListener('input', () => {
        const val = fullName.value.trim();
        const pattern = /^[A-Za-z\s]+$/;
        const words = val.split(/\s+/);

        if (!pattern.test(val)) {
            nameMsg.textContent = "Name must contain only letters and spaces.";
            nameMsg.classList.remove('valid');
            nameMsg.style.color = 'red';
        } else if (words.length < 2) {
            nameMsg.textContent = "Enter full name (first and last).";
            nameMsg.classList.remove('valid');
            nameMsg.style.color = 'red';
        } else {
            nameMsg.textContent = "Looks good!";
            nameMsg.classList.add('valid');
            nameMsg.style.color = 'green';
        }
    });

    email.addEventListener('input', () => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            emailMsg.textContent = "Enter a valid email";
            emailMsg.classList.remove("valid");
            emailMsg.style.color = 'red';
        } else {
            emailMsg.textContent = "Valid email";
            emailMsg.classList.add("valid");
            emailMsg.style.color = 'green';
        }
    });

    password.addEventListener('input', () => {
        if (password.value.length < 6) {
            passwordMsg.textContent = "Password must be at least 6 characters";
            passwordMsg.classList.remove("valid");
            passwordMsg.style.color = 'red';
        } else {
            passwordMsg.textContent = "Strong password";
            passwordMsg.classList.add("valid");
            passwordMsg.style.color = 'green';
        }
    });
</script>

<script>
    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    const nameMsg = document.getElementById('name-msg');
    const emailMsg = document.getElementById('email-msg');
    const passwordMsg = document.getElementById('password-msg');

    // Full Name Validation (only letters, at least 2 words)
   fullName.addEventListener('input', () => {
  const msg = document.getElementById('name-msg');
  const val = fullName.value.trim();
  const pattern = /^[A-Za-z\s]+$/;
  const words = val.split(/\s+/);

  if (!pattern.test(val)) {
    msg.textContent = "Name must contain only letters and spaces.";
    msg.classList.remove('valid');
    msg.style.color = 'red';
  } else if (words.length < 2) {
    msg.textContent = "Enter full name (first and last).";
    msg.classList.remove('valid');
    msg.style.color = 'red';
  } else {
    msg.textContent = "Looks good!";
    msg.classList.add('valid');
    msg.style.color = 'green';
  }
});

    // Email Validation
    email.addEventListener('input', () => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            emailMsg.textContent = "Enter a valid email";
            emailMsg.style.color = 'red';
        } else {
            emailMsg.textContent = "Valid email";
            emailMsg.style.color = 'green';
        }
    });

    // Password Length Validation
    password.addEventListener('input', () => {
        if (password.value.length < 6 || password.value.length > 16) {
            passwordMsg.textContent = "Password must be 6-16 characters long";
            passwordMsg.style.color = 'red';
        } else {
            passwordMsg.textContent = "Strong password";
            passwordMsg.style.color = 'green';
        }
    });

    // Toggle Password Visibility
    togglePassword.addEventListener('click', () => {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
    });
</script>
<script>
    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");

    togglePassword.addEventListener("click", () => {
        const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
        passwordField.setAttribute("type", type);

        // Toggle icon
        togglePassword.classList.toggle("fa-eye");
        togglePassword.classList.toggle("fa-eye-slash");
    });
</script>

<script>
    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    const nameMsg = document.getElementById('name-msg');
    const emailMsg = document.getElementById('email-msg');
    const passwordMsg = document.getElementById('password-msg');

    document.addEventListener('DOMContentLoaded', () => {
  const fullName = document.getElementById('full_name');
    fullName.addEventListener('keypress', function(e) {
  const char = String.fromCharCode(e.which);
  if (!/^[A-Za-z\s]$/.test(char)) {
    e.preventDefault();
  }
});

  fullName.addEventListener('input', () => {
    const msg = document.getElementById('name-msg');
    const val = fullName.value.trim();
    const pattern = /^[A-Za-z\s]+$/;
    const words = val.split(/\s+/);

    if (!pattern.test(val)) {
      msg.textContent = "Name must contain only letters and spaces.";
      msg.classList.remove('valid');
      msg.style.color = 'red';
    } else if (words.length < 2) {
      msg.textContent = "Enter full name (first and last).";
      msg.classList.remove('valid');
      msg.style.color = 'red';
    } else {
      msg.textContent = "Looks good!";
      msg.classList.add('valid');
      msg.style.color = 'green';
    }
  });
});


document.getElementById('adminForm').addEventListener('submit', function (e) {
    const dept = document.querySelector('[name="department"]');
    const status = document.querySelector('[name="status"]');
    let valid = true;

    if (!dept.value) {
        alert("Please select a department.");
        dept.focus();
        valid = false;
    } else if (!status.value) {
        alert("Please select a status.");
        status.focus();
        valid = false;
    }

    if (!valid) e.preventDefault();
});
    email.addEventListener('input', () => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            emailMsg.textContent = "Enter a valid email";
            emailMsg.classList.remove("valid");
        } else {
            emailMsg.textContent = "Valid email";
            emailMsg.classList.add("valid");
        }
    });

    password.addEventListener('input', () => {
        if (password.value.length < 6) {
            passwordMsg.textContent = "Password must be at least 6 characters";
            passwordMsg.classList.remove("valid");
        } else {
            passwordMsg.textContent = "Strong password";
            passwordMsg.classList.add("valid");
        }
    });
</script>
<script>
function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.classList.toggle("show"); // Add or remove the 'show' class
}
</script>
</body>
</html>
