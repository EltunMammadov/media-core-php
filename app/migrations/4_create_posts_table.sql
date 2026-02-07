create table if not exists `posts` (
    id int auto_increment primary key,
    category_id int,
    user_id int,
    image varchar(120),
    can_write_comment boolean default false,
    status enum('pending' , 'accepted', 'rejected'),
    published_at date null,
    created_at date,
    updated_at date null,
    deleted_at date null,

    foreign key (category_id) references categories(id),
    foreign key (user_id) references users(id)

);