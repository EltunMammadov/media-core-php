<html lang="en">
<?php include_once './app/views/web/layouts/head.php'; ?>

<body>
    <?php include_once './app/views/web/layouts/header.php'; ?>
    <?php include_once './app/views/web/layouts/nav.php'; ?>
    <main>
    <?php foreach( $posts as $post) : ?>
        <?php include './app/views/web/components/post_component.php'; ?>
    <?php endforeach; ?>
    </main>
    <?php include_once './app/views/web/layouts/footer.php'; ?>
</body>

</html>