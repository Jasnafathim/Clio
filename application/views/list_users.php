<h2>User List</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Place</th>
            <th>Qualification</th>
            <th>Program</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user->id; ?></td>
            <td><?= $user->fullname; ?></td>
            <td><?= $user->email; ?></td>
            <td><?= $user->phone; ?></td>
            <td><?= $user->place; ?></td>
            <td><?= $user->qualification; ?></td>
            <td><?= $user->program; ?></td>
            <td>
                <a href="<?= base_url('register/edit/'.$user->id); ?>">Edit</a> |
                <a href="<?= base_url('register/delete/'.$user->id); ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
