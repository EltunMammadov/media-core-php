create table if not exists `category_entries` (
    id int auto_increment primary key,
    category_id int,
    lang_key varchar(2),
    title varchar(40),
    foreign key (category_id) references categories(id)
);