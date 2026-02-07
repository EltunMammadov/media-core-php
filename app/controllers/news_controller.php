<?php

function list_news()
{
    view('web/news.php', [
        'ad' => 'Eltun'
    ]);
}

function get_news()
{
    echo "bir xeber";
}