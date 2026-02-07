<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?= $title ?></h1>
    <a href="/admin/categories/create">Yeni kateqoriya yarat</a>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Created At</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item) : ?>
            <tr>
                <td><?=$item['id']?></td>
                <td><?=$item['title']?></td>
                <td><?=$item['created_at']?></td>
                <td>
                    <a href="/admin/categories/edit?id=<?= $item['id'] ?>">Edit</a>
                </td>
                <td>
                    <a href="/admin/categories/delete?id=<?= $item['id'] ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>