<?php

session_start();

require './config/database.php';
require './config/filesystem.php';
require './lib/translate.php';
require './lib/db.php';
require './lib/router.php';
require './lib/view.php';
require './app/controllers/news_controller.php';
require './app/controllers/auth_controller.php';
require './app/controllers/dashboard_controller.php';
require './app/controllers/category_controller.php';
require './app/controllers/post_controller.php';
require './app/controllers/main_controller.php';

$router = router_init();

// print_r(get_defined_functions()['user']);

router_add($router, 'GET', '/', 'main_page');
router_add($router, 'GET', '/posts', 'main_list_posts');
router_add($router, 'GET', '/read', 'main_read_post');
router_add($router, 'GET', '/lang', function() {
    $_SESSION['lang'] = $_GET['key'];

    header('Location:' . $_SERVER['HTTP_REFERER']);
});

# admin routes
router_add($router, 'GET', '/admin/login', 'login_page');
router_add($router, 'POST', '/admin/auth', 'authenticate');

router_add($router, 'GET', '/dashboard/main', 'dashboard_main');

#kateqoriyalar
router_add($router, 'GET', '/admin/categories', 'list_categories');
router_add($router, 'GET', '/admin/categories/create', 'create_category');
router_add($router, 'POST', '/admin/categories/store', 'store_category');
router_add($router, 'GET', '/admin/categories/edit', 'edit_category');
router_add($router, 'POST', '/admin/categories/update', 'update_category');
router_add($router, 'GET', '/admin/categories/delete', 'delete_category');

#post
router_add($router, 'GET', '/admin/posts', 'list_posts');
router_add($router, 'GET', '/admin/posts/create', 'create_post');
router_add($router, 'POST', '/admin/posts/store', 'store_post');
router_add($router, 'GET', '/admin/posts/edit', 'edit_post');
router_add($router, 'POST', '/admin/posts/update', 'update_post');
router_add($router, 'GET', '/admin/posts/delete', 'delete_post');

router_run($router);