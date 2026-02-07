<?php

if ( !function_exists('migration_executer') ) {

    function migration_executer()
    {
        global $db;

        $files = array_diff(scandir('./app/migrations/'), ['.', '..']);

        $files = array_map(function($item) {
            return "./app/migrations/$item";
        }, $files);

        foreach ( $files as $file ) {
            $sql = file_get_contents($file);

            $execute = mysqli_query($db, $sql);

            if ( $execute ) {
                echo "$file miqrasiyasi icra olundu\n";
            } else {
                echo "$file miqrasiyasi icra olunmadi\n";
            }
        }
    }
}