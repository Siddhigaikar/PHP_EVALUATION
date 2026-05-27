

MariaDB [Restaurant]> drop database restaurant;
Query OK, 2 rows affected, 2 warnings (0.008 sec)

MariaDB [(none)]> create database restaurant;
Query OK, 1 row affected (0.002 sec)

MariaDB [(none)]> use restaurant;
Database changed
MariaDB [restaurant]> CREATE TABLE users (
    ->     id INT AUTO_INCREMENT PRIMARY KEY,
    ->     name VARCHAR(100),
    ->     email VARCHAR(100) UNIQUE,
    ->     password VARCHAR(255),
    ->     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    -> );
Query OK, 0 rows affected (0.013 sec)

MariaDB [restaurant]> CREATE TABLE menu_items (
    ->     id INT AUTO_INCREMENT PRIMARY KEY,
    ->     item_name VARCHAR(100),
    ->     description TEXT,
    ->     price DECIMAL(10,2),
    ->     category VARCHAR(50),
    ->     image VARCHAR(255),
    ->     user_id INT,
    ->     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    -> );
Query OK, 0 rows affected (0.012 sec)

MariaDB [restaurant]> 
