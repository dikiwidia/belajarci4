<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>

<body>
    <h1>Edit User</h1>
    <form action="/user/update/<?php echo $data['user']['id']; ?>" method="post">
        <label for="nama">Nama:</label>
        <input type="text" name="nama" id="nama" value="<?php echo $data['user']['nama']; ?>" required>
        <br>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?php echo $data['user']['email']; ?>" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" value="<?php echo $data['user']['password']; ?>" required>
        <br>
        <button type="submit">Update</button>
    </form>
</body>

</html>