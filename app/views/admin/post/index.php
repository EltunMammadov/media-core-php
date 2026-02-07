<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
</head>
<body>
    <h1>Postlar</h1>
    <a href="/admin/posts/create">Yeni post</a>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>#</th>
                <th>Category</th>
                <th>Moderator</th>
                <th>Image</th>
                <th>Status</th>
                <th>Title</th>
                <th>Created_AT</th>
                <th>Updated_AT</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['category'] ?></td>
                <td>user</td>
                <td><img src="/assets/uploads/<?=$row['image'] ?>" style="height: 30px;" alt=""></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['title'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td><?= $row['updated_at'] ?? 'no yenileme' ?></td>
                <td>
                    <a href="/admin/posts/edit?id=<?= $row['id'] ?>">Edit</a>
                    <a href="/admin/posts/delete?id=<?= $row['id'] ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

