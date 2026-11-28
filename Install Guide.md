# IT Inventory - Install Guide

This guide explains how to install IT Inventory on a Windows PC using XAMPP.



## Requirements

* XAMPP with **Apache**, **PHP 8.x** and **MySQL / MariaDB** (tested with PHP 8.2 and MariaDB 10.4)
* PHP extensions `mysqli` and `pdo_mysql` (both are enabled by default in XAMPP)
* A modern web browser (Edge, Chrome, Firefox)
* Internet access in the browser for the login page (the README viewer loads `marked.js` from a CDN)



## 1. Install XAMPP

1. Download XAMPP from https://www.apachefriends.org and install it (default folder: `C:\xampp`).
2. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.



## 2. Copy the application files

Copy the project folder to:

```
C:\xampp\htdocs\IT Inventory
```

The folder should contain:

```
IT Inventory\
   index.php, login.php, logout.php, README.md
   css\     style sheets
   js\      scripts (filter, sort, hide empty columns)
   json\    config.json, .htaccess, lng\en.json, lng\ro.json
   src\     page modules (menu, header, footer, device form, lists)
```



## 3. Create the database

Open phpMyAdmin (http://localhost/phpmyadmin), go to the **SQL** tab and run the script below.
It creates the `ITDB` database, all tables and the default statuses.

```sql
CREATE DATABASE IF NOT EXISTS ITDB CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ITDB;

CREATE TABLE users (
   id       INT(11)      NOT NULL AUTO_INCREMENT,
   username VARCHAR(50)  NOT NULL,
   password VARCHAR(255) NOT NULL,
   PRIMARY KEY (id),
   UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE category (
   id   INT(11)      NOT NULL AUTO_INCREMENT,
   name VARCHAR(255) NOT NULL,
   PRIMARY KEY (id),
   UNIQUE KEY name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE status (
   id   INT(11)     NOT NULL AUTO_INCREMENT,
   name VARCHAR(30) NOT NULL,
   PRIMARY KEY (id),
   UNIQUE KEY name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE locations (
   id   INT(11)      NOT NULL AUTO_INCREMENT,
   name VARCHAR(100) NOT NULL,
   PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ip (
   ID   INT(10)     NOT NULL AUTO_INCREMENT,
   IPv4 VARCHAR(15) NOT NULL CHECK (IPv4 REGEXP '^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$'),
   PRIMARY KEY (ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE devices (
   id           INT(11)      NOT NULL AUTO_INCREMENT,
   hostname     VARCHAR(100) DEFAULT NULL,
   description  VARCHAR(100) DEFAULT NULL,
   manufacturer VARCHAR(100) DEFAULT NULL,
   model        VARCHAR(100) DEFAULT NULL,
   category_id  INT(11)      DEFAULT NULL,
   inventory    VARCHAR(50)  DEFAULT NULL,
   sn           VARCHAR(100) DEFAULT NULL,
   ip_id        INT(11)      DEFAULT NULL,
   ip_isactive  TINYINT(1)   NOT NULL DEFAULT 0,
   port         VARCHAR(100) DEFAULT NULL,
   ip2          VARCHAR(15)  DEFAULT NULL,
   phone_no     VARCHAR(20)  DEFAULT NULL,
   IMEI1        VARCHAR(15)  DEFAULT NULL,
   IMEI2        VARCHAR(15)  DEFAULT NULL,
   mac          VARCHAR(17)  DEFAULT NULL CHECK (mac  = '' OR mac  IS NULL OR mac  REGEXP '^[A-Fa-f0-9]{2}(:[A-Fa-f0-9]{2}){5}$'),
   mac2         VARCHAR(17)  DEFAULT NULL CHECK (mac2 = '' OR mac2 IS NULL OR mac2 REGEXP '^[A-Fa-f0-9]{2}(:[A-Fa-f0-9]{2}){5}$'),
   bt           VARCHAR(50)  DEFAULT NULL,
   pn           VARCHAR(100) DEFAULT NULL,
   fw           VARCHAR(100) DEFAULT NULL,
   custodian    VARCHAR(150) DEFAULT NULL,
   location1    INT(11)      DEFAULT NULL,
   location2    VARCHAR(100) DEFAULT NULL,
   status_id    INT(11)      DEFAULT 0,
   purchased    DATE         DEFAULT NULL,
   disposed     DATE         DEFAULT NULL,
   notes        TEXT         DEFAULT NULL,
   PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default statuses (Disposed, Inactive, Maintenance and Warehouse rows get a colour in the device list)
INSERT INTO status (name) VALUES
   ('Active'), ('Disposed'), ('Inactive'), ('Maintenance'), ('Returned'), ('Service'), ('Warehouse');
```



## 4. Create the admin user

The account named **admin** is the administrator: only this user can add and edit devices and manage IP ranges.
Any other username is a standard (read-only) user.

Passwords are stored as PHP `password_hash()` hashes. Run this in phpMyAdmin to create `admin` with the password `admin`:

```sql
INSERT INTO ITDB.users (username, password)
VALUES ('admin', '$2y$10$ZN7Dvho6qm8NyZfCB//rsuEx0SZWxUdhxjnFAH772zwQ7sdui6.ta');
```

**Change the default password after the first login.** To create a hash for a new password (or for another user), run in a command prompt:

```
C:\xampp\php\php.exe -r "echo password_hash('NewPassword', PASSWORD_DEFAULT);"
```

and update the user:

```sql
UPDATE ITDB.users SET password = '<paste hash here>' WHERE username = 'admin';
-- or add a standard user:
INSERT INTO ITDB.users (username, password) VALUES ('john', '<paste hash here>');
```



## 5. Create a database user for the application (recommended)

Do not let the application connect as `root` without a password. Create a user that can only access `ITDB`:

```sql
CREATE USER 'itinventory'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON ITDB.* TO 'itinventory'@'localhost';
FLUSH PRIVILEGES;
```



## 6. Configure the application

Edit `json\config.json`:

```json
{
    "User": "itinventory",
    "UserPsw": "choose-a-strong-password",
    "language": "en"
}
```

| Setting    | Description                                         |
|------------|-----------------------------------------------------|
| `User`     | MySQL user (default `root` if missing)              |
| `UserPsw`  | MySQL password (default empty if missing)           |
| `language` | Interface language: `en` (English) or `ro` (Română) |

Notes:

* The web server must be able to **write** to `json\config.json` - the language selector saves the choice there.
* `json\.htaccess` (`Require all denied`) blocks web access to the `json` folder, so the database password cannot be downloaded. Do not delete it.
  Check: http://localhost/IT%20Inventory/json/config.json must return **403 Forbidden**.



## 7. Add categories and locations

The application has no screens for categories and locations yet; add them in phpMyAdmin:

```sql
INSERT INTO ITDB.category  (name) VALUES ('Computer'), ('Printer'), ('Switch'), ('Access Point');
INSERT INTO ITDB.locations (name) VALUES ('Office'), ('Warehouse'), ('Production');
```

IP addresses are added from the application: **Admin > Manage IP's** (see the Users Guide).



## 8. Open the application

Go to:

```
http://localhost/IT%20Inventory/
```

and log in with `admin` / `admin` (then change the password - see step 4).



## Troubleshooting

| Problem | Solution |
|---|---|
| `Database connection failed` | MySQL is not started, or `User` / `UserPsw` in `config.json` are wrong. |
| `Invalid username or password` | The user does not exist in `ITDB.users`, or the password was stored as plain text instead of a hash. |
| `Access denied` on Add / Edit device | You are not logged in as `admin`. |
| The language does not change | The web server cannot write to `json\config.json`. |
| Pages without styles on Linux | File names are case-sensitive on Linux: `header.php` loads `Login.css` and `Main.css`, but the files are `login.css` and `main.css`. Rename the files or fix the links. |
| `config.json` can be opened in the browser | `json\.htaccess` is missing, or Apache has `AllowOverride None` for `htdocs`. |
