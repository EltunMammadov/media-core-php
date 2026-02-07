create table if not exists `ads` (
    id int auto_increment primary key,
    area varchar(24) null,
    image varchar(255),
    url varchar(255),
    expired_at date,
    created_at date,
    deleted_at date null
);