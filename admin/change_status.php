<?php
require 'db.php';

if (isset($_GET['id'])) {
    $admin_id = intval($_GET['id']);

    // Step 1: Fetch the current status from the DB
    $result = mysqli_query($conn, "SELECT status FROM department_admins WHERE id = $admin_id");

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $current_status = $row['status'];  // Don't trim yet, check exact value

        // Step 2: Debugging: Print the current status
        echo "Current Status (raw): '$current_status'";  // Debugging line

        // Step 3: Trim and convert to lowercase for case-insensitive comparison
        $current_status = strtolower(trim($current_status)); // Convert to lowercase
        echo "<br>Trimmed and Lowercased Status: '$current_status'"; // Debugging line

        // Step 4: Toggle the status
        if ($current_status === 'active') {
            $new_status = 'Inactive';
        } elseif ($current_status === 'inactive') {
            $new_status = 'Active';
        } else {
            echo "<br>Error: Unknown status value.";  // Show the error if the value isn't what we expect
            exit();
        }

        // Step 5: Update the status in the database
        $update = mysqli_query($conn, "UPDATE department_admins SET status = '$new_status' WHERE id = $admin_id");

        if ($update) {
            header("Location: view_admins.php?msg=Status changed to $new_status");
            exit();
        } else {
            echo "Error updating status: " . mysqli_error($conn);
        }
    } else {
        echo "Admin not found.";
    }
} else {
    echo "Invalid request.";
}
?>
