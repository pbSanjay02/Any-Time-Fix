<?php
session_start();
require_once 'includes/config.php';

// Get parameters from URL
$brand = isset($_GET['brand']) ? htmlspecialchars($_GET['brand']) : '';
$modelId = isset($_GET['model']) ? htmlspecialchars($_GET['model']) : '';
$service = isset($_GET['service']) ? htmlspecialchars($_GET['service']) : '';

// Get brand display name (capitalize first letter)
$brandDisplayName = ucfirst($brand);

// Special cases for brand names
$brandNameMap = [
    'ipad' => 'iPad',
    'iwatch' => 'Apple Watch',
    'macbook' => 'MacBook',
    'iqoo' => 'iQOO',
    'oneplus' => 'OnePlus',
];

if (isset($brandNameMap[$brand])) {
    $brandDisplayName = $brandNameMap[$brand];
}

// Convert model ID to display name (replace hyphens with spaces and capitalize)
$modelDisplayName = str_replace('-', ' ', $modelId);
$modelDisplayName = ucwords($modelDisplayName);

// Map service IDs to service names
$serviceNames = [
    'screen' => 'Screen Replacement',
    'battery' => 'Battery Replacement',
    'water' => 'Water Damage Repair',
    'software' => 'Software Issues',
];

$serviceName = isset($serviceNames[$service]) ? $serviceNames[$service] : 'General Repair';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Repair Service | Mobile Repair Services</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="main-nav">
            <div class="logo">
                <a href="/">
                    <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img">
                    <span>Mobile Repair</span>
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php#services">Services</a></li>
                <li><a href="index.php#brands">Brands</a></li>
                <li><a href="index.php#process">Process</a></li>
                <?php if(isset($_SESSION['user_type'])): ?>
                    <?php if($_SESSION['user_type'] === 'admin'): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="user/dashboard.php">My Repairs</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">Login</a>
                        <div class="dropdown-menu">
                            <a href="user/login.php">User Login</a>
                            <a href="admin/login.php">Admin Login</a>
                        </div>
                    </li>
                    <li><a href="user/register.php" class="register-btn">Register</a></li>
                    <li><a href="index.php#booking" class="book-now">Book Now</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="booking">
            <div class="container">
                <div class="selection-header">
                    <h1>Book Repair Service</h1>
                    <div class="breadcrumb">
                        <a href="index.php">Home</a> &gt; 
                        <a href="brand-selection.php">Repair</a> &gt; 
                        <a href="model-selection.php?brand=<?= $brand ?>"><?= $brandDisplayName ?></a> &gt; 
                        <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $modelId ?>"><?= $modelDisplayName ?></a> &gt;
                        <span>Book Service</span>
                    </div>
                </div>
                
                <?php if(!$isLoggedIn): ?>
                    <div class="login-prompt">
                        <p>Please <a href="user/login.php?redirect=booking.php?brand=<?= $brand ?>&model=<?= $modelId ?>&service=<?= $service ?>">login</a> or <a href="user/register.php">register</a> to book a repair service.</p>
                    </div>
                <?php else: ?>
                    <div class="booking-container">
                        <h2>Repair Details</h2>
                        <div class="booking-details">
                            <p><strong>Device:</strong> <?= $brandDisplayName ?> <?= $modelDisplayName ?></p>
                            <p><strong>Service:</strong> <?= $serviceName ?></p>
                        </div>
                        
                        <form action="includes/process-booking.php" method="post" class="booking-form">
                            <input type="hidden" name="device" value="<?= $brandDisplayName ?> <?= $modelDisplayName ?>">
                            <input type="hidden" name="service" value="<?= $service ?>">
                            
                            <div class="form-group">
                                <label for="message">Additional Details (optional):</label>
                                <textarea name="message" id="message" rows="5" placeholder="Please provide any additional details about your device or the issue you're experiencing..."></textarea>
                            </div>
                            
                            <button type="submit" class="submit-btn">Confirm Booking</button>
                        </form>
                    </div>
                <?php endif; ?>
                
                <div class="back-link">
                    <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $modelId ?>">← Back to Repair Options</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <!-- Footer content will go here -->
    </footer>

    <a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank">
        <img src="assets/whatsapp.svg" alt="WhatsApp">
        <span>Chat with us</span>
    </a>
</body>
</html>