<div id="content" style="width: 1000px; min-height: 100%; margin: 0; padding: 20px;">
    <h2>User List</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Place</th>
            <th>Qualification</th>
            <th>Program</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php foreach($users as $user) { ?>
        <tr>
            <td><?php echo $user->id; ?></td>
            <td><?php echo $user->fullname; ?></td>
            <td><?php echo $user->email; ?></td>
            <td><?php echo $user->phone; ?></td>
            <td><?php echo $user->place; ?></td>
            <td><?php echo $user->qualification; ?></td>
            <td><?php echo $user->program; ?></td>
            <td><a href="<?php echo base_url('UserController/edit/'.$user->id); ?>">Edit</a></td>
            <td><a href="<?php echo base_url('UserController/delete/'.$user->id); ?>">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
