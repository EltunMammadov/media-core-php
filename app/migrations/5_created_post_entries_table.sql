create table if not exists `post_entries` (
    id int auto_increment primary key,
    post_id int,
    lang_key varchar(2),
    title varchar(255),
    description tinytext,
    keywords tinytext,
    content text,

    foreign key (post_id) references posts(id)
);