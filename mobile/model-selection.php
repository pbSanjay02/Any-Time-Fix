<?php
session_start();
require_once 'includes/config.php';

// Get the brand from URL parameter
$brand = isset($_GET['brand']) ? htmlspecialchars($_GET['brand']) : '';

// Define models for each brand (you can expand this or move to database)
$models = [
    'apple' => [
        ['id' => 'iphone-16-pro-max', 'name' => 'iPhone 16 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro-max.jpg'],
        ['id' => 'iphone-16-pro', 'name' => 'iPhone 16 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro.jpg'],
        ['id' => 'iphone-16-plus', 'name' => 'iPhone 16 Plus', 'image' => 'assets/models/apple/iphone-16.jpg'],
        ['id' => 'iphone-16', 'name' => 'iPhone 16', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15.jpg'],
        ['id' => 'iphone-15-pro-max', 'name' => 'iPhone 15 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro-max.jpg'],
        ['id' => 'iphone-15-pro', 'name' => 'iPhone 15 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro.jpg'],
        ['id' => 'iphone-15-plus', 'name' => 'iPhone 15 Plus', 'image' => 'assets/models/apple/iphone-15-plus.jpg',
         'specs' => [
            'display' => '6.7-inch Super Retina XDR OLED display (2796 x 1290 pixels at 460 ppi)',
            'chip' => 'A16 Bionic chip with 6-core CPU, 5-core GPU, 16-core Neural Engine',
            'camera' => '48MP Main + 12MP Ultra Wide + 12MP 2x Telephoto',
            'dimensions' => '160.9 x 77.8 x 7.80 mm',
            'weight' => '201 grams',
            'battery' => 'Up to 26 hours video playback',
            'storage' => '128GB/256GB/512GB',
            'water_resistance' => 'IP68 (up to 6 meters for 30 minutes)'
         ]],
        ['id' => 'iphone-15', 'name' => 'iPhone 15', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15.jpg'],
        ['id' => 'iphone-14-pro-max', 'name' => 'iPhone 14 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14-pro-max-.jpg'],
        ['id' => 'iphone-14-pro', 'name' => 'iPhone 14 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14-pro.jpg'],
        ['id' => 'iphone-14-plus', 'name' => 'iPhone 14 Plus', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14-plus.jpg'],
        ['id' => 'iphone-14', 'name' => 'iPhone 14', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14.jpg'],
        ['id' => 'iphone-13-pro-max', 'name' => 'iPhone 13 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-13-pro-max.jpg'],
        ['id' => 'iphone-13-pro', 'name' => 'iPhone 13 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-13-pro.jpg'],
        ['id' => 'iphone-13', 'name' => 'iPhone 13', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-13.jpg'],
        ['id' => 'iphone-13-mini', 'name' => 'iPhone 13 Mini', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-13-mini.jpg'],
        ['id' => 'iphone-12-pro-max', 'name' => 'iPhone 12 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-12-pro-max-.jpg'],
        ['id' => 'iphone-12-pro', 'name' => 'iPhone 12 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-12-pro-.jpg'],
        ['id' => 'iphone-12', 'name' => 'iPhone 12', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-12.jpg'],
        ['id' => 'iphone-12-mini', 'name' => 'iPhone 12 Mini', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-12-mini.jpg'],
        ['id' => 'iphone-se-2020', 'name' => 'iPhone SE 2020', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-se-2020.jpg'],
    ],
    'samsung' => [
        ['id' => 'galaxy-s23-ultra', 'name' => 'Galaxy S23 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-ultra-5g.jpg'],
        ['id' => 'galaxy-s23-plus', 'name' => 'Galaxy S23+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-plus-5g.jpg'],
        ['id' => 'galaxy-s23', 'name' => 'Galaxy S23', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-5g.jpg'],
        ['id' => 'galaxy-z-fold5', 'name' => 'Galaxy Z Fold5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-z-fold5-5g.jpg'],
        ['id' => 'galaxy-z-flip5', 'name' => 'Galaxy Z Flip5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-z-flip5-5g.jpg'],
    ],
    'xiaomi' => [
        ['id' => 'xiaomi-13-ultra', 'name' => 'Xiaomi 13 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-13-ultra.jpg'],
        ['id' => 'xiaomi-13-pro', 'name' => 'Xiaomi 13 Pro', 'image' => 'assets/models/apple/Xiaomi-13.png'],
        ['id' => 'xiaomi-13', 'name' => 'Xiaomi 13', 'image' => 'assets/models/apple/Xiaomi-13.png'],
    ],
    'oppo' => [
        ['id' => 'find-x6-pro', 'name' => 'Find X6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-find-x6-pro.jpg'],
        ['id' => 'find-x6', 'name' => 'Find X6', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-find-x6.jpg'],
        ['id' => 'reno10-pro-plus', 'name' => 'Reno10 Pro+', 'image' => 'assets/models/apple/reno10pro+.jpeg'],
        ['id' => 'reno10-pro', 'name' => 'Reno10 Pro', 'image' => 'assets/models/apple/reno10pro.png'],
        ['id' => 'reno10', 'name' => 'Reno10', 'image' => 'assets/models/apple/reno10.jpeg'],
        ['id' => 'f23', 'name' => 'F23', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-f23-5g.jpg'],
        ['id' => 'a78', 'name' => 'A78', 'image' => 'assets/models/apple/a78.jpg'],
    ],
    'vivo' => [
        ['id' => 'vivo-x90-pro', 'name' => 'Vivo X90 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-x90-pro.jpg'],
        ['id' => 'vivo-x90', 'name' => 'Vivo X90', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-x90.jpg'],
        ['id' => 'vivo-v27-pro', 'name' => 'Vivo V27 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-v27-pro.jpg'],
        ['id' => 'vivo-v27', 'name' => 'Vivo V27', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-v27.jpg'],
        ['id' => 'vivo-y100', 'name' => 'Vivo Y100', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y100.jpg'],
        ['id' => 'vivo-y78', 'name' => 'Vivo Y78', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y78.jpg'],
        ['id' => 'vivo-y36', 'name' => 'Vivo Y36', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y36.jpg'],
    ],
    'oneplus' => [
        ['id' => 'oneplus-11', 'name' => 'OnePlus 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-11.jpg'],
        ['id' => 'oneplus-10-pro', 'name' => 'OnePlus 10 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-10-pro.jpg'],
        ['id' => 'oneplus-10t', 'name' => 'OnePlus 10T', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-10t.jpg'],
        ['id' => 'oneplus-nord-3', 'name' => 'OnePlus Nord 3', 'image' => 'assets/models/apple/oneplus-nord-3.jpg'], // Changed to local path
        ['id' => 'oneplus-nord-ce-3-lite', 'name' => 'OnePlus Nord CE 3 Lite', 'image' => 'assets/models/apple/oneplus-nord-ce3-lite.jpg'], // Changed to local path
        ['id' => 'oneplus-nord-n30', 'name' => 'OnePlus Nord N30', 'image' => 'assets/models/apple/oneplus-nord-n30-5g.jpg'], // Changed to local path
        ['id' => 'oneplus-pad', 'name' => 'OnePlus Pad', 'image' => 'assets/models/apple/oneplus-pad.jpg'] // Changed to local path
    ],
    'google' => [
        ['id' => 'pixel-8-pro', 'name' => 'Pixel 8 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-8-pro.jpg'],
        ['id' => 'pixel-8', 'name' => 'Pixel 8', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-8.jpg'],
        ['id' => 'pixel-7a', 'name' => 'Pixel 7a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-7a.jpg'],
        ['id' => 'pixel-7-pro', 'name' => 'Pixel 7 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel7-pro-new.jpg'],
        ['id' => 'pixel-7', 'name' => 'Pixel 7', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel7-new.jpg'],
        ['id' => 'pixel-6a', 'name' => 'Pixel 6a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-6a.jpg'],
        ['id' => 'pixel-6-pro', 'name' => 'Pixel 6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-6-pro.jpg'],
        ['id' => 'pixel-6', 'name' => 'Pixel 6', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-6.jpg']
    ],
    'realme' => [
        ['id' => 'realme-11-pro-plus', 'name' => 'Realme 11 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11-pro-plus.jpg'],
        ['id' => 'realme-11-pro', 'name' => 'Realme 11 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11-pro.jpg'],
        ['id' => 'realme-11', 'name' => 'Realme 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11.jpg'],
        ['id' => 'realme-10-pro-plus', 'name' => 'Realme 10 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10-pro-plus.jpg'],
        ['id' => 'realme-10-pro', 'name' => 'Realme 10 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10-pro.jpg'],
        ['id' => 'realme-10', 'name' => 'Realme 10', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10.jpg'],
        ['id' => 'realme-gt-5-pro', 'name' => 'Realme GT 5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-gt5-pro.jpg'],
        ['id' => 'realme-gt-5', 'name' => 'Realme GT 5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-gt5.jpg']
    ],
    'motorola' => [
        ['id' => 'moto-edge-40-pro', 'name' => 'Moto Edge 40 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-edge-40-pro.jpg'],
        ['id' => 'moto-edge-40', 'name' => 'Moto Edge 40', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-edge-40.jpg'],
        ['id' => 'moto-g84', 'name' => 'Moto G84', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g84-5g.jpg'],
        ['id' => 'moto-g73', 'name' => 'Moto G73', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g73-5g.jpg'],
        ['id' => 'moto-g54', 'name' => 'Moto G54', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g54-5g.jpg'],
        ['id' => 'moto-g53', 'name' => 'Moto G53', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g53-5g.jpg'],
        ['id' => 'razr-40-ultra', 'name' => 'Razr 40 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-razr-40-ultra.jpg'],
        ['id' => 'razr-40', 'name' => 'Razr 40', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-razr-40.jpg']
    ],
    'iqoo' => [
        ['id' => 'iqoo-12-pro', 'name' => 'iQOO 12 Pro', 'image' => 'assets/models/iqoo/iqoo-12-pro.jpg'], // Changed to local path
        ['id' => 'iqoo-12', 'name' => 'iQOO 12', 'image' => 'assets/models/iqoo/iqoo-12.jpg'], // Changed to local path
        ['id' => 'iqoo-11', 'name' => 'iQOO 11', 'image' => 'assets/models/iqoo/iqoo-11.jpg'], // Changed to local path
        ['id' => 'iqoo-neo-7', 'name' => 'iQOO Neo 7', 'image' => 'assets/models/iqoo/iqoo-neo7.jpg'], // Changed to local path
        ['id' => 'iqoo-z7', 'name' => 'iQOO Z7', 'image' => 'assets/models/iqoo/iqoo-z7.jpg'], // Changed to local path
        ['id' => 'iqoo-z7-pro', 'name' => 'iQOO Z7 Pro', 'image' => 'assets/models/iqoo/iqoo-z7-pro.jpg'], // Changed to local path
        ['id' => 'iqoo-z8', 'name' => 'iQOO Z8', 'image' => 'assets/models/iqoo/iqoo-z8.jpg'] // Changed to local path
    ],
    'poco' => [
        ['id' => 'poco-f5-pro', 'name' => 'Poco F5 Pro', 'image' => 'assets/models/poco/xiaomi-poco-f5-pro.jpg'], // Changed to local path
        ['id' => 'poco-f5', 'name' => 'Poco F5', 'image' => 'assets/models/poco/xiaomi-poco-f5.jpg'], // Changed to local path
        ['id' => 'poco-x5-pro', 'name' => 'Poco X5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-x5-pro-5g.jpg'],
        ['id' => 'poco-x5', 'name' => 'Poco X5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-x5-5g.jpg'],
        ['id' => 'poco-m6-pro', 'name' => 'Poco M6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-m6-pro.jpg'],
        ['id' => 'poco-c65', 'name' => 'Poco C65', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-c65.jpg']
    ],
    'tecno' => [
        ['id' => 'tecno-phantom-v-fold', 'name' => 'Tecno Phantom V Fold', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-v-fold.jpg'],
        ['id' => 'tecno-phantom-x2-pro', 'name' => 'Tecno Phantom X2 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-x2-pro.jpg'],
        ['id' => 'tecno-phantom-x2', 'name' => 'Tecno Phantom X2', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-x2.jpg'],
        ['id' => 'tecno-camon-20-premier', 'name' => 'Tecno Camon 20 Premier', 'image' => 'assets/models/tecno/tecno-camon-20-premier-5g.jpg'], // Changed to local path
        ['id' => 'tecno-camon-20-pro', 'name' => 'Tecno Camon 20 Pro', 'image' => 'assets/models/tecno/tecno-camon-20-pro.jpg'], // Changed to local path
        ['id' => 'tecno-camon-20', 'name' => 'Tecno Camon 20', 'image' => 'assets/models/tecno/tecno-camon-20.jpg'] // Changed to local path
    ],
    'nothing' => [
        ['id' => 'nothing-phone-2', 'name' => 'Nothing Phone (2)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone2.jpg'],
        ['id' => 'nothing-phone-1', 'name' => 'Nothing Phone (1)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone-1.jpg'],
        ['id' => 'nothing-phone-2a', 'name' => 'Nothing Phone (2a)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone-2a.jpg']
    ],
    'nokia' => [
        ['id' => 'nokia-g42', 'name' => 'Nokia G42', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-g42-5g.jpg'],
        ['id' => 'nokia-g22', 'name' => 'Nokia G22', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-g22.jpg'],
        ['id' => 'nokia-c32', 'name' => 'Nokia C32', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c32.jpg'],
        ['id' => 'nokia-c22', 'name' => 'Nokia C22', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c22.jpg'],
        ['id' => 'nokia-c12', 'name' => 'Nokia C12', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c12.jpg']
    ],
    'honor' => [
        ['id' => 'honor-magic-5-pro', 'name' => 'Honor Magic5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-magic5-pro.jpg'],
        ['id' => 'honor-magic-5', 'name' => 'Honor Magic5', 'image' => 'assets/models/honor/honor-magic5.jpg'], // Changed to local path
        ['id' => 'honor-magic-vs', 'name' => 'Honor Magic Vs', 'image' => 'assets/models/honor/honor-magic-vs.jpg'], // Changed to local path
        ['id' => 'honor-90', 'name' => 'Honor 90', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-90.jpg'],
        ['id' => 'honor-90-lite', 'name' => 'Honor 90 Lite', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-90-lite.jpg'],
        ['id' => 'honor-x9a', 'name' => 'Honor X9a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-x9a.jpg']
    ],
    // Add more brands as needed
];

// Get models for the selected brand
$brandModels = isset($models[$brand]) ? $models[$brand] : [];

// Get brand display name (capitalize first letter)
$brandDisplayName = ucfirst($brand);

// Special cases for brand names
$brandNameMap = [
    'ipad' => 'iPad',
    'iwatch' => 'Apple Watch',
    'macbook' => 'MacBook',
    'iqoo' => 'iQOO',
    'oneplus' => 'OnePlus',
    'nothing' => 'Nothing',
    'poco' => 'POCO',
    'tecno' => 'TECNO',
    'nokia' => 'Nokia',
    'honor' => 'HONOR'
];

if (isset($brandNameMap[$brand])) {
    $brandDisplayName = $brandNameMap[$brand];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $brandDisplayName ?> Models | Mobile Repair Services</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="main-nav">
            <div class="logo">
                <a href="index.php">
                    <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img">
                    <span>Mobile Repair</span>
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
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
        <section class="model-selection">
            <div class="container">
                <div class="selection-header">
                    <h1>Select Model</h1>
                    <div class="breadcrumb">
                        <a href="index.php">Home</a> &gt; 
                        <a href="brand-selection.php">Repair</a> &gt; 
                        <span><?= $brandDisplayName ?></span>
                    </div>
                </div>
                
                <div class="search-box">
                    <input type="text" id="modelSearch" placeholder="Search Model">
                    <button type="button"><img src="assets/search.svg" alt="Search"></button>
                </div>
                
                <?php if (empty($brandModels)): ?>
                    <div class="no-models">
                        <p>No models found for <?= $brandDisplayName ?>. Please select another brand or contact support.</p>
                        <a href="brand-selection.php" class="btn-primary">Back to Brands</a>
                    </div>
                <?php else: ?>
                    <div class="model-grid">
                        <?php foreach ($brandModels as $model): ?>
                            <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $model['id'] ?>" class="model-card">
                                <div class="model-image">
                                    <img src="<?= $model['image'] ?>" alt="<?= $model['name'] ?>">
                                </div>
                                <div class="model-name"><?= $model['name'] ?></div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="contact-support">
                    <p>Can't find your model? <a href="#">Contact Support</a></p>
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

    <script>
        // Simple search functionality
        document.getElementById('modelSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const modelCards = document.querySelectorAll('.model-card');
            
            modelCards.forEach(card => {
                const modelName = card.querySelector('.model-name').textContent.toLowerCase();
                if (modelName.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>