<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
</head>

<body>
    <h1>User List</h1>
    <p>This is a simple user list page.</p>
    <pre>
    <?php
    // print_r($data['users']);
    ?>
    <a href="<?php echo base_url('user/create'); ?>">Create User</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Password</th>
            <th>Created At</th>
            <th>Updated At</th>
        </tr>
        <?php foreach ($data['users'] as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['nama']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <!-- <td><?php echo $user['password']; ?></td> -->
                                    <td><?php echo $user['created_at']; ?></td>
                                    <td><?php echo $user['updated_at']; ?></td>
                                    <td>
                                        <a href="<?php echo base_url('user/edit/' . $user['id']); ?>">Edit</a>
                                        <a href="<?php echo base_url('user/delete/' . $user['id']); ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                    </td>
                                </tr>
        <?php endforeach; ?>
    </table>
    </pre>
</body>

</body>

</html>