<?php

include_once './app/models/category_model.php';
include_once './app/models/category_entry_model.php';

function list_categories() {
    $items = list_categories_query();
    // print_r($items);
    view('admin/category/index.php', [
        'title' => 'Butun kateqoriyalar',
        'items' => $items
    ]);
}

function create_category() {
    view('admin/category/create.php', [
        'title' => 'Yeni kateqoriya'
    ]);
}

function store_category() {
    $current_date =  date('Y-m-d');
    $category_id = create_category_query(['created_at' => $current_date]);
    if (!$category_id) {
        echo "sorgu ugursuz oldu!!!!";
        header("refresh: 2; url=/admin/categories/create");
        exit;
    } 

    $entry_rows = [];
    $title = $_POST['title'];
    foreach ($title as $lang_key => $lang_value) {
        $entry_rows[] = [
            'category_id' => $category_id,
            'lang_key' => $lang_key,
            'title' => $lang_value
        ];
    }

    $create_entries = create_category_entry_query($entry_rows);

    if ($create_entries) {
        echo "nehayet senin elinnen bir is geldi!! seni mesgullugun muellimi!!!";
        header("refresh: 2; url=/admin/categories");
    
    } else {
        echo "Ugursuzsan sen!! qayit tezden yarat";
        header("refresh: 2; url=/admin/categories/create");
    }
}

function edit_category() {
    $id = $_GET['id'];  
    $item = get_category_by_id($id);
    view('admin/category/edit.php', [
        'title' => 'Redakte',
        'item' => $item
    ]);
}

function update_category() {
    $id = $_GET['id'];
    $update = update_category_query($id);
    foreach ($_POST['title'] as $key => $value) {
        update_category_entry_query($id, $key, $value);
    }

    if ($update) {
        echo "melumat yenilendi";
        header('refresh:2; url=/admin/categories');
        exit;
    }
}

function delete_category() {
    $id = $_GET['id'];
    $delete = delete_category_query($id);
    if ($delete) {
        echo "melumat ugurla silindi!!";
        header('refresh:2; url=/admin/categories');
        exit;
    }
}
