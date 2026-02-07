<?php
include 'db.php'; // Make sure this points to your database connection

// Admins data
$admins = [
    [
        'full_name' => 'Municipal Admin',
        'email' => 'municipal@complainthub.com',
        'password' => 'password123',
        'department' => 'Municipal',
        'status' => 'active'
    ],
    [
        'full_name' => 'Police Admin',
        'email' => 'police@complainthub.com',
        'password' => 'password123',
        'department' => 'Police',
        'status' => 'active'
    ],
    [
        'full_name' => 'WAPDA Admin',
        'email' => 'wapda@complainthub.com',
        'password' => 'password123',
        'department' => 'WAPDA',
        'status' => 'active'
    ]
];

// Insert each admin
foreach ($admins as $admin) {
    $hashed_password = password_hash($admin['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO department_admins (full_name, email, password, department, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $admin['full_name'], $admin['email'], $hashed_password, $admin['department'], $admin['status']);

    if ($stmt->execute()) {
        echo "Inserted: " . $admin['email'] . "<br>";
    } else {
        echo "Error inserting " . $admin['email'] . ": " . $stmt->error . "<br>";
    }

    $stmt->close();
}

$conn->close();
?>
