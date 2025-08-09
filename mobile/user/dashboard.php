<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user's repair requests with filters
$query = "SELECT * FROM repair_requests WHERE user_id = ?";
$params = [$_SESSION['user_id']];

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $query .= " AND status = ?";
    $params[] = $_GET['status'];
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $query .= " AND (brand LIKE ? OR model LIKE ?)";
    $params[] = $search;
    $params[] = $search;
}

$query .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$repairs = $stmt->fetchAll();

// Fetch user profile
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Add after fetching user profile

// Get repair statistics
$totalRepairs = count($repairs);
$completedRepairs = 0;
$pendingRepairs = 0;
$inProgressRepairs = 0;

foreach ($repairs as $repair) {
    if ($repair['status'] == 'completed') {
        $completedRepairs++;
    } elseif ($repair['status'] == 'pending') {
        $pendingRepairs++;
    } elseif ($repair['status'] == 'in_progress') {
        $inProgressRepairs++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Mobile Repair Services</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="user-dashboard">
        <header class="dashboard-header">
            <h1>My Dashboard</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="profile.php">My Profile</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <section class="user-info">
                <!-- Inside the profile-card div -->
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <img src="../assets/avatars/<?= htmlspecialchars($user['avatar'] ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($user['name']) ?>">
                        </div>
                        <div class="profile-info">
                            <h2>Welcome, <?= htmlspecialchars($user['name']) ?></h2>
                            <p>Email: <?= htmlspecialchars($user['email']) ?></p>
                            <p>Phone: <?= htmlspecialchars($user['phone']) ?></p>
                            <a href="profile.php" class="btn-edit">Edit Profile</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="repair-history">
                <div class="section-header">
                    <h2>My Repair Requests</h2>
                    <a href="../index.php#booking" class="btn-primary">New Repair Request</a>
                </div>
                
                <!-- Add before the repair-grid div -->
                <div class="filter-controls">
                    <form method="GET" class="filter-form">
                        <div class="form-group">
                            <select name="status" onchange="this.form.submit()">
                                <option value="">All Statuses</option>
                                <option value="pending" <?= isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= isset($_GET['status']) && $_GET['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="in_progress" <?= isset($_GET['status']) && $_GET['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="completed" <?= isset($_GET['status']) && $_GET['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= isset($_GET['status']) && $_GET['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="text" name="search" placeholder="Search by brand or model" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>
                        <button type="submit" class="btn-filter">Filter</button>
                        <a href="dashboard.php" class="btn-reset">Reset</a>
                    </form>
                </div>
                <div class="repair-grid">
                    <?php if (empty($repairs)): ?>
                        <p class="no-repairs">No repair requests found. <a href="../index.php#booking">Book a repair now</a></p>
                    <?php else: ?>
                        <?php foreach ($repairs as $repair): ?>
                            <div class="repair-card">
                                <div class="repair-header">
                                    <span class="repair-id">#<?= $repair['id'] ?></span>
                                    <span class="repair-status <?= $repair['status'] ?>"><?= ucfirst($repair['status']) ?></span>
                                </div>
                                <div class="repair-details">
                                    <h3><?= htmlspecialchars($repair['brand']) ?> <?= htmlspecialchars($repair['model']) ?></h3>
                                    <p><strong>Issue:</strong> <?= htmlspecialchars($repair['issue']) ?></p>
                                    <p><strong>Submitted:</strong> <?= date('M d, Y', strtotime($repair['created_at'])) ?></p>
                                </div>
                                <div class="repair-actions">
                                    <a href="view_repair.php?id=<?= $repair['id'] ?>" class="btn-view">View Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
<div class="stats-container">
    <div class="stat-card">
        <h3>Total Repairs</h3>
        <p class="stat-number"><?= $totalRepairs ?></p>
    </div>
    <div class="stat-card">
        <h3>Completed</h3>
        <p class="stat-number"><?= $completedRepairs ?></p>
    </div>
    <div class="stat-card">
        <h3>In Progress</h3>
        <p class="stat-number"><?= $inProgressRepairs ?></p>
    </div>
    <div class="stat-card">
        <h3>Pending</h3>
        <p class="stat-number"><?= $pendingRepairs ?></p>
    </div>
</div>