<?php

function auth_user(string $username, string $password, string $role = 'admin') {
    global $db;

    $query = mysqli_query(
        $db,
        "select
            id,
            username,
            phone,
            email,
            status
        from users 
            where 
                password = '$password'
                and status = '$role'
                and 
                (username = '$username'
                or email = '$username'
                or phone = '$username')
        "
    );

    if (!$query) {
        return null;
    }

    return mysqli_fetch_assoc($query);
}