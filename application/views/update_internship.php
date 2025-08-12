<!DOCTYPE html>
<html >
<head>
    <title>Edit Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            max-width: 400px;
        }
        input {
            margin-bottom: 10px;
            padding: 10px;
            font-size: 16px;
        }
        button {
            padding: 10px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Edit Profile</h2>
<form method="post" action="<?php echo base_url('Login_internship/update_profile'); ?>">
    <input type="hidden" name="id" value="<?php echo $user->Id; ?>"> <!-- Hidden field for user ID -->
    <input type="text" name="fullname" placeholder="Full Name" value="<?php echo $user->fullname; ?>" required>
    <input type="email" name="email" placeholder="Email" value="<?php echo $user->email; ?>" required>
    
    <input type="submit" value="Update">
</form>

<form method="post" action="<?php echo base_url('Login_internship/delete_user/' . $user->Id); ?>" style="margin-top: 10px;">
    <input type="submit" value="Delete" onclick="return confirm('Are you sure you want to delete your account?');">
</form>


</body>
</html>
