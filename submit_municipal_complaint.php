<?php 
session_start(); 

if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    header("location: login.php");
    exit;
}

include 'db.php';

$username = $_SESSION['username'];

// Get user info
$stmt = $conn->prepare("SELECT id, full_name FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($user_id, $full_name);
$stmt->fetch();
$stmt->close();

// Get selected issue from GET (from previous dropdown selection)
$selected_issue = "";
if (isset($_GET['issue'])) {
    // sanitize input
    $selected_issue = htmlspecialchars($_GET['issue']);
}

// If form submitted, override $selected_issue with POST value
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['complaint_type'])) {
    $selected_issue = $_POST['complaint_type'];

    // Process form submission
    $complaint_type = $_POST['complaint_type'];
    $description = $_POST['description'];
    $area = $_POST['area'];
    $department = 'Municipal'; // Or whichever department

    $latitude = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $longitude = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;

   // 1. Fetch department admin ID based on selected department
$admin_id = null;
$dept_query = $conn->prepare("SELECT id FROM department_admins WHERE department = ? LIMIT 1");
$dept_query->bind_param("s", $department);
$dept_query->execute();
$dept_result = $dept_query->get_result();

if ($dept_row = $dept_result->fetch_assoc()) {
    $admin_id = $dept_row['id'];
}
$dept_query->close();

// 2. Insert complaint WITH department_admin_id
$stmt = $conn->prepare("
    INSERT INTO complaints 
        (user_id, department, complaint_type, description, area, latitude, longitude, department_admin_id)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("isssssdi", $user_id, $department, $complaint_type, $description, $area, $latitude, $longitude, $admin_id);

if ($stmt->execute()) {
    // Successfully inserted
    $_SESSION['status_message'] = "Complaint submitted successfully.";
    header("Location: complaint_success.php");
} else {
    echo "Error inserting complaint: " . $stmt->error;
}

$stmt->close();

}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Municipal Complaint - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>

<header>
    <h1>Complaint HUB</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <?php if (isset($_SESSION['username'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<section class="form-container">
    <div class="form-section">
        <h2>Municipal Complaint Form</h2>
        <form action="submit_municipal_complaint.php" method="POST" onsubmit="return validateForm()">
            <label for="full_name">Full Name (Registered)</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" readonly required>

            <label for="complaint_type">Type of Issue</label>
            <select name="complaint_type" id="complaint_type" required>
                <option value="">-- Select Issue Type --</option>
                <option value="Garbage Collection" <?php echo ($selected_issue === 'Garbage Collection') ? 'selected' : ''; ?>>Garbage Collection</option>
                <option value="Sewerage Overflow" <?php echo ($selected_issue === 'Sewerage Overflow') ? 'selected' : ''; ?>>Sewerage Overflow</option>
                <option value="Road Damage" <?php echo ($selected_issue === 'Road Damage') ? 'selected' : ''; ?>>Road Damage</option>
                <option value="Other" <?php echo ($selected_issue === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

             <label for="area">Select Area</label>
<select name="area" id="location" required>
  <option value="">-- Select Area --</option>
  <option value="Afzal Pur">Afzal Pur</option>
  <option value="Ajwa Garden">Ajwa Garden</option>
  <option value="Akbar Road">Akbar Road</option>
  <option value="Allama Iqbal Road">Allama Iqbal Road</option>
  <option value="Ban Hurma">Ban Hurma</option>
  <option value="Benazir Medical College">Benazir Medical College</option>
      <option value="Chappran">Chappran</option>
  <option value="Chechiyan">Chechiyan</option>
  <option value="Chitter Pari">Chitter Pari</option>
  <option value="Chowk Shaheedan">Chowk Shaheedan</option>
  <option value="DHQ">DHQ</option>
  <option value="Fazal Chowk">Fazal Chowk</option>
  <option value="Fazal Road">Fazal Road</option>
  <option value="G1">G1</option>
  <option value="Haul Road">Haul Road</option>
  <option value="Islamgarh">Islamgarh</option>
  <option value="Jarrikas">Jarrikas</option>
  <option value="Kalyal">Kalyal</option>
     <option value="Khalaqabad">Khalaqabad</option>
  <option value="Kharri Sharif">Kharri Sharif</option>
  <option value="KIC">KIC</option>
  <option value="Kotli Road">Kotli Road</option>
  <option value="Mangla">Mangla</option>
  <option value="Mian Muhammad Road">Mian Muhammad Road</option>
  <option value="MIMS">MIMS</option>
  <option value="Mirpur City">Mirpur City</option>
  <option value="Mujahid Town">Mujahid Town</option>
  <option value="MUST">MUST</option>
  <option value="Nangi">Nangi</option>
    <option value="Nathia">Nathia</option>
  <option value="New City">New City</option>
  <option value="NUML">NUML</option>
    <option value="Palayhala">Palayhala</option>
     <option value="Panjeri">Panjeri</option>
  <option value="Purani Hattian">Purani Hattian</option>
    <option value="Sadat Colony">Sadat Colony</option>
  <option value="Sangot">Sangot</option>
    <option value="Sector B3">Sector B3</option>
    <option value="Sector B4">Sector B4</option>
    <option value="Sector B6">Sector B6</option>
    <option value="Sector B7">Sector B7</option>
  <option value="Sector C1">Sector C1</option>
  <option value="Sector C2">Sector C2</option>
  <option value=" Sector C3"> Sector C3</option>
    <option value=" Sector C4"> Sector C4</option>
  <option value="Sector D1">Sector D1</option>
    <option value="Sector D3">Sector D3</option>
  <option value="Sector D4">Sector D4</option>
  <option value="Sector F1">Sector F1</option>
  <option value="Sector F2">Sector F2</option>
  <option value="Sector F3">Sector F3</option>
  <option value="Sector F4">Sector F4</option>
  <option value="Secretariat">Secretariat</option>
  <option value="Staff Colony">Staff Colony</option>
  <option value="Thothal">Thothal</option>
  <option value="Valley Homes">Valley Homes</option>
</select>

            <label for="additionalLocation">Additional Location Details</label>
            <input type="text" name="additionalLocation" placeholder="Street, Building, etc.">

            <label for="description">Detailed Description</label>
            <textarea name="description" placeholder="Explain the situation..." required></textarea>

            <div id="map" class="map-placeholder"></div>
            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">

            <button type="submit">Submit Complaint</button>
        </form>
    </div>
</section>

<footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
    <p>Contact: support@complainthub.com | +92 123 4567890</p>
</footer>

<script>

    const areaCoordinates = {
  "Afzal Pur": [33.06393, 73.77817],
  "Ajwa Garden": [33.12239185214379, 73.80961079174679],
  "Akbar Road": [33.1540750758384, 73.73817942243771],
  "Allama Iqbal Road": [33.1492424069636, 73.73627980709284],
  "Ban Hurma": [33.12982365777182, 73.74684328880515],
  "Benazir Medical College": [33.1182871207209, 73.68769822428939],
"Chappran": [33.01295198102512, 73.9550453757978], 
  "Chechiyan": [33.08188250975553, 73.75198779735142],
  "Chitter Pari": [33.12773319085523, 73.69161934130712],
  "Chowk Shaheedan": [33.149227720686255, 73.748700553127],
  "DHQ": [33.148995515065664, 73.74186548194385],
  "Fazal Chowk": [33.14822740977001, 73.7536694954546],
  "Fazal Road": [33.14598085147841, 73.75781398196304],
  "G1": [33.143159698550285, 73.7611081030996],
  "Haul Road": [33.14427882125881, 73.76228756661824],
  "Islamgarh": [33.191982775309356, 73.8360572819652],
  "Jarrikas": [33.10882470198059, 73.84227631452781],
  "Kalyal": [33.24891694504458, 73.76613973622376],
        "Khalaqabad": [33.10887412271476, 73.81636131189286],
  "Kharri Sharif": [33.08229925780447, 73.7588270571037],
  "KIC": [33.14732427326059, 73.74282710309096],
  "Kotli Road": [33.14093739414166, 73.76186189360104],
  "Mangla": [33.094825611633894, 73.64176838535593],
  "Mian Muhammad Road": [33.14568725204979, 73.74832178196304],
  "MIMS": [33.13646332931039, 73.7891438366063],
  "Mirpur City": [33.14880, 73.72414],
  "Mujahid Town": [33.13860158202093, 73.75609139360088],
  "MUST": [33.149911003874585, 73.74672505092948],
  "Nangi": [33.151902175218346, 73.73429382821287],
  "Nathia": [33.14747310000192, 73.7823723591201],
  "New City": [33.15038459379889, 73.75332234140915],
  "NUML": [33.12557277326989, 73.78259891658604],
        "Palayhala": [33.10427274065248, 73.78657806265653],
"Panjeri": [33.023603356337546, 73.91281667611743],
  "Purani Hattian": [33.15253494788648, 73.75292502838992],
  "Sadat Colony": [33.151651619587206, 73.74741537406774],
  "Sangot": [33.15651677712947, 73.75787544227153],
        "Sector B3": [33.152017901276615, 73.73208050884344],
        "Sector B4": [33.14670014533492, 73.72684483681599],
        "Sector B6": [33.14576591168053, 73.72220997958613],
        "Sector B7": [33.15413772761379, 73.72079377321033],
  "Sector C1": [33.14982396881201, 73.753122208569],
  "Sector C2": [33.154545204874466, 73.76219914028728],
  "Sector C3": [33.14846173249533, 73.75666855777376],
  "Sector C4": [33.153233587151114, 73.76370117624343],   
  "Sector D1": [33.146386353567436, 73.71835597032488],
 "Sector D3": [33.1486918693081, 73.70837423171825],
  "Sector D4": [33.14008843151165, 73.71491437105742],
  "Sector F1": [33.14163360490645, 73.75285153538039],
  "Sector F2": [33.1442208110008, 73.7401485934574],
  "Sector F3": [33.12430880036899, 73.81570205217554],
  "Sector F4": [33.143805440426526, 73.7728586815272],
  "Secretariat": [33.15013934596429, 73.72870929291292],
  "Staff Colony": [33.15164698928718, 73.74087635160565], 
  "Thothal": [32.97638206682117, 74.1061073887406],
  "Valley Homes": [33.114019201444236, 73.7474170964416]
};

    const defaultLatLng = [33.1478, 73.7516];
    let map = L.map('map').setView(defaultLatLng, 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker(defaultLatLng, { draggable: true }).addTo(map);

    function updateCoordinates(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    }

    updateCoordinates(defaultLatLng[0], defaultLatLng[1]);

    marker.on('dragend', function (e) {
        const { lat, lng } = marker.getLatLng();
        updateCoordinates(lat, lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('location').addEventListener('change', function () {
        const selected = this.value;
        if (areaCoordinates[selected]) {
            const [lat, lng] = areaCoordinates[selected];
            map.setView([lat, lng], 15);
            marker.setLatLng([lat, lng]);
            updateCoordinates(lat, lng);
        }
    });

    function validateForm() {
        const location = document.getElementById("location").value;
        if (location === "") {
            alert("Please select a valid area location.");
            return false;
        }
        return true;
    }
</script>

</body>
    
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f2f5;
    }

    header {
        background-color: #002147;
        color: white;
        padding: 20px 0;
        text-align: center;
    }

    nav ul {
        list-style: none;
        padding: 0;
        margin: 10px 0 0;
        display: flex;
        justify-content: center;
    }

    nav ul li {
        margin: 0 15px;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .form-container {
        display: flex;
        justify-content: center;
        padding: 40px 20px;
    }

    .form-section {
        background: white;
        padding: 30px;
        width: 100%;
        max-width: 500px;
        border-radius: 10px;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
    }

    .form-section h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #002147;
    }

    form label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #002147;
    }

    form input,
    form select,
    form textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #f8f9fc;
        font-size: 1rem;
    }

    input[readonly] {
        background-color: #f8f9fc;
        color: #555;
        cursor: not-allowed;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .map-placeholder {
        height: 300px;
        width: 100%;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #002147;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background-color: #ffcc00;
        color: #002147;
    }

    footer {
        background: #002147;
        color: white;
        text-align: center;
        padding: 30px 0;
        margin-top: 40px;
    }
</style>

</html>
