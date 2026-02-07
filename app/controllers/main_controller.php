<?php

include_once './app/models/category_model.php';

function main_page () {
    $lang = $_SESSION['lang'] ?? 'az';
    $categories = list_categories_query($lang);
    view('web/index.php', [
        'categories' => $categories,
        'lang' => $lang
    ]);
}

function main_list_posts () {
    $lang = $_SESSION['lang'] ?? 'az';
    $categories = list_categories_query($lang);
    $category_id = $_GET['category_id'];
    $posts = list_posts_by_category_query($category_id);
    view('web/posts.php', [
        'categories' => $categories,
        'posts' => $posts,
        'lang' => $lang
    ]);
}

function main_read_post () {
    $lang = $_SESSION['lang'] ?? 'az';
    $categories = list_categories_query($lang);
    $post_id = $_GET['post_id'];
    $post = get_post_query($post_id, $lang);
    view('web/post.php',[
        'categories' => $categories,
        'post' => $post,
        'lang' => $lang
    ]);
}