
<?php 
  session_start(); 
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
    <script defer src="js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>


<!-- Social Media Bar -->
<div class="social-bar">
  <div class="phone-number">📞 +92-316-9190897</div>
  <div class="social-icons">
    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="mailto:complainthubb@gmail.com"><i class="fas fa-envelope"></i></a>
  </div>
</div>
<script>
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('nav ul.nav-links');

  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
  });
</script>

<style>
  .social-bar {
    background-color: #333;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 15px;
  }

  .phone-number {
    font-size: 16px;
  }

  .social-icons a {
    color: white;
    margin-left: 10px;
    font-size: 20px;
    transition: transform 0.2s ease;
    text-decoration: none;
  }

  .social-icons a:hover {
    transform: scale(1.2);
  }
</style>



    <!-- Header & Navigation -->
    <header>
        <div class="top-bar">
  <span id="username" style="font-size: 50px; font-weight: bold;">
    Welcome to Complaint HUB<?php 
      if (isset($_SESSION['username'])) {
        echo ', ' . htmlspecialchars($_SESSION['username']);
      }
    ?>
  </span>
</div>

        <nav>
            <ul>
                <li><a href="#features">About Us</a></li>

                <!-- Dropdown for Submit Complaint -->
              
<?php if (isset($_SESSION['username'])): ?>
    <!-- Dropdown for Submit Complaint (when user is logged in) -->
    <li class="dropdown">
        <a href="#" class="dropbtn">Submit Complaint</a>
        <ul class="dropdown-content">
            <li><a href="submit_crime_complaint.php">Crime</a></li>
            <li class="sub-dropdown">
                <a href="#">Municipal</a>
                <!-- Uncomment below if you want a second-level menu -->
                
                <ul class="sub-dropdown-content">
                    <li><a href="submit_municipal_complaint.php?issue=Garbage%20Collection">Garbage Collection</a></li>
                    <li><a href="submit_municipal_complaint.php?issue=Sewerage%20Overflow">Sewerage Overflow</a></li>
                    <li><a href="submit_municipal_complaint.php?issue=Road%20Damage">Road Damage</a></li>
                </ul>
                
            </li>
            <li><a href="submit_wapda_complaint.php">WAPDA</a></li>
        </ul>
    </li>
<?php else: ?>
    <!-- If user is NOT logged in -->
    <li><a href="signup.php" onclick="alert('You must sign up first!');">Submit Complaint</a></li>
<?php endif; ?>

                    
               

                <li><a href="track_status.php">Track Status</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- User is logged in -->
        <li class="logout"><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <!-- User is not logged in -->
        <li><a href="login.php">Login</a></li>
    <?php endif; ?>



            </ul>
        </nav>
    </header>


<section id="hero" class="hero">

    <div class="hero-content">
      <h2>Report Issues in Mirpur Seamlessly</h2>
      <p>Join us to make Mirpur a smarter city by reporting issues efficiently.<br></p>
    </div>
       


    
    
</section>





    
    
    <!-- Info Section with Images -->
    <section id="acknowledgement-section">
        <h2>Departments We Work With</h2>
        <div class="features-container">
            <div class="feature">
                <img src="css/images/police.png" alt="Police Department" style="width:100px; height:100px;">
                <h3>Police Department</h3>
                <p>Handle crime-related complaints effectively and securely.</p>
            </div>
            <div class="feature">
                <img src="css/images/municipal.png" alt="Municipal Services" style="width:100px; height:100px;">
                <h3>Municipal Corporation</h3>
                <p>Responsible for garbage, sewerage, roads and more.</p>
            </div>
            <div class="feature">
                <img src="css/images/wapda.png" alt="WAPDA" style="width:100px; height:100px;">
                <h3>WAPDA</h3>
                <p>Manage electricity-related complaints promptly.</p>
            </div>
        </div>
    </section>

<!-- DEPARTMENT ISSUES SECTION -->
<section class="department-issues">
  <h2>Common Issues</h2>
  <div class="issues-grid">

<!-- WAPDA -->
<div class="issue-card">
  <img src="css/images/brokenstreetlight.jpeg" alt="Broken Street Light"
       data-description="Broken street lights contribute significantly to increased crime rates and accidents in neighborhoods. Poorly lit areas can become hiding spots for criminals and create unsafe environments for pedestrians and drivers. It's crucial to report and repair such infrastructure promptly to ensure safety and maintain a well-lit urban landscape." />
  <p>Broken Street Lights</p>
</div>

<div class="issue-card">
  <img src="css/images/waterleakage.png" alt="Water Leakage"
       data-description="Water leakage, whether from pipelines or public taps, leads to the wastage of a precious resource and can cause structural damage to buildings and roads. It also creates slippery surfaces, increasing the chances of accidents, and contributes to waterlogging and health issues due to stagnant water." />
  <p>Water Leakage</p>
</div>

<div class="issue-card">
  <img src="css/images/faultyelectricpole.jpeg" alt="Faulty Electric Pole"
       data-description="Faulty electric poles pose a severe hazard to the public. They can fall during storms or short-circuit, leading to electrocution, fires, or power outages. Immediate attention and repairs are necessary to ensure the safety of nearby residents and maintain the reliability of electricity infrastructure." />
  <p>Faulty Electric Pole</p>
</div>

<!-- Municipal -->
<div class="issue-card">
  <img src="css/images/garbagecollection.jpeg" alt="Garbage Collection"
       data-description="Irregular garbage collection leads to unhygienic conditions, foul smells, and the breeding of disease-carrying pests such as rats and mosquitoes. Proper waste management is essential to maintaining clean and livable communities. Prompt reporting of uncollected garbage ensures better sanitation services." />
  <p>Garbage Collection</p>
</div>

<div class="issue-card">
  <img src="css/images/damagedroad.jpeg" alt="Damaged Road"
       data-description="Damaged roads, including potholes and eroded surfaces, can cause vehicle damage, traffic jams, and serious accidents. They hinder emergency services and daily commutes. Reporting road damage helps authorities plan timely repairs and improve transportation infrastructure." />
  <p>Damaged Roads</p>
</div>

<div class="issue-card">
  <img src="css/images/sewageoverflow.jpeg" alt="Sewerage Overflow"
       data-description="Overflowing sewage creates health hazards, spreads foul odors, and contaminates water sources. It increases the risk of diseases such as cholera and hepatitis. Ensuring timely drainage maintenance and reporting overflows is key to a healthy urban environment." />
  <p>Sewerage Overflow</p>
</div>

<!-- Police -->
<div class="issue-card">
  <img src="css/images/theftreport.jpeg" alt="Theft Report"
       data-description="Theft, whether petty or organized, leads to financial loss and emotional distress for victims. Reporting thefts helps law enforcement track criminal activity, recover stolen goods, and deter future incidents through increased vigilance and patrolling." />
  <p>Theft & Crime</p>
</div>

<div class="issue-card">
  <img src="css/images/harassment.jpeg" alt="Harassment"
       data-description="Harassment includes any unwanted physical, verbal, or psychological behavior that makes someone feel unsafe, intimidated, or violated. It can occur in public, at work, or online. Reporting harassment is vital to ensure the safety and dignity of all individuals." />
  <p>Harassment</p>
</div>

<div class="issue-card">
  <img src="css/images/vandalism.jpeg" alt="Vandalism"
       data-description="Vandalism involves the intentional destruction or defacement of public or private property. It reduces the aesthetic value of spaces, causes financial losses, and promotes a sense of lawlessness. Reporting vandalism ensures accountability and preservation of community assets." />
  <p>Vandalism</p>
</div>

<div class="issue-card">
  <img src="css/images/murder.jpeg" alt="Murder"
       data-description="Murder is the unlawful and deliberate killing of a person, and it’s one of the most serious crimes. It devastates families and communities, and requires immediate police action. Reporting suspicious activities or known incidents helps ensure justice and public safety." />
  <p>Murder</p>
</div>



  </div>
</section>

<!-- Image Preview Modal -->
<div id="imageModal" class="modal" style="display:none;">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" alt="">
  <div id="caption"></div>
  <p id="description" style="color: #ddd; max-width: 90%; margin: 10px auto 30px; font-size: 1rem;"></p>
</div>

<style>
  /* Modal styles */
  .modal {
    position: fixed;
    z-index: 9999;
    padding-top: 60px;
    left: 0; top: 0;
    width: 100%; height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.8);
    text-align: center;
  }
  .modal-content {
    max-width: 90%;
    max-height: 80vh;
    border-radius: 8px;
  }
  .close {
    position: absolute;
    top: 30px;
    right: 40px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
  }
  #caption {
    margin-top: 15px;
    color: #ccc;
    font-size: 18px;
    font-weight: bold;
  }
  #description {
    color: #ddd;
    font-size: 1rem;
    max-width: 90%;
    margin: 10px auto 30px;
  }
  /* Optional: cursor pointer on images */
  .issue-card img {
    cursor: pointer;
    max-width: 100%;
    border-radius: 6px;
  }


</style>

<script>
  const modal = document.getElementById("imageModal");
  const modalImg = document.getElementById("modalImg");
  const captionText = document.getElementById("caption");
  const descriptionText = document.getElementById("description");
  const closeBtn = document.querySelector(".close");

  document.querySelectorAll('.issue-card img').forEach(img => {
    img.addEventListener('click', () => {
      modal.style.display = "block";
      modalImg.src = img.src;
      modalImg.alt = img.alt;
      captionText.textContent = img.alt;
      descriptionText.textContent = img.dataset.description || "";
    });
  });

  closeBtn.onclick = function() {
    modal.style.display = "none";
  }

  modal.onclick = function(event) {
    if (event.target === modal) {
      modal.style.display = "none";
    }
  }
</script>

    <!-- How It Works -->
    <section id="how-it-works">
        <h2>How It Works</h2>
        <div class="steps">
            <div class="step">
                <h3>1. Sign Up</h3>
                <p>Create an account to access the complaint system.</p>
            </div>
            <div class="step">
                <h3>2. Submit Complaint</h3>
                <p>Describe the issue, select category, and upload images.</p>
            </div>
            <div class="step">
                <h3>3. Track Status</h3>
                <p>Get updates on complaint progress and resolution.</p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features">
        <h2>Why Choose Complaint HUB?</h2>
        <div class="features-container">
            <div class="feature">
                <h3>🔍 Real-Time Tracking</h3>
                <p>Check live status of your complaints anytime.</p>
            </div>
            <div class="feature">
                <h3>📍 GIS-Based System</h3>
                <p>Mark complaint locations on an interactive map.</p>
            </div>
            <div class="feature">
                <h3>⚡ Fast Response</h3>
                <p>Authorities act quickly for issue resolution.</p>
            </div>
        </div>
    </section>

    
<section>
    <div id="feedback">
  <h3 style="font-size:25px">User Feedbacks</h3>
  <div class="feedback-cards">
    <?php
      $query = "SELECT f.message, u.username FROM feedback f 
                JOIN users u ON f.user_id = u.id 
                ORDER BY f.submitted_at DESC LIMIT 3";
      $result = mysqli_query($conn, $query);

      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo '<div class="feedback-card">';
              echo '<p class="message">“' . htmlspecialchars($row['message']) . '”</p>';
              echo '<p class="user">– ' . htmlspecialchars($row['username']) . '</p>';
              echo '</div>';
          }
      } else {
          echo '<div class="feedback-card"><p>No feedback available.</p></div>';
      }
    ?>
  </div>
  <div class="feedback-readmore">
    <a class="fbbtn" href="all_feedbacks.php">Read More</a>
  </div>
</div>
    </section>

    <script>
  let timeout;

  // Set inactivity time in milliseconds (5 minutes = 300000 ms)
  const inactivityTime = 5 * 60 * 1000;

  function resetTimer() {
    clearTimeout(timeout);
    timeout = setTimeout(logoutUser, inactivityTime);
  }

  function logoutUser() {
    // Redirect to logout page
    window.location.href = 'logout.php?timeout=1';
  }

  // Reset timer on user activity
  window.onload = resetTimer;
  document.onmousemove = resetTimer;
  document.onkeypress = resetTimer;
  document.onclick = resetTimer;
  document.onscroll = resetTimer;
        
            


</script>

    
    <script>
  const feedbackSlides = document.querySelectorAll('.feedback-slide');
  let currentSlide = 0;

  if (feedbackSlides.length > 0) {
    feedbackSlides[currentSlide].classList.add('active');

    setInterval(() => {
      feedbackSlides[currentSlide].classList.remove('active');
      currentSlide = (currentSlide + 1) % feedbackSlides.length;
      feedbackSlides[currentSlide].classList.add('active');
    }, 5000); // Switch every 5 seconds
  }
</script>




</body>
  

    
     <!-- Footer -->
    <footer>
        <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
        <p>Contact: complainthubb@gmail.com | +92 316 9190897</p>
    </footer>
    <style>
    /* Global Styles */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f7fc;
    color: #333;
}

.top-bar {
  display: flex;
  justify-content: center;
  align-items: center;
/*  background-color: #003366;*/
  padding: 25px;
  color: white;
    font-weight: bold;
   
}

/* Department Section */
#departments {
    background-color: #fff;
    padding: 60px 10%;
    text-align: center;
}

.department-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
    margin-top: 40px;
}

.department-card {
    background-color: #f4f7fc;
    border-radius: 12px;
    padding: 20px;
    width: 280px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.department-card:hover {
    transform: scale(1.05);
}

.department-card img {
    width: 200px;
    height: 100px;
    margin-bottom: 15px;
}

.department-issues {
  text-align: center;
  padding: 40px 20px;
  background-color: #f9f9f9;
}

.department-issues h2 {
  font-size: 28px;
  margin-bottom: 30px;
  color: #333;
}

.issues-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
  max-width: 1000px;
  margin: 0 auto;
}

.issue-card {
  background: white;
  border: 1px solid #ddd;
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  transition: transform 0.2s ease;
/*max-width: 500px;*/
}

/* Step & Feature Block - Hover */
.issue-card:hover {
    transform: scale(1.05);
    background-color: #ffcc00;
    color: #002147; /* Dark blue text */
}

/* Hover Effect on Titles */
.issue-card:hover {
    color: #0056b3; /* Highlight the headings */
/*    font-size: 1.2em;*/
/*    transition: font-size 0.3s ease-in-out;*/
}
.issue-card img {
  width: 150px;
  height: 150px;
  object-fit: cover;
  margin-bottom: 15px;
  border-radius: 10px;
}

.issue-card p {
  font-weight: 500;
  color: #444;
}

.issue-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 10px rgba(0,0,0,0.15);
}

/* Header & Navigation */

header {
    background: #002147;
    color: white;
    padding: 1.2rem 0;
    text-align: center;
    font-size: 1.4rem;
    font-weight: 600;
}

nav ul {
    list-style: none;
    text-align: center;
    padding: 0;
    margin: 0;
}

nav ul li {
    display: inline;
    margin: 0 20px;
    
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    transition: color 0.3s ease-in-out;
}

nav ul li a:hover {
    color: #ffcc00;
}

/* Dropdown Navigation */
nav ul {
    list-style: none;
    display: flex;
    justify-content: center;
    gap: 20px;
}

nav ul li {
    position: relative;
}

nav ul li a {
    text-decoration: none;
    padding: 10px 15px;
    color: white;
/*    background: #222;*/
    border-radius: 5px;
    transition: 0.3s;
}

nav ul li a:hover {
    background: #f1c40f; /* Yellow Hover */
    color: black;
    font-weight: bold;
}

/* Dropdown Content */
.dropdown-content {
    display: none;
    position: absolute;
    background: #f1c40f;
    min-width: 160px;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
    z-index: 1;
    top: 40px;
    left: 0;
}

.dropdown-content li {
    display: block;
}

.dropdown-content li a {
    display: block;
    padding: 10px;
    color: black;
    background: #f1c40f;
}

.dropdown-content li a:hover {
    background: #f1c40f; /* Yellow Hover */
    color: black;
    font-weight: bold;
}

/* Show dropdown on hover */
.dropdown:hover .dropdown-content {
    display: block;
}

/* Sign-Up Button */
.btn {
    display: inline-block;
    padding: 12px 24px;
    background: #ffcc00;
    color: #002147;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: background 0.3s ease-in-out, color 0.3s ease-in-out;
}

/* Sign-Up Button Hover */
.btn:hover {
    background: #ffdd44;
    color: #001a33; /* Darker Blue for better visibility */
}

/* Navigation Hover Effect */
nav ul li a {
    color: white;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    transition: background 0.3s ease-in-out, color 0.3s ease-in-out;
    padding: 8px 15px;
    border-radius: 5px;
}

/* Navigation Button Hover */
nav ul li a:hover {
    background: #ffcc00; /* Yellow Background */
    color: #002147; /* Dark Blue Text */
}


/* Dropdown Button Styling */
.dropbtn {
    padding: 10px 15px;
    color: white;
    font-size: 1rem;
    font-weight: 500;
    border-radius: 5px;
    transition: background 0.3s ease-in-out, color 0.3s ease-in-out;
}

/* Hover for Dropdown Button */
.dropbtn:hover {
    background: #ffcc00; /* Yellow */
    color: #002147;      /* Dark Blue */
    font-weight: bold;
}
/* Dropdown Container */
.dropdown {
    position: relative;
    display: inline-block;
}

/* Dropdown Content (Fix for disappearing issue) */
.dropdown-content {
    display: none;
    position: absolute;
    top: 100%; /* Pushes the dropdown right below the button */
    left: 0;
    background-color: #f1c40f;
    min-width: 180px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    z-index: 99;
    border-radius: 6px;
    padding: 8px 0;
}

/* Show dropdown when hovering over .dropdown */
.dropdown:hover .dropdown-content {
    display: block;
}
/* Main dropdown */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropbtn {
    padding: 10px 15px;
/*    background-color: #222;*/
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
}



/*

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #fff;
    min-width: 180px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    z-index: 1;
}
*/

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown-content li {
    position: relative;
}

.dropdown-content a {
    color: #000;
    padding: 10px;
    display: block;
    text-decoration: none;
}

.dropdown-content a:hover {
    background-color: #ffc107;
    color: #000;
}

/* Sub-dropdown styling */
.sub-dropdown-content {
    display: none;
    position: absolute;
    left: 100%;
    top: 0;
    background-color: #f1c40f;
    min-width: 160px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    z-index: 1;
}

.sub-dropdown:hover .sub-dropdown-content {
    display: block;
}


/* Hero Section */
.hero {
    text-align: center;
    padding: 80px 110px;
    background: linear-gradient(135deg, #002147, #0056b3);
    color: white;
    font-size: 1.5rem;
    font-weight: 600;
}

.hero p {
    font-size: 1rem;
    margin-top: 10px;
    margin-bottom: 50px;
}


#feedback {
  margin-top: 20px;
  padding: 20px;
  background-color: #f4f7fc;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0,0,0,0.1);
}

#feedback h3 {
  text-align: center;
  color: #002147;
  margin-bottom: 20px;
}

.feedback-cards {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

.feedback-card {
  background: white;
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 20px;
  width: 300px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.07);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feedback-card:hover {
  transform: scale(1.05);
    background-color: #ffcc00;
    color: #002147; /* Dark blue text */
}

.feedback-card .message {
  font-style: italic;
  color: #333;
  margin-bottom: 12px;
}

.feedback-card .user {
  text-align: right;
  font-weight: 600;
  color: #002147;
}

.feedback-readmore {
  margin-top: 25px;
  text-align: center;
}

.fbbtn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #ffcc00;
  color: #002147;
  border-radius: 6px;
/*  font-weight: bold;*/
  text-decoration: none;
  transition: background 0.3s ease;
     margin-bottom: 20px;
}

.fbbtn:hover {
  background-color: #002147;
    color: white;
}

/* Sections */
section {
    padding: 50px 10%;
    text-align: center;
}
/* Section Styling */
.section-content {
    text-align: center;
    padding: 50px 20px;
    transition: transform 0.3s ease-in-out, color 0.3s ease-in-out;
}

/* Hover Effect for Sections */
.section-content:hover {
    transform: scale(1.05); /* Slightly Enlarges the Text */
    color: #002147;
     
    /* Changes Color to Yellow */
}

/* Additional Styling for Smoothness */
.section-content h2 {
    font-size: 2rem;
    transition: font-size 0.3s ease-in-out;
}

.section-content:hover h2 {
    font-size: 2.2rem; /* Slightly Increases Heading Size */
}

/* Section Hover Effect */
section:hover {
    transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out;
    transform: scale(1.02);
    background-color: floralwhite;
    
}

/* Steps & Features Hover Effect */
.steps .step, .features-container .feature {
    transition: transform 0.3s ease-in-out, color 0.3s ease-in-out;
    padding: 15px;
    border-radius: 8px;
}

/* Step & Feature Block - Hover */
.steps .step:hover, .features-container .feature:hover {
    transform: scale(1.05);
    background-color: #ffcc00;
    color: #002147; /* Dark blue text */
}

/* Hover Effect on Titles */
.steps .step h3:hover, .features-container .feature h3:hover {
    color: #0056b3; /* Highlight the headings */
    font-size: 1.2em;
    transition: font-size 0.3s ease-in-out;
}

/* How It Works */
.steps {
    display: flex;
    justify-content: space-around;
    margin-top: 30px;
}

.step {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
    width: 30%;
    transition: transform 0.3s;
}

.step:hover {
    transform: scale(1.05);
}

/* Features */
.features-container {
    display: flex;
    justify-content: space-around;
    margin-top: 30px;
}

.feature {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
    width: 30%;
    transition: transform 0.3s;
}

.feature:hover {
    transform: scale(1.05);
}

/* Footer */
footer {
    text-align: center;
    padding: 15px;
    background: #002147;
    color: white;
    font-size: 0.9rem;
    margin-top: 30px;
}
/* Initial State - Hidden & Moved Up */
/*
.animated {
    opacity: 0;
    transform: translateY(-30px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}
*/

/* When Visible - Fade In & Slide Down */
.animated.show {
    opacity: 1;
    transform: translateY(0);
}
/* Ensure nested sub-dropdown positions correctly */
.sub-dropdown-content {
    top: 0;
    left: 100%;
    margin-left: -1px; /* prevent tiny gap causing flicker */
    border-radius: 0 6px 6px 6px;
}

/* Optional: Keep dropdowns within nav bar */
nav ul li {
    position: relative;
}

.sub-dropdown {
    position: relative;
}

.sub-dropdown:hover > .sub-dropdown-content {
    display: block;
}


/* Responsive Styles */

/* Small devices - phones (max-width: 600px) */
@media (max-width: 600px) {
  .department-grid {
    flex-direction: column;
    gap: 20px;
    padding: 0 5%;
  }

  .department-card {
    width: 100%;
    max-width: 320px;
    margin: 0 auto;
  }

  .department-card img {
    width: 100%;
    height: auto;
  }

  .issues-grid {
    grid-template-columns: 1fr;
    padding: 0 5%;
  }

  .issue-card {
    width: 100%;
  }

  nav ul {
    flex-direction: column;
    gap: 10px;
  }

  nav ul li {
    display: block;
    margin: 0;
  }

  nav ul li a {
    padding: 12px 20px;
    font-size: 1.1rem;
  }

  header {
    font-size: 1.2rem;
    padding: 1rem 0;
  }

  .hero {
    padding: 50px 10px;
    font-size: 1.2rem;
  }

  .steps, .features-container {
    flex-direction: column;
    gap: 20px;
  }

  .step, .feature {
    width: 100%;
  }

  section {
    padding: 30px 5%;
  }
}

/* Medium devices - tablets (max-width: 900px) */
@media (max-width: 900px) {
  .department-grid {
    gap: 30px;
    padding: 0 8%;
  }

  .department-card {
    width: 45%;
  }

  .department-card img {
    width: 100%;
    height: auto;
  }

  .issues-grid {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    padding: 0 8%;
  }

  nav ul {
    flex-wrap: wrap;
    gap: 15px;
  }

  nav ul li a {
    font-size: 1rem;
    padding: 10px 12px;
  }

  header {
    font-size: 1.3rem;
    padding: 1.1rem 0;
  }

  .hero {
    padding: 70px 15px;
    font-size: 1.3rem;
  }

  .steps, .features-container {
    flex-wrap: wrap;
  }

  .step, .feature {
    width: 45%;
    margin-bottom: 20px;
  }

  section {
    padding: 40px 8%;
  }
}
/* Hamburger styles */
.hamburger {
  display: none;
  flex-direction: column;
  cursor: pointer;
  gap: 5px;
  padding: 10px;
}

.hamburger span {
  height: 3px;
  width: 25px;
  background: white;
  border-radius: 2px;
}



/* Entry Animation */
@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}


@keyframes slideFade {
  0%, 100% { opacity: 1; }
}


/* Responsive styles */
@media (max-width: 768px) {
  nav ul.nav-links {
    display: none;
    flex-direction: column;
    width: 100%;
    background-color: #002147;
    position: absolute;
    top: 60px;
    left: 0;
  }

  nav ul.nav-links.active {
    display: flex;
  }

  nav ul.nav-links li {
    text-align: center;
    margin: 10px 0;
  }

  .hamburger {
    display: flex;
  }

  /* Dropdowns for mobile */
  nav ul.nav-links li .dropdown-content {
    position: static;
    box-shadow: none;
    background: #003366;
    display: none;
  }

  nav ul.nav-links li:hover .dropdown-content,
  nav ul.nav-links li:focus-within .dropdown-content {
    display: block;
  }
}

    </style>
</html>