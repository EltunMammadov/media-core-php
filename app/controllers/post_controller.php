<?php

include_once './app/models/post_model.php';
include_once './app/models/post_entry_model.php';
include_once './app/models/category_model.php';

function list_posts()
{
    $rows = list_posts_query();
    print_r($rows);
    view('admin/post/index.php', [
        'title' => 'Postlar',
        'rows' => $rows
    ]);
}

function create_post()
{
    $categories = list_categories_query();
    view('admin/post/create.php', [
        'title' => 'Yeni post',
        'categories' => $categories
    ]);
}

function store_post()
{
    $post_payload = [
        'category_id' => $_POST['category_id'],
        'can_write_comment' => $_POST['can_write_comment'] ? true : false,
        'published_at' => $_POST['published_at'] ?? null,
        'image' => null,
        'user_id' => $_SESSION['user']['id'],
        'status' => $_POST['status']
    ];

    $image = $_FILES['image'];
    $tmp_name = $image['tmp_name'];
    $type = $image['type'];
    $name = $image['name'];

    if (!in_array($type, ALLOWED_MIME_TYPES)) {
        echo "Fayl tipi uygun deyil";
        header("refresh: 2; url=/admin/posts/create");
        exit;
    }

    $post_payload['image'] = $name;

    $post_id = create_post_query($post_payload);

    if (!$post_id) {
        echo "xeta bas verdi";
        header('refresh: 2; url=/admin/posts/create');
        exit;
    }

    move_uploaded_file($tmp_name, UPLOAD_DIR . $name);

    $post_entry = create_post_entry_query($post_id, $_POST);

    if ($post_entry) {
        echo "nehayet!!!!";
        header('refresh: 1; url=/admin/posts');
        exit;
    } else {
        echo "yaziriq ki, sorgunuz ugursuzdur!!!";
        header('refresh: 1; url=/admin/posts/create');
        exit;
    }
}

function edit_post()
{
    $id = $_GET['id'];
    $row = get_initial_query($id);
    $categories = list_categories_query();
    view('admin/post/edit.php', [
        'categories' => $categories,
        'row' => $row
    ]);
}

function update_post()
{
    $id = $_GET['id'];
    $image = $_FILES['image'];
    list($name, $full_path, $type, $tmp_name, $error, $size) = array_values($image);
    $image_name = null;

    if (!empty($name)) {
        move_uploaded_file($tmp_name, UPLOAD_DIR . $name);
        $image_name = $name;
    }
    
    $update = update_post_query(
        $id,
        $_POST['category_id'],
        isset($_POST['can_write_comment']) ? 1: 0,
        $_POST['status'],
        $image_name
    );

    if ($update) {
        update_post_entry_query($id, $_POST['title'], $_POST['description'], $_POST['content'], $_POST['keywords']);
        echo "ugurla yenilendi";
        header('refresh:2; url=/admin/posts');
        exit;
    } else {
        echo "xeta bas verdi!!!";
        header('refresh:2; url=/admin/posts');
        exit;
    }
}

function delete_post()
{
    $id = $_GET['id'];
    $run = delete_post_query($id);

    if ($run) {
        echo "hazir!!";
        header("refresh: 2; url=/admin/posts");
        exit;
    } else {
        echo "xeta!!!";
        header("refresh: 2; url=/admin/posts");
        exit;
    }
}
