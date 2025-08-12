<h2>Register</h2>
<form method="post" action="<?php echo base_url('register/add_user'); ?>">
    Full Name<input type="text" name="fullname" placeholder="Full Name" required>
    Email<input type="email" name="email" placeholder="Email" required>
    Phone<input type="text" name="phone" placeholder="Phone Number" required>
    Place<input type="text" name="place" placeholder="Place" required>
    
    <label for="qualification">Qualification:</label>
    <select name="qualification" required>
        <option value="">Select Qualification</option>
        <option value="Bachelor">Bachelor</option>
        <option value="Master">Master</option>
    </select>
    
    <label for="program">Program:</label>
    <select name="program" required>
        <option value="">Select Program</option>
        <option value="MCA">MCA</option>
        <option value="MBA">MBA</option>
    </select>
    
    <input type="password" name="password" placeholder="Password" required minlength="8">
    <input type="submit" value="Register">
</form>
