<html lang="en">
<?php include_once './app/views/web/layouts/head.php'; ?>

<body>
    <?php include_once './app/views/web/layouts/header.php'; ?>
    <?php include_once './app/views/web/layouts/nav.php'; ?>
    <main>
    <h1><?= $post['title'] ?></h1>
    <img src="/assets/uploads/<?= $post['image'] ?>" alt="" style="height: 100px;"/>
    <p><?= $post['description'] ?></p>
    <p><?= $post['content'] ?></p>
    </main>
    <?php include_once './app/views/web/layouts/footer.php'; ?>
</body>
</html>