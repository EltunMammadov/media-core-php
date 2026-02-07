<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Yeni post</h1>
    <form action="/admin/posts/update?id=<?= $row['id'] ?>" method="POST" enctype="multipart/form-data">
        <input type="text" placeholder="Title az" name="title[az]" value="<?= $row['title']['az'] ?>" />
        <input type="text" placeholder="Title en" name="title[en]" value="<?= $row['title']['en'] ?>" />
        <br>
        <select name="category_id">
            <option value="">Kateqoriya</option>
            <?php foreach($categories as $category) : ?>
            <option
                value="<?= $category['id'] ?>"
                <?= $category['id'] == $row['category_id'] ? 'selected' : '' ?>
             ><?= $category['title'] ?></option>
            <?php endforeach; ?>
        </select>
        <br />
        <textarea name="description[az]" placeholder="desc az"><?= $row['description']['az'] ?></textarea>
        <textarea name="description[en]" placeholder="desc en"><?= $row['description']['en'] ?></textarea>
        <br />
        <textarea name="keywords[az]" placeholder="keywords az"><?= $row['keywords']['az'] ?></textarea>
        <textarea name="keywords[en]" placeholder="keywords en"><?= $row['keywords']['en'] ?></textarea>
        <br />
        <textarea name="content[az]" placeholder="content az"><?= $row['content']['az'] ?></textarea>
        <textarea name="content[en]" placeholder="content en"><?= $row['content']['en'] ?></textarea>
        <br />
        <input type="file" name="image" accept="image/*" />
        <br />
        <input type="checkbox" name="can_write_comment" <?= $row['can_write_comment'] ? 'checked' : '' ?> /> serh yazmaq olar
        <br />
        <input type="date" name="published_at" value="<?= $row['published_at'] ?>" />
        <br />
        <select name="status">
            <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>  >Pending</option>
            <option value="accepted" <?= $row['status'] == 'accepted' ? 'selected' : '' ?>>Accepted</option>
            <option value="rejected" <?= $row['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
        </select>
        <button>Share</button>
    </form>
</body>
</html>