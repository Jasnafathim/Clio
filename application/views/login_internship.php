<!DOCTYPE html>
<html>
<head>    
    <title>Login</title>
    <style>
        table {
            width: 30%;
            margin: auto;
            border-collapse: collapse;
        }
        td {
            padding: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            
        }
    </style>
</head>
<body>
    <h1 style="text-align: center;">Login</h1>

    <?php if (isset($error)) { ?>
        <p style="color: red; text-align: center;"><?= $error; ?></p>
    <?php } ?>

    <form action="http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/Login_internship/authenticate" method="post">
        <table>
            <tr>
                <td><input type="text" name="full_name" placeholder="Full Name" required></td>
            </tr>
            <tr>
                <td><input type="email" name="email" placeholder="Email" required></td>
            </tr>
            <tr>
                <td><button type="submit">Login</button></td>
            </tr>
        </table>
    </form>
</body>
</html>
