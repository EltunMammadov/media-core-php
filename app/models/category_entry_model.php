<?php

function create_category_entry_query(array $data) {
    global $db;
    $category_id = $data[0]['category_id'];
    $az_title = $data[0]['title'];
    $en_title = $data[1]['title'];


    $execute = mysqli_query(
        $db,
        "INSERT INTO `category_entries` (`category_id`, `lang_key`, `title`)
        VALUES ($category_id, 'az', '$az_title'), ($category_id, 'en', '$en_title')"
    );

    return $execute ? true : false;
}

function update_category_entry_query($id, $key, $data) {
    global $db;

    return mysqli_query($db,
        "UPDATE `category_entries`
        SET
            `title` = '$data' 
        WHERE 
            `category_id` = '$id' 
            AND `lang_key` = '$key'
    ");
}