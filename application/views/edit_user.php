<div id="content" style="width: 1000px; min-height: 100%; margin: 0; padding: 20px;">
    <h2>Edit User</h2>
    <form method="post" action="<?php echo base_url('UserController/update'); ?>">
        <input type="hidden" name="id" value="<?php echo $user->id; ?>">
        
        <label for="fullname">Full Name:</label>
        <input type="text" name="fullname" value="<?php echo $user->fullname; ?>" required><br/>
        
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $user->email; ?>" required><br/>
        
        <label for="phone">Phone Number:</label>
        <input type="text" name="phone" value="<?php echo $user->phone; ?>" required><br/>
        
        <label for="place">Place:</label>
        <input type="text" name="place" value="<?php echo $user->place; ?>" required><br/>
        
        <label for="qualification">Qualification:</label>
        <select name="qualification" required>
            <option value="Bachelor's" <?php echo ($user->qualification == "Bachelor's") ? 'selected' : ''; ?>>Bachelor's</option>
            <option value="Master's" <?php echo ($user->qualification == "Master's") ? 'selected' : ''; ?>>Master's</option>
        </select><br/>
        
        <label for="program">Program:</label>
        <select name="program" required>
            <option value="B.Tech" <?php echo ($user->program == "B.Tech") ? 'selected' : ''; ?>>B.Tech</option>
            <option value="M.Tech" <?php echo ($user->program == "M.Tech") ? 'selected' : ''; ?>>M.Tech</option>
        </select><br/>
        
        <input type="submit" value="Update">
    </form>
</div>
