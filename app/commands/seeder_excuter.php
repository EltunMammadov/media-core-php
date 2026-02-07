<?php

if ( !function_exists('seeder_executer') ) {

    function seeder_executer() {

        global $db;

        $files = array_diff(scandir('./app/seeders/'), ['.', '..']);

        $files = array_map(function($item) {
            return "./app/seeders/$item";
        }, $files);

        foreach ( $files as $file ) {
            if ( !file_exists($file) ) {
                echo "$file yoxdur";

                break;
            }

            $sql = file_get_contents($file);

            $execute = mysqli_query($db, $sql);

            if ( $execute ) {
                echo "$file seeder tamamlandi";
            } else {
                echo "$file seeder ugursuzdur";
            }
        }
    }
}