<?php

function list_categories_query(string $lang_key = 'az') {
    global $db;

    $rows = mysqli_query(
        $db,
        "SELECT 
            `categories` . `id`,
            `categories` . `created_at`,
            `category_entries` . `title`
        FROM `categories`
        JOIN `category_entries` ON `categories` . `id` = `category_entries` . `category_id`
        WHERE `lang_key` = '$lang_key' AND `deleted_at` IS NULL
        ORDER BY `categories`.`id` DESC
        "
    );

    return array_map(function ($item) use($rows) {
        return [
            'id' => $item[0],
            'title' => $item[2],
            'created_at' => $item[1]
        ];
    }, mysqli_fetch_all($rows));
}

function create_category_query(array $data) : int|false {
    global $db;

    $created_at = $data['created_at'];

    $execute = mysqli_query(
        $db,
        "INSERT INTO `categories` (`created_at`) VALUES ('$created_at')"
    );

    if ( $execute) {
        return mysqli_insert_id($db);
    } else {
        return false;
    }
}

function get_category_by_id(int $id) {
    global $db;
    
    $rows = mysqli_query(
        $db,
        "SELECT 
            `categories` . `id`,
            `categories` . `created_at`,
            `category_entries`. `title`,
            `category_entries` . `lang_key`
        FROM `categories`
        JOIN `category_entries` ON `categories` . `id` = `category_entries` . `category_id`
        WHERE `categories` . `id` = $id"
    );

    $result = [];
    foreach (mysqli_fetch_all($rows) as $item) {
        $result['id'] = $item[0];
        $result['created_at'] = $item[1];
        $result['title'][$item[3]] = $item[2];
    }

    return $result;
}

function update_category_query(int $id) {
    global $db;
    $current_date = date('Y-m-d');

    return mysqli_query($db, "UPDATE `categories` SET `updated_at` = '$current_date' WHERE `id` = '$id'");
}

function delete_category_query(int $id) {
    global $db;
    $current_date = date('Y-m-d');
    return mysqli_query($db, "UPDATE `categories` SET `deleted_at` = '$current_date' WHERE `id` = '$id'");
}