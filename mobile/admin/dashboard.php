<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle repair status updates
if (isset($_POST['update_status'])) {
    $repair_id = $_POST['repair_id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE repair_requests SET status = ? WHERE id = ?");
    $stmt->execute([$status, $repair_id]);
}

// Fetch all repair requests
$stmt = $conn->query("SELECT r.*, u.name as user_name, u.phone as user_phone FROM repair_requests r 
                     LEFT JOIN users u ON r.user_id = u.id 
                     ORDER BY r.created_at DESC");
$repairs = $stmt->fetchAll();

// Add statistics queries
$totalRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests")->fetchColumn();
$pendingRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'pending'")->fetchColumn();
$completedRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'completed'")->fetchColumn();
$inProgressRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'in_progress'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mobile Repair Services</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-dashboard">
        <header class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <nav>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="customers.php">Customers</a>
                <a href="analytics.php">Analytics</a>
                <a href="inventory.php">Inventory</a>
                <a href="../index.php">View Site</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <section class="dashboard-stats">
                <div class="stat-card">
                    <h3>Total Repairs</h3>
                    <p class="stat-number"><?= $totalRepairs ?></p>
                </div>
                <div class="stat-card">
                    <h3>Pending</h3>
                    <p class="stat-number"><?= $pendingRepairs ?></p>
                </div>
                <div class="stat-card">
                    <h3>In Progress</h3>
                    <p class="stat-number"><?= $inProgressRepairs ?></p>
                </div>
                <div class="stat-card">
                    <h3>Completed</h3>
                    <p class="stat-number"><?= $completedRepairs ?></p>
                </div>
            </section>
            
            <section class="repair-requests">
                <div class="table-controls">
                    <h2>Repair Requests</h2>
                    <div class="filters">
                        <form method="GET" class="filter-form">
                            <div class="form-group">
                                <input type="text" name="search" placeholder="Search by name, device..." 
                                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            </div>
                            <div class="form-group">
                                <select name="status">
                                    <option value="">All Statuses</option>
                                    <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="approved" <?= (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : '' ?>>Approved</option>
                                    <option value="in_progress" <?= (isset($_GET['status']) && $_GET['status'] == 'in_progress') ? 'selected' : '' ?>>In Progress</option>
                                    <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-filter">Filter</button>
                            <a href="dashboard.php" class="btn-reset">Reset</a>
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Device</th>
                                <th>Issue</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($repairs as $repair): ?>
                            <tr>
                                <td>#<?= $repair['id'] ?></td>
                                <td>
                                    <?= htmlspecialchars($repair['user_name']) ?><br>
                                    <small><?= htmlspecialchars($repair['user_phone']) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($repair['brand']) ?><br>
                                    <small><?= htmlspecialchars($repair['model']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($repair['issue']) ?></td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="repair_id" value="<?= $repair['id'] ?>">
                                        <select name="status" onchange="this.form.submit()" class="status-select <?= $repair['status'] ?>">
                                            <option value="pending" <?= $repair['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="approved" <?= $repair['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                            <option value="in_progress" <?= $repair['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                            <option value="completed" <?= $repair['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= $repair['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><?= date('M d, Y', strtotime($repair['created_at'])) ?></td>
                                <td>
                                    <a href="view_repair.php?id=<?= $repair['id'] ?>" class="btn-view">View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
<!-- Add inside the table-controls div -->
<div class="export-controls">
    <a href="export.php" class="btn-export">Export to CSV</a>
</div>