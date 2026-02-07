<?php

function create_post_query(array $data)
{
    global $db;
    $date = date('Y-m-d');
    extract($data);
    $execute = mysqli_query(
        $db,
        "INSERT INTO `posts` (
            `category_id`,
            `user_id`,
            `image`,
            `can_write_comment`,
            `status`,
            `published_at`,
            `created_at`
        ) VALUES(
        $category_id,
        $user_id,
        '$image',
        $can_write_comment,
        '$status',
        '$published_at',
        '$date'
        )"
    );
    if ($execute) {
        return mysqli_insert_id($db);
    } else {
        return false;
    }
}

function update_post_query(
    int $post_id,
    int $category_id,
    int $can_write_comment = 1,
    ?string $status = null,
    ?string $image = null
) {     
    global $db;
    $date = date('Y-m-d');
    return mysqli_query(
        $db,
        "UPDATE posts
            SET updated_at = '$date',".(!is_null($image)?"image='$image',":'').
            "category_id=$category_id,
            can_write_comment=$can_write_comment,
            status='$status'

        WHERE id = $post_id
        "
    );
}

function list_posts_query() {
    global $db;
    $execute = mysqli_query(
        $db,
        "SELECT
            `posts`.`id` AS `post_id`,
            `posts`.`image`,
            `posts`.`status`,
            `posts`.`created_at`,
            `posts`.`updated_at`,
            `category_entries`.`title` AS `category_title`,
            `post_entries`.`title` AS `post_title`
        FROM `posts`
        JOIN `post_entries` ON `posts`.`id` = `post_entries`.`post_id`
        JOIN `categories` ON `posts`.`category_id` = `categories`.`id`
        JOIN `category_entries` ON `categories`.`id` = `category_entries`.`category_id`
        JOIN `users` ON `users`.`id` = `posts`.`user_id`
        WHERE `post_entries`.`lang_key` = 'az' AND `category_entries`.`lang_key` = 'az'
        AND `posts`.`deleted_at` IS NULL
        ORDER BY `posts`.`id` DESC
        "
    );

    $fields = ['id', 'image', 'status', 'created_at', 'updated_at', 'category', 'title'];
    $rows = array_map(function($item) use($fields){
        return array_combine($fields, $item);
    }, mysqli_fetch_all($execute));

    return $rows;
}

function get_initial_query(int $id) {
    global $db;

    $row = mysqli_query(
        $db,
        "SELECT
            `p`.`id`,
            `p`.`category_id`,
            `p`.`status`,
            `p`.`image`,
            `p`.`can_write_comment`,
            `p`.`published_at`,
            `e`.`lang_key`,
            `e`.`title`,
            `e`.`description`,
            `e`.`keywords`,
            `e`.`content`
        FROM `posts` `p`
        JOIN `post_entries` `e` ON `p`.`id` = `e`.`post_id`
        WHERE `p`.`id` = $id"
    );

    $result = [];

    foreach (mysqli_fetch_all($row) as $item) {
        $result['id'] = $item[0];
        $result['category_id'] = $item[1];
        $result['status'] = $item[2];
        $result['image'] = $item[3]; 
        $result['can_write_comment'] = $item[4]; 
        $result['published_at'] = $item[5];
        $result['title'][$item[6]] = $item[7];
        $result['description'][$item[6]] = $item[8];
        $result['keywords'][$item[6]] = $item[9];
        $result['content'][$item[6]] = $item[10];
    }

    return $result;

}

function delete_post_query() {
    global $db;
    $id = $_GET['id'];
    $date = date("Y-m-d");
    return mysqli_query(
        $db,
        "UPDATE `posts` SET `deleted_at` = '$date' WHERE `id` = $id"
    );
}

function list_posts_by_category_query(int $category_id, string $lang = 'az') {
    global $db;
    $execute = mysqli_query(
        $db,
        "SELECT
            `posts`.`id` AS `post_id`,
            `posts`.`image`,
            `posts`.`status`,
            `posts`.`created_at`,
            `posts`.`updated_at`,
            `post_entries`.`description`,
            `category_entries`.`title` AS `category_title`,
            `post_entries`.`title` AS `post_title`
        FROM `posts`
        JOIN `post_entries` ON `posts`.`id` = `post_entries`.`post_id`
        JOIN `categories` ON `posts`.`category_id` = `categories`.`id`
        JOIN `category_entries` ON `categories`.`id` = `category_entries`.`category_id`
        JOIN `users` ON `users`.`id` = `posts`.`user_id`
        WHERE 
            `post_entries`.`lang_key` = '$lang'
            AND `category_entries`.`lang_key` = '$lang'
            AND `posts`.`category_id` = $category_id
        AND `posts`.`deleted_at` IS NULL
        ORDER BY `posts`.`id` DESC
        "
    );

    $fields = ['id', 'image', 'status', 'created_at', 'description' , 'updated_at', 'category', 'title'];
    $rows = array_map(function($item) use($fields){
        return array_combine($fields, $item);
    }, mysqli_fetch_all($execute));

    return $rows;
}

function get_post_query(int $id, string $lang = 'az') {
    global $db;

    $row = mysqli_query(
        $db,
        "SELECT
            `p`.`id`,
            `p`.`category_id`,
            `p`.`status`,
            `p`.`image`,
            `p`.`can_write_comment`,
            `p`.`published_at`,
            `e`.`lang_key`,
            `e`.`title`,
            `e`.`description`,
            `e`.`keywords`,
            `e`.`content`,
            `ce`.`title` AS `category_title`
        FROM `posts` `p`
        JOIN `post_entries` `e` ON `p`.`id` = `e`.`post_id`
        JOIN `categories` `c` ON `c`.`id` = `p`.`category_id`
        JOIN `category_entries` `ce` ON `ce`.`category_id` = `c`.`id`
        WHERE
            `e`.`lang_key` = '$lang'
            AND `ce`.`lang_key` = '$lang'
            AND `p`.`id` = $id"
    );

    $result = [];

    foreach (mysqli_fetch_all($row) as $item) {
        $result['id'] = $item[0];
        $result['category_id'] = $item[1];
        $result['status'] = $item[2];
        $result['image'] = $item[3]; 
        $result['can_write_comment'] = $item[4]; 
        $result['published_at'] = $item[5];
        $result['title'] = $item[7];
        $result['description'] = $item[8];
        $result['keywords'] = $item[9];
        $result['content'] = $item[10];
        $result['category'] = [
            'title' => $item[11]
        ];
    }

    return $result;

}
