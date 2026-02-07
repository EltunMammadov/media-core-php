<div>
    <img src="/assets/uploads/<?= $post['image'] ?>" alt="" style="height: 80px;" />
    <a href="/read?post_id=<?= $post['id'] ?>"><?= $post['title'] ?></a>
    <p>
        <?= $post['description'] ?>
    </p>
</div>