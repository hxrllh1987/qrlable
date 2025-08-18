//创建数据库
create database qrlabel;

//创建表

CREATE TABLE drawing(  
id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
sn char(22),
projectid INT UNSIGNED,
Mark varchar(30),
Profile varchar(25),
Weight varchar(12),
Length varchar(12),
Width varchar(12),
Height varchar(12),
Revision varchar(10),
QTY smallint,
Parts text,
Process text,
Date Datetime,
INDEX (sn)
);

CREATE TABLE project(  
id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
Client varchar(20),
Number varchar(10),
Name varchar(50),
Stage varchar(10)
);

CREATE TABLE users(  
id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
company varchar(20),
name varchar(20),
pin varchar(20),
identity varchar(20),
access text,
status tinyint,
lastlogin datetime,
);

CREATE TABLE handwrite(  
id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
drawingid INT UNSIGNED,
page tinyint,
points text,
record datetime
);