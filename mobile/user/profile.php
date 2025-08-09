<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user profile
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $updates = [];
    $params = [];
    
    // Handle avatar upload
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        // Verify file extension
        if (in_array(strtolower($filetype), $allowed)) {
            // Create unique filename
            $newname = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $filetype;
            $target = '../assets/avatars/' . $newname;
            
            // Upload file
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target)) {
                $updates[] = "avatar = ?";
                $params[] = $newname;
                
                // Delete old avatar if it's not the default
                if ($user['avatar'] != 'default.jpg' && file_exists('../assets/avatars/' . $user['avatar'])) {
                    unlink('../assets/avatars/' . $user['avatar']);
                }
            } else {
                $error = "Failed to upload image";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG and GIF are allowed";
        }
    }
    
    // Validate email if changed
    if ($email !== $user['email']) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->execute([$email, $_SESSION['user_id']]);
        if ($check->fetch()) {
            $error = "Email already in use";
        } else {
            $updates[] = "email = ?";
            $params[] = $email;
        }
    }
    
    // Add name and phone to updates
    $updates[] = "name = ?";
    $params[] = $name;
    $updates[] = "phone = ?";
    $params[] = $phone;
    
    // Handle password update if provided
    if ($current_password && $new_password) {
        if (!password_verify($current_password, $user['password'])) {
            $error = "Current password is incorrect";
        } elseif ($new_password !== $confirm_password) {
            $error = "New passwords do not match";
        } else {
            $updates[] = "password = ?";
            $params[] = password_hash($new_password, PASSWORD_DEFAULT);
        }
    }
    
    // Update profile if no errors
    if (!isset($error) && !empty($updates)) {
        $params[] = $_SESSION['user_id'];
        $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
        try {
            $stmt = $conn->prepare($sql);
            if ($stmt->execute($params)) {
                $_SESSION['message'] = "Profile updated successfully";
                $_SESSION['message_type'] = "success";
                header("Location: profile.php");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Failed to update profile";
            error_log($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Mobile Repair Services</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="user-dashboard">
        <header class="dashboard-header">
            <h1>Edit Profile</h1>
            <nav>
                <a href="dashboard.php">← Back to Dashboard</a>
                <a href="../index.php">Home</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <div class="profile-edit-card">
                <?php if (isset($error)): ?>
                    <div class="error-message"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="<?= $_SESSION['message_type'] ?>-message">
                        <?= htmlspecialchars($_SESSION['message']) ?>
                        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="profile-form" enctype="multipart/form-data">
                    <div class="avatar-upload">
                        <div class="avatar-preview">
                            <img src="../assets/avatars/<?= htmlspecialchars($user['avatar'] ?? 'default.jpg') ?>" alt="Profile Picture" id="avatar-preview">
                        </div>
                        <div class="avatar-edit">
                            <label for="avatar">Change Profile Picture</label>
                            <input type="file" id="avatar" name="avatar" accept=".jpg, .jpeg, .png, .gif" onchange="previewImage(this)">
                            <p class="form-hint">Max size: 2MB. Allowed formats: JPG, PNG, GIF</p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
                    </div>
                    
                    <div class="password-section">
                        <h3>Change Password</h3>
                        <p class="form-hint">Leave blank to keep current password</p>
                        
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password">
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Save Changes</button>
                        <a href="dashboard.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>