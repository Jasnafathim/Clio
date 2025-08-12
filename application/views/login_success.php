<!DOCTYPE html>
<html>
<head>
    <title>Login Success</title>
</head>
<body>
    
    <p>Welcome, <?= isset($full_name) ? $full_name : 'Guest'; ?>!</p>

    <!-- Links for editing and deleting user -->
    <a href="http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/login_internship/edit/<?= $user_id; ?>">Edit Profile</a>

    <a href="http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/login_internship/delete/<?= $user_id; ?>" onclick="return confirm('Are you sure you want to delete your account?');">Delete Account</a>

    <br>
    <a href="http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/home_internship">Go to Home</a>
</body>
</html>
