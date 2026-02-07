<nav>
    <ul>
        <li>
            <a href="/"><?= translate($lang, 'homepage') ?></a>
        </li>
        <?php foreach($categories as $cat) : ?>
        <li>
            <a href="/posts?category_id=<?= $cat['id'] ?>"><?= $cat['title'] ?></a>
        </li>
        <?php endforeach; ?>
    </ul>
</nav>