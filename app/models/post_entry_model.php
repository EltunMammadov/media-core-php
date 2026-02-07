<?php

function create_post_entry_query(int $post_id, array $data) {
    global $db;
    $title_az = $data['title']['az'];
    $title_en = $data['title']['en'];

    $description_az = $data['description']['az'];
    $description_en = $data['description']['en'];

    $keywords_az = $data['keywords']['az'];
    $keywords_en = $data['keywords']['en'];

    $content_az = $data['content']['az'];
    $content_en = $data['content']['en'];

    $execute = mysqli_query(
        $db,
        "INSERT INTO `post_entries` (
            `post_id`,
            `lang_key`,
            `title`,
            `description`,
            `keywords`,
            `content`
         ) VALUES (
            $post_id,
            'az',
            '$title_az',
            '$description_az',
            '$keywords_az',
            '$content_az'
         ), (
            $post_id,
            'en',
            '$title_en',
            '$description_en',
            '$keywords_en',
            '$content_en'
        )"
    );

    return $execute;
}

function update_post_entry_query(int $id,array $title, array $description, array $content, array $keywords) {
    global $db;

    foreach (['az', 'en'] as $key) {
        $_title = $title[$key];
        $_desc = $description[$key];
        $_content = $content[$key];
        $_key = $keywords[$key];
        mysqli_query(
            $db,
            "UPDATE `post_entries` SET 
                `title` = '$_title',
                `description` = '$_desc',
                `keywords` = '$_key',
                `content` = '$_content'
            WHERE `post_id` = $id AND `lang_key` = '$key'
            "
        );
    }
    return true;
}