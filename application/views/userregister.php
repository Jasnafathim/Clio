<div id="content" style="width: 1000px; min-height: 100%; margin: 0; padding: 20px;">
    <h2>Register</h2>
    <form method="post" action="<?php echo base_url('UserController/do_register'); ?>" id="registerForm">
        <label for="fullname">Full Name:</label>
        <input type="text" name="fullname" required><br/>
        
        <label for="email">Email:</label>
        <input type="email" name="email" required><br/>
        
        <label for="phone">Phone Number:</label>
        <input type="text" name="phone" required><br/>
        
        <label for="place">Place:</label>
        <input type="text" name="place" required><br/>
        
        <label for="qualification">Qualification:</label>
        <select name="qualification" required>
            <option value="">Select Qualification</option>
            <option value="Bachelor's">Bachelor's</option>
            <option value="Master's">Master's</option>
        </select><br/>
        
        <label for="program">Program:</label>
        <select name="program" required>
            <option value="">Select Program</option>
            <option value="B.Tech">B.Tech</option>
            <option value="M.Tech">M.Tech</option>
        </select><br/>

        <label for="password">Password:</label>
        <input type="password" name="password" required><br/>
        
        <input type="submit" value="Register">
    </form>
</div>

<script>
    // Client-side validation can be added here if needed
</script>
