<?php

require 'db.php';

// Query to get user feedbacks along with complaints
$sql = <<<SQL
SELECT  
    u.username, 

    -- Group all feedbacks per user
    (
        SELECT GROUP_CONCAT(CONCAT(f.message, ' || ', f.submitted_at) SEPARATOR '%%')
        FROM feedback f
        WHERE f.user_id = u.id
    ) AS feedbacks_info

FROM users u
WHERE EXISTS (SELECT 1 FROM feedback f WHERE f.user_id = u.id)
ORDER BY u.full_name ASC
SQL;



$result = $conn->query($sql);
if (!$result) {
    echo "Query error: " . $conn->error;
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Feedbacks - Complaint HUB</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #f1f4f8;
      color: #333;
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

    nav ul {
      list-style: none;
      margin: 10px 0 0;
      padding: 0;
      text-align: center;
    }

    nav ul li {
      display: inline-block;
      margin: 0 12px;
    }

    nav ul li a {
      color: #002147;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
        font-size: 20px;
        padding: 10px 20px;
        background-color: #ffcc00;
        border-radius: 20px;
    }

    nav ul li a:hover {
      background-color: #002147;
        color: white;
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 25px 30px;
      margin-bottom: 30px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.05);
      transition: transform 0.2s ease;
      animation: fadeIn 0.7s ease-in-out;
    }

    .card:hover {
      transform: translateY(-4px);
    }

    .card h3 {
      margin: 0;
      font-size: 1.2rem;
      color: #1c2331;
    }

    .card small {
      color: #888;
      display: block;
      margin-bottom: 10px;
    }

    .card p {
      margin: 15px 0;
      line-height: 1.6;
    }

    .complaints {
      margin-top: 20px;
    }

    .complaints-title {
      font-weight: 600;
      margin-bottom: 10px;
      color: #1c2331;
    }

    .complaint-entry {
      background-color: #f9fafb;
      border-left: 4px solid #007bff;
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.03);
      font-size: 0.95rem;
    }

    .complaint-entry i {
      color: #007bff;
      margin-right: 6px;
    }

    .no-complaint {
      font-style: italic;
      color: #888;
      font-size: 0.95rem;
    }

    footer {
      background-color: #1c2331;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 50px;
    }
      .complaints-subtitle {
  font-size: 1.1rem;
  color: #1c2331;
  margin-bottom: 16px;
  border-left: 4px solid #ffc107;
  padding-left: 12px;
  background-color: #fff9e6;
  display: inline-block;
}

.complaint-boxes {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(48%, 1fr));
  gap: 20px;
}

.complaint-card {
  position: relative;
  background-color: #e6f0ff;
  border-left: 6px solid #007bff;
  padding: 15px 20px;
  border-radius: 10px;
  box-shadow: 0 3px 6px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  opacity: 0;
}

.complaint-card:hover {
  transform: scale(1.02);
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.complaint-card.left {
  animation: slideInLeft 0.6s ease forwards;
}

.complaint-card.right {
  animation: slideInRight 0.6s ease forwards;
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
@keyframes slideInLeft {
  from { opacity: 0; transform: translateX(-50px); }
  to { opacity: 1; transform: translateX(0); }
}

@keyframes slideInRight {
  from { opacity: 0; transform: translateX(50px); }
  to { opacity: 1; transform: translateX(0); }
}


    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
      @media (max-width: 768px) {
  .complaint-boxes {
    grid-template-columns: 1fr; /* one box per row on small screens */
  }
}

  </style>
</head>
<body>

  <!-- Header -->
    <header >
    <h1>Complaint HUB - User Feedbacks</h1>
    <nav>
        <ul>
            
            <li><a href="index.php" class="active">Home</a></li>
<!--            <li><a href="logout.php" class="logout-btn">Logout</a></li>-->
           
        </ul>
    </nav>
</header>

  <div class="container">
    <h2 style="text-align: center; color: #1c2331; margin-bottom: 35px;">Feedbacks Submitted by the Users</h2>

<?php while ($row = $result->fetch_assoc()): ?>
  <div class="card">
    <h3><?php echo htmlspecialchars($row['username']); ?></h3>

    <?php
      $feedbacks = explode('%%', $row['feedbacks_info']);
      foreach ($feedbacks as $feedback) {
        [$msg, $time] = explode(' || ', $feedback);
    ?>
      <p><strong>Feedback:</strong> <?php echo htmlspecialchars($msg); ?>  
         <br><small style="color: #888;"><?php echo htmlspecialchars($time); ?></small></p>
    <?php } ?>


  </div>
<?php endwhile; ?>
    </div>

  <!-- Footer -->
     <footer>
        <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
        <p>Contact: complainthubb@gmail.com | +92 316 9190897</p>
    </footer>
<script>
function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.classList.toggle("show"); // Add or remove the 'show' class
}
</script>

</body>
</html>

