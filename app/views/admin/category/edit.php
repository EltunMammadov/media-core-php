<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
</head>
<body>
    <h1><?= $title ?></h1>
    <form action="/admin/categories/update?id=<?= $item['id'] ?>" method="POST">
        <input type="text" name="title[az]" value="<?= $item['title']['az'] ?>" />
        <input type="text" name="title[en]" value="<?= $item['title']['en'] ?>" />
        <button>Save</button>
    </form>
</body>
</html>