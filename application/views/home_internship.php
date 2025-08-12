<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Navigation Bar Styles */
        .navbar {
            display: flex;
            justify-content: flex-end; /* Align items to the right */
            background-color: #333;
            padding: 10px;
            position: relative;
            z-index: 10; /* Ensure navbar is on top of the image */
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            margin-left: 20px; /* Space between nav items */
        }

        .navbar img {
            position: absolute;
            left: 20px; /* Logo on the left side */
            width: 50px; /* Adjust logo size */
            height: auto;
        }

        /* Body Styles */
        .hero {
            position: relative;
            height: 100vh; /* Full height of the viewport */
            overflow: hidden;
        }

        .hero img {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            object-fit: cover; /* Cover the entire area */
            transform: translate(-50%, -50%); /* Center the image */
        }

        .hero-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 24px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6); /* Add text shadow for better visibility */
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <img src="https://static.vecteezy.com/system/resources/previews/000/505/670/original/male-student-icon-design-vector.jpg" alt="Logo"> <!-- Logo -->
        
        <a href="#">Home</a>
        <a href="home_internship/internship">Internship</a>
        <a href="home_internship/about">About Us</a>
        <a href="home_internship/contact">Contact Us</a>
        <a href="home_internship/register">Register</a>
        <a href="<?php echo base_url('Login_internship'); ?>">Login</a>



    </div>

    <!-- Hero Section with Image -->
    <div class="hero">
        <img src="https://professionalwritingservices.in/wp-content/uploads/2022/06/pws-Internship-img2.jpg" alt="Hero Image"> <!-- Background Image -->
        <div class="hero-text">Welcome to Clio...</div> <!-- Overlay Text -->
    </div>

</body>
</html>
