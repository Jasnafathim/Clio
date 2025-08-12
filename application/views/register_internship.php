<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        table {
            width: 50%;
            margin: auto;
            border-collapse: collapse;
        }
        td {
            padding: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Registration Form</h2>
    <form action="<?= base_url('register_internship/register'); ?>" method="post">
        <table>
            <tr>
                <td><label for="full_name">Full Name:</label></td>
                <td><input type="text" name="full_name" required></td>
            </tr>
            <tr>
                <td><label for="email">Email:</label></td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td><label for="phone">Phone:</label></td>
                <td><input type="text" name="phone" required></td>
            </tr>
            <tr>
                <td><label for="place">Place:</label></td>
                <td><input type="text" name="place" required></td>
            </tr>
            <tr>
                <td><label for="qualification">Qualification:</label></td>
                <td>
                    <select name="qualification" required>
                        <option value="Diploma">Diploma</option>
                        <option value="Bachelors">Bachelors</option>
                        <option value="Masters">Masters</option>
                        <option value="PhD">PhD</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="program">Program:</label></td>
                <td>
                    <select name="program" required>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Technology">Information Technology</option>
                        <option value="Others">Others</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" value="Register">
                </td>
            </tr>
        </table>
    </form>

    <?php if (isset($error)) { echo '<p style="color:red; text-align: center;">'.$error.'</p>'; } ?>
</body>
</html>
