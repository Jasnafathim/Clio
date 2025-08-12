<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Profile</title>
</head>
<body>
    <h1>Edit Profile</h1>
    <form action="http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/login_internship/update_profile/<?= $user->id; ?>" method="post">

        <label for="full_name">Full Name:</label>
        <input type="text" name="full_name" value="<?= $user->full_name; ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?= $user->email; ?>" required><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" value="<?= $user->phone; ?>" required><br>

        <label for="place">Place:</label>
        <input type="text" name="place" value="<?= $user->place; ?>" required><br>

        <label for="qualification">Qualification:</label>
        <input type="text" name="qualification" value="<?= $user->qualification; ?>" required><br>

        <label for="program">Program:</label>
        <input type="text" name="program" value="<?= $user->program; ?>" required><br>

        <button type="submit">Update Profile</button>
    </form>
    
    <br>
    <a href="http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/'login_internship/success'); ?>">Cancel</a>
</body>
</html>
