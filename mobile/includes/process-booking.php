<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!isLoggedIn()) {
        redirectWith('../user/login.php', 'Please login to book a repair', 'error');
    }

    // Validate and sanitize input
    $user_id = $_SESSION['user_id'];
    $device = explode(' ', trim($_POST['device']));
    $brand = $device[0] ?? '';
    $model = implode(' ', array_slice($device, 1)) ?? '';
    $service = $_POST['service'];
    $message = trim($_POST['message']);

    // Map service values to descriptive issues
    $serviceIssues = [
        'screen' => 'Screen Replacement Required',
        'battery' => 'Battery Replacement Required',
        'water' => 'Water Damage Repair Required',
        'software' => 'Software Issue Troubleshooting Required'
    ];

    $issue = $serviceIssues[$service] ?? 'General Repair';
    if ($message) {
        $issue .= ": " . $message;
    }

    try {
        // Insert repair request
        $stmt = $conn->prepare("INSERT INTO repair_requests (user_id, device_type, brand, model, issue) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $service, $brand, $model, $issue]);

        // Redirect with success message
        redirectWith('../user/dashboard.php', 'Repair request submitted successfully', 'success');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        redirectWith('../index.php#booking', 'Failed to submit repair request. Please try again.', 'error');
    }
} else {
    // Redirect if not POST request
    header('Location: ../index.php');
    exit();
}
?>