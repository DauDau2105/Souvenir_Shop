<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication-login.php');
    exit();
}
include 'header.php';
include 'config/database.php';

// Get current user info
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT name, email, phone, address FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Processing information updates
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    if ($name === '') {
        $error = 'Please enter your name.';
    } else {
        $stmt = $conn->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?');
        if ($stmt->execute([$name, $phone, $address, $user_id])) {
            $_SESSION['user_name'] = $name;
            $success = 'Profile updated successfully!';
            // Refresh user info
            $user['name'] = $name;
            $user['phone'] = $phone;
            $user['address'] = $address;
        } else {
            $error = 'An error occurred, please try again.';
        }
    }
}
?>
<div class="container py-5">
    <h3 class="mb-4">Edit Profile</h3>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
        </div>
        <button type="submit" class="btn btn-dark">Save Changes</button>
        <a href="account-profile.php" class="btn btn-outline-secondary ms-2">Back to Profile</a>
    </form>
</div>
<?php include 'footer.php'; ?>
