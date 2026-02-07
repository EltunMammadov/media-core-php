<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
</head>
<body>
    <h1><?= $title ?></h1>
    <form action="/admin/categories/store" method="POST">
        <input type="text" name="title[az]" placeholder="az dilinde taytl">
        <input type="text" name="title[en]" placeholder="en dilinde taytl">
        <button>Share</button>
    </form>
</body>
</html>