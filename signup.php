<?php
session_start();
require_once 'db.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reg_user'])) {
    // Sanitize input
    $username     = trim($_POST['username']);
    $email        = trim($_POST['email']);
    $full_name    = trim($_POST['full_name']);
    $cnic         = trim($_POST['cnic']);
    $phone_number = trim($_POST['phone_number']);
    $password_1   = $_POST['password'];
    $password_2   = $_POST['password_2'];

    // Validation
    if (empty($username)) $errors[] = "Username is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($full_name)) $errors[] = "Full name is required";
//    if (!preg_match("/^\d{5}-\d{7}-\d{1}$/", $cnic)) $errors[] = "Invalid CNIC format";
    if (!preg_match("/^03\d{9}$/", $phone_number)) $errors[] = "Invalid phone number format";
    if (empty($password_1)) $errors[] = "Password is required";
    if ($password_1 !== $password_2) $errors[] = "Passwords do not match";

    // Check uniqueness
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username or email already exists";
        }
        $stmt->close();
    }

    // Register user
    if (empty($errors)) {
        $hashed = password_hash($password_1, PASSWORD_DEFAULT);
        $verification_code = rand(100000, 999999);
        $is_verified = 0;

        $stmt = $conn->prepare("INSERT INTO users (username, email, full_name, password, cnic, phone_number, is_verified, verification_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssssii', $username, $email, $full_name, $hashed, $cnic, $phone_number, $is_verified, $verification_code);

        if ($stmt->execute()) {
            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'complainthubb@gmail.com';
                $mail->Password   = 'beeo unxu mqwz eyjv';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('complainthubb@gmail.com', 'Complaint HUB');
                $mail->addAddress($email, $full_name);
                $mail->isHTML(true);
                $mail->Subject = 'Verify your Complaint HUB account';
                $mail->Body = "
                    <p>Hello <strong>$full_name</strong>,</p>
                    <p>Your verification code is: <strong>$verification_code</strong></p>
                    <p>Please enter this code on the verification page to activate your account.</p>
                    <p>Thanks,<br>Complaint HUB</p>
                ";
                $mail->send();

               $_SESSION['pending_email'] = $email;
$_SESSION['pending_username'] = $username;

                header("Location: verify_code.php");
                exit();
            } catch (Exception $e) {
                $errors[] = "Account created but email failed to send: " . $mail->ErrorInfo;
            }
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Complaint HUB</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
      margin: 0;
    }
    header, footer {
      background-color: #002147;
      color: #fff;
      text-align: center;
      padding: 1em 0;
    }
    nav ul {
      display: flex;
      justify-content: center;
      gap: 1em;
      list-style: none;
      padding: 0;
    }
    nav a {
      color: #fff;
      font-weight: bold;
      text-decoration: none;
    }
    .form-container {
      max-width: 500px;
      margin: 3em auto;
      background: #fff;
      padding: 2em;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #002147;
      margin-bottom: 1.5em;
    }
    label {
      font-weight: 600;
      color: #002147;
      margin-top: 15px;
      display: block;
    }
    input, button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      font-size: 1em;
      border-radius: 6px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }
    input:focus {
      border-color: #002147;
      outline: none;
    }
    button {
      background: #002147;
      color: #fff;
      border: none;
    }
    button:hover {
      background: #ffcc00;
      color: #002147;
    }
    .alert {
      margin-bottom: 1em;
      padding: 12px;
      border-radius: 6px;
    }
    .success {
      background: #d4edda;
      color: #155724;
    }
    .error {
      background: #f8d7da;
      color: #721c24;
    }
    small {
      font-size: 0.85em;
      color: red;
    }
   
      
      #username-msg.valid {
  color: green;
}
      #email-msg.valid {
  color: green;
}
      #cnic-msg.valid {
   color: green;
}

       #phone-msg.valid {
   color: green;
}
      
       #password-msg, #confirm-msg {
    color: red;  /* default: error messages in red */
  }
  #password-msg.valid, #confirm-msg.valid {
    color: green;  /* default: error messages in red */
  }
      
  .valid {
    color: green;  
  }

  </style>
</head>
<body>

<header>
  <h1>Complaint HUB</h1>
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="login.php">Login</a></li>
      <li><a href="signup.php" class="active">Sign Up</a></li>
    </ul>
  </nav>
</header>

<section class="form-container">
  <h2>Create Your Account</h2>

  <?php if ($success): ?>
    <div class="alert success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="alert error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" id="signupForm">
    <label for="username">Username</label>
    <input type="text" id="username" name="username"maxlength="15" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      <div id="username-feedback" class="feedback"></div>
    <small id="username-msg"></small>
      <span id="username-status" style="color: red; font-weight: bold;"></span>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <small id="email-msg"></small>

      <label for="full_name">Full Name</label>
<input type="text" id="full_name" minlength="6" maxlength="30" name="full_name" 
       required 
       pattern="^[A-Za-z]+(?:\s+[A-Za-z]+)+$" 
       title="Enter only letters (first and last name, e.g., John Doe)">
<small id="name-msg"></small>

<label for="cnic">CNIC (e.g. 12345-1234567-1)</label>
<input name="cnic" type="tel" id="cnic" minlength="15" maxlength="15" autocomplete="off" />
<small id="cnic-msg"></small>

      
<label for="phone_number">Phone (e.g. 03XXXXXXXXX)</label> 
<input type="tel" id="phone_number" name="phone_number" maxlength="11" minlength="15"  autocomplete="off" required>
<small id="phone-msg"></small>


    <label for="password">Password</label>
    <div style="position: relative;">
      <input type="password" minlength="6" maxlength="16"  id="password" name="password" required>
      <i class="fa fa-eye" onclick="togglePassword('password', this)" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
    </div>
    <div id="password-msg"></div>

    <label for="password_2">Confirm Password</label>
    <div style="position: relative;">
      <input type="password" id="password_2" name="password_2" minlength="6" maxlength="16" required>
      <i class="fa fa-eye" onclick="togglePassword('password_2', this)" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
    </div>
    <div id="confirm-msg"></div>

    <button type="submit" name="reg_user">Register</button>
  </form>

  <p>Already have an account? <a href="login.php">Login</a></p>
</section>

<footer>
  <p>&copy; <?= date("Y") ?> Complaint HUB</p>
</footer>


<script>document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('signupForm');
  const fullName = document.getElementById('full_name');
  const username = document.getElementById('username');
  const email = document.getElementById('email');
  const cnic = document.getElementById('cnic');
  const phone = document.getElementById('phone_number');
  const password = document.getElementById('password');
  const confirm = document.getElementById('password_2');

  const nameMsg = document.getElementById('name-msg');
  const emailMsg = document.getElementById('email-msg');
  const passwordMsg = document.getElementById('password-msg');
  const confirmMsg = document.getElementById('confirm-msg');
  const cnicMsg = document.getElementById('cnic-msg');
  const usernameStatus = document.getElementById('username-status');
  const feedback = document.getElementById('username-feedback'); // ✅ Add this line

        let isUsernameValid = false;

  username.addEventListener('input', function () {
  const uname = this.value.trim();
  const validPattern = /^[A-Za-z][A-Za-z0-9_.]*$/;

  if (uname.length === 0 || uname.length > 20) {
    feedback.textContent = "Username must be between 1 and 20 characters.";
    feedback.style.color = "red";
    isUsernameValid = false;
    return;
  }

  if (!validPattern.test(uname)) {
    feedback.textContent = "Username must start with a letter and can contain letters, numbers, _ or .";
    feedback.style.color = "red";
    isUsernameValid = false;
    return;
  }

  // AJAX check for username uniqueness
  fetch('check_username.php?username=' + encodeURIComponent(uname))
    .then(res => res.json())
    .then(data => {
      if (data.exists) {
        feedback.textContent = "Username already taken.";
        feedback.style.color = "red";
        isUsernameValid = false;
      } else {
        feedback.textContent = "Username is available.";
        feedback.style.color = "green";
        isUsernameValid = true;
      }
    })
    .catch(() => {
      feedback.textContent = "Error checking username.";
      feedback.style.color = "red";
      isUsernameValid = false;
    });
});



    
  // Full Name Validation
  fullName.addEventListener('keypress', function(e) {
    const char = String.fromCharCode(e.which);
    if (!/^[A-Za-z\s]$/.test(char)) e.preventDefault();
  });

  fullName.addEventListener('input', () => {
    const val = fullName.value.trim();
    const words = val.split(/\s+/);
    const pattern = /^[A-Za-z\s]+$/;
     const cnicPattern = /^\d{13}$/;        
const phonePattern = /^\d{11}$/; 

    if (!pattern.test(val)) {
      nameMsg.textContent = "Name must contain only letters and spaces.";
      nameMsg.style.color = 'red';
    } else if (words.length < 2) {
      nameMsg.textContent = "Enter full name (first and last).";
      nameMsg.style.color = 'red';
    } else {
      nameMsg.textContent = "Looks good!";
      nameMsg.style.color = 'green';
    }
  });
    
   

    const phoneInput = document.getElementById("phone_number");
const phoneMsg = document.getElementById("phone-msg");

// Block non-digits
phoneInput.addEventListener("keypress", function (e) {
    if (!/\d/.test(e.key)) {s
        e.preventDefault();
    }
});

// Format and validate input
phoneInput.addEventListener("input", function () {
    // Remove all non-digit characters
    let digits = phoneInput.value.replace(/\D/g, '');

    // Limit to 11 digits
    if (digits.length > 11) {
        digits = digits.slice(0, 11);
    }

    phoneInput.value = digits;

    // Real-time validation
    const repeatedDigits = /^(\d)\1{10}$/; // e.g. 00000000000, 11111111111
    if (digits.length === 11) {
      
        if (!digits.startsWith('03')) {
            phoneMsg.textContent = "Phone must start with 03.";
            phoneMsg.style.color = "red";
        }
         else if (repeatedDigits.test(digits)) {
            phoneMsg.textContent = "Invalid pattern (all digits same).";
            phoneMsg.style.color = "red";
        }
       else {
            phoneMsg.textContent = "Phone number is valid.";
            phoneMsg.style.color = "green";
        }
    } else {
        phoneMsg.textContent = "Enter 11-digit number starting with 03.";
        phoneMsg.style.color = "red";
    }
});

  // Email Validation with AJAX
  email.addEventListener('input', () => {
    const val = email.value.trim();
    emailMsg.textContent = "";
    emailMsg.style.color = "red";

    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

     if (!pattern.test(val)) {
      emailMsg.textContent = "Invalid email format";
    } else {
      fetch('check_email.php?email=' + encodeURIComponent(val))
        .then(res => res.text())
        .then(data => {
          emailMsg.textContent = data;
          emailMsg.style.color = data.toLowerCase().includes('already') ? 'red' : 'green';
        })
        .catch(() => {
          emailMsg.textContent = "Error checking email";
        });
    }
  });




  // Password Strength
  password.addEventListener('input', () => {
    const strong = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&+=!]).{6,}$/;
    if (!strong.test(password.value)) {
      passwordMsg.textContent = "Password is not strong.";
      passwordMsg.style.color = 'red';
    } else {
      passwordMsg.textContent = "Strong password.";
      passwordMsg.style.color = 'green';
    }
  });

  // Confirm Password Match
  confirm.addEventListener('input', () => {
    if (confirm.value !== password.value) {
      confirmMsg.textContent = "Passwords do not match.";
      confirmMsg.style.color = 'red';
    } else {
      confirmMsg.textContent = "Passwords match.";
      confirmMsg.style.color = 'green';
    }
  });

  // Final form submit validation
  form.addEventListener('submit', (e) => {
    const fullnameVal = fullName.value.trim();
    const usernameVal = username.value.trim();
    const passwordVal = password.value;
    const confirmVal = confirm.value;

    if (fullnameVal.length === 0 || fullnameVal.length > 50) {
      alert("Full Name must be between 1 and 50 characters.");
      e.preventDefault();
      return;
    }

    if (usernameVal.length === 0 || usernameVal.length > 20) {
      alert("Username must be between 1 and 20 characters.");
      e.preventDefault();
      return;
    }

    if (passwordVal.length < 6) {
      alert("Password must be at least 6 characters long.");
      e.preventDefault();
      return;
    }

    if (passwordVal !== confirmVal) {
      alert("Passwords do not match.");
      e.preventDefault();
      return;
    }

    // Optional: Add checkValidity() for additional HTML5 validation
    if (!form.checkValidity()) {
      e.preventDefault();
      alert('Please fill out the form correctly.');
    }
  });
});

// Toggle password visibility
function togglePassword(id, icon) {
  const input = document.getElementById(id);
  input.type = input.type === 'password' ? 'text' : 'password';
  icon.classList.toggle('fa-eye-slash');
}
    
      // CNIC Validation
const cnicInput = document.getElementById("cnic");
const cnicMsg = document.getElementById("cnic-msg");

cnicInput.addEventListener("input", function () {
    // Remove non-digits
    let digits = cnicInput.value.replace(/\D/g, "");

    // Limit to 13 digits
    if (digits.length > 13) {
        digits = digits.slice(0, 13);
    }

    // Add dashes
    let formatted = '';
    if (digits.length > 0) {
        formatted += digits.substring(0, 5);
    }
    if (digits.length >= 6) {
        formatted += '-' + digits.substring(5, 12);
    }
    if (digits.length === 13) {
        formatted += '-' + digits.substring(12, 13);
    }
    else if (!cnicPattern.test(value)) {
        cnicError.textContent = 'Invalid CNIC format.';
      } 

    // Update input value
    cnicInput.value = formatted;

    // Show live message
    if (formatted.length === 15) {
        cnicMsg.textContent = "CNIC format is valid.";
        cnicMsg.style.color = "green";
    } else {
        cnicMsg.textContent = "Enter CNIC in format 12345-1234567-1";
        cnicMsg.style.color = "red";
    }
});

// Optional: Prevent typing non-digits directly
cnicInput.addEventListener("keypress", function (e) {
    if (!/\d/.test(e.key)) {
        e.preventDefault();
    }
});
    
    
   form.addEventListener('submit', (e) => {
  const fullnameVal = fullName.value.trim();
  const usernameVal = username.value.trim();
  const passwordVal = password.value;
  const confirmVal = confirm.value;

  // Block if username invalid
  if (!isUsernameValid) {
    alert("Please fix your username (invalid or already taken).");
    e.preventDefault();
    return;
  }

  if (fullnameVal.length === 0 || fullnameVal.length > 50) {
    alert("Full Name must be between 1 and 50 characters.");
    e.preventDefault();
    return;
  }

  if (usernameVal.length === 0 || usernameVal.length > 20) {
    alert("Username must be between 1 and 20 characters.");
    e.preventDefault();
    return;
  }

  if (passwordVal.length < 6) {
    alert("Password must be at least 6 characters long.");
    e.preventDefault();
    return;
  }

  if (passwordVal !== confirmVal) {
    alert("Passwords do not match.");
    e.preventDefault();
    return;
  }

  if (!form.checkValidity()) {
    alert("Please fill out the form correctly.");
    e.preventDefault();
  }
});



</script>

</body>
</html>
 