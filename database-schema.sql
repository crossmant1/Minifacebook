drop table if exists users;

create table users(
username varchar(50) PRIMARY KEY,
password varchar(100) NOT NULL,
firstName varchar(50) NOT NULL,
lastName varchar(50) NOT NULL,
phoneNumber varchar(50) NOT NULL,
email varchar(50) NOT NULL,
isSuperUser varchar(1) NOT NULL,

INSERT INTO users(username, password) VALUES('minifacebook_admin', md5('password'));

drop table if exists posts;

create table posts(
title varchar(50) NOT NULL,
content varchar(500) NOT NULL,
username varchar(50)NOT NULL,

);

drop table if exists comment;

create table comment(
title varchar(50) NOT NULL, 
comment varchar(200) NOT NULL,

);
