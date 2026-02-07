create table if not exists `comments` (
    id int auto_increment primary key,
    post_id int,
    user_id int,
    comment mediumtext,
    created_at date,
    deleted_at date null,

    foreign key (post_id) references posts(id),
    foreign key (user_id) references users(id)

)