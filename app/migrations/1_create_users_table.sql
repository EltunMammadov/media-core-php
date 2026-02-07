create table if not exists `users` (
    id int auto_increment primary key,
    username varchar(60) unique null,
    phone varchar(13) null,
    fullname varchar(80),
    email varchar(60) unique null,
    password varchar(60),
    status enum('admin', 'user'),
    created_at date,
    updated_at date null,
    deleted_at date null
);