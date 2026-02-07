create table if not exists `categories`(
    id int auto_increment primary key,
    created_at date,
    updated_at date null,
    deleted_at date null
    -- parent_id int null,
    -- title varchar(40) unique
);