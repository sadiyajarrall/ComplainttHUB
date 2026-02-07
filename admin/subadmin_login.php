<?php
session_start();
include("db.php");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, strtolower($_POST['email']));
    $password = trim($_POST['password']);

    $query = "SELECT * FROM department_admins WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            // Update status to Active and last_login time
            $admin_id = $admin['id'];
            mysqli_query($conn, "UPDATE department_admins SET status = 'Active', last_login = NOW() WHERE id = $admin_id");

            // Set session variables
            $_SESSION['department_admin_id'] = $admin['id'];
            $_SESSION['department_admin_name'] = $admin['full_name'];
            $_SESSION['department_name'] = strtolower($admin['department']);

            // Redirect to department-specific dashboard
            switch ($_SESSION['department_name']) {
                case 'municipal':
                    header("Location: municipal_dashboard.php");
                    break;
                case 'police':
                    header("Location: police_dashboard.php");
                    break;
                case 'wapda':
                    header("Location: wapda_dashboard.php");
                    break;
                 case 'onefive':
                    header("Location: onefivedashboard.php");
                    break;
                default:
                    $errors[] = "Unknown department.";
                    break;
            }
            exit();
        } else {
            $errors[] = "Incorrect password.";
        }
    } else {
        $errors[] = "No account found with that email.";
    }
}
?>


   

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediator Login - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>

</head>
<body>

    <header>
        <h1>Complaint HUB - Mediator Login</h1>
    </header>

    <section class="form-container">
        <h2>Mediator Login</h2>
        <?php if (!empty($errors)): ?>
    <div class="error-box">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

            
  <form action="subadmin_login.php" method="POST" id="loginForm" novalidate>
    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="Enter your email"  required>
    <small id="emailError" style="color:red; display:none;">Please enter a valid email address.</small>

    <label for="password">Password</label>
    <div class="input-with-icon">
        <input type="password" name="password" id="password" placeholder="Enter your password" required minlength="6" maxlength="16">
        <span class="toggle-password"><i class="fa-solid fa-eye"></i></span>
    </div>
   
    <button type="submit" class="btn">Login</button>
</form>

<script>
    const form = document.getElementById('loginForm');
    const email = document.getElementById('email');
    const emailError = document.getElementById('emailError');
    const password = document.getElementById('password');
    const passwordError = document.getElementById('passwordError');

    email.addEventListener('input', () => {
        const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!pattern.test(email.value)) {
            emailError.style.display = 'block';
        } else {
            emailError.style.display = 'none';
        }
    });

    password.addEventListener('input', () => {
        if (password.value.length < 6) {
            passwordError.style.display = 'block';
        } else {
            passwordError.style.display = 'none';
        }
    });

    form.addEventListener('submit', (e) => {
    if (!email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
            e.preventDefault(); // stop form submission
            alert("Please fix the errors before submitting.");
        }
    });

    // Password toggle logic
    document.querySelector('.toggle-password').addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fa-solid fa-eye"></i>' : '<i class="fa-solid fa-eye-slash"></i>';
    });
    
    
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


</script>

    </section>

    <footer>
        <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
    </footer>


</body>
    
    <style>
    /* Admin Page Styling */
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

/* Container for input + icon */
.input-with-icon {
    position: relative;
    width: 100%; /* make full width */
    margin: 0 auto 15px;
}

.input-with-icon input {
    width: 100%;
    padding: 12px 40px 12px 12px; /* keep right padding for icon */
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8f9fc;
    box-sizing: border-box;
}

.input-with-icon .toggle-password {
    position: absolute;
    right: 12px;
    top: 40%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #666;
    font-size: 1.1rem;
    user-select: none;
    transition: color 0.3s ease;
}

.input-with-icon .toggle-password:hover {
    color: #002147;
}

/* Other inputs */
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8f9fc;
    box-sizing: border-box;
}

label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 500;
    text-align: left;
}

h2 {
    color: #002147;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #ffcc00;
    color: #002147;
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
</html>
