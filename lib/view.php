<?php

function view(string $filedir, array $params = [])
{
    $file_full_dir = sprintf("./app/views/%s", $filedir);

    if ( !file_exists($file_full_dir) ) {
        die("$file_full_dir fayli yoxdur");
    }

    extract($params);
    include_once $file_full_dir;
}