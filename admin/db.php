<?php
//session_start();
$errors = array();
$servername = "localhost";
$username = "root";       // change if you're using another DB user
$password = "";           // change if you set a DB password
$dbname = "ch"; // replace with your actual DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}




// REGISTER USER
if (isset($_POST['reg_user'])) {
  // receive all input values from the form
  $username = mysqli_real_escape_string($conn, $_POST['username']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password_1 = mysqli_real_escape_string($conn, $_POST['password']);
  $password_2 = mysqli_real_escape_string($conn, $_POST['password_2']);
   $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
$phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

  // form validation: ensure that the form is correctly filled ...
  // by adding (array_push()) corresponding error unto $errors array
  if (empty($username)) { array_push($errors, "Username is required"); }
  if (empty($email)) { array_push($errors, "Email is required"); }
  if (empty($password_1)) { array_push($errors, "Password is required"); }
  if ($password_1 != $password_2) {
	array_push($errors, "The two passwords do not match");
  }

  // first check the database to make sure 
  // a user does not already exist with the same username and/or email
 $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email' OR cnic='$cnic' OR phone_number='$phone_number' LIMIT 1";

  $result = mysqli_query($conn, $user_check_query);
  $user = mysqli_fetch_assoc($result);
  
  if ($user) { // if user exists
    if ($user['username'] === $username) {
      array_push($errors, "Username already exists");
    }

    if ($user['email'] === $email) {
      array_push($errors, "email already exists");
    }
      
      if ($user['cnic'] === $cnic) {
      array_push($errors, "cnic already exists");
    }
      
       if ($user['phone_number'] === $phone_number) {
      array_push($errors, "the phone number already exists");
    }
  }

  // Finally, register user if there are no errors in the form
  if (count($errors) == 0) {
 $password = password_hash($password_1, PASSWORD_DEFAULT);

//encrypt the password before saving in the database

  	$query = "INSERT INTO users (username, full_name, email, password, cnic, phone_number) 
          VALUES('$username', '$full_name', '$email', '$password', '$cnic', '$phone_number')";
if (mysqli_query($conn, $query)) {
    echo "User registered successfully!";
} else {
    echo "Signup failed: " . mysqli_error($conn);
}

  	$_SESSION['username'] = $username;
  	$_SESSION['success'] = "You are now logged in";
  	header('location: index.php');
      exit();
  }
}