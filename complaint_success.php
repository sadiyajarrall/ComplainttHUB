<!DOCTYPE html>
<html>
<head>
    <title>Complaint Submitted</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            background: #f4f4f4;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 60px;
        }
        .success-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .success-box h2 {
            color: green;
        }
        .success-box a {
            display: inline-block;
            margin: 15px 10px;
            padding: 12px 20px;
            text-decoration: none;
            background: #002147;
            color: white;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .success-box a:hover {
            background: #ffcc00;
            color: #002147;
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
            background: #f1c40f;
            color: black;
            font-weight: bold;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }
    </style>
</head>
<body>

<div class="success-box">
    <h2>✅ Complaint Submitted Successfully!</h2>
    <p>Thank you for helping us improve our city services.</p>

    <li class="dropdown" style="list-style: none;">
        <a href="#" class="dropbtn">Submit Another</a>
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

    <a href="track_status.php">Track Status</a>
    <a href="logout.php">Logout</a>
    <a href="index.php">🏠 Home Page</a>
    <a href="feedback.php">💬 Give Feedback</a>
</div>

</body>
</html>
