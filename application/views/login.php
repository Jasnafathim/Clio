<div id="content" style="width: 1000px; min-height: 100%; margin: 0; padding: 20px;">
    <h2>Login</h2>
    <form method="post" action="<?php echo base_url('UserController/do_login'); ?>">
        <label for="email">Email:</label>
        <input type="email" name="email" required><br/>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required><br/>
        
        <input type="submit" value="Login">
    </form>
</div>
