# Client-Server Week 02 - Laravel Setup

## Introduction

Laravel is a free and open-source PHP framework used for building web applications. It provides useful features such as routing, authentication, database management, and security, making web development easier and more organized.

Client-server technologies are important because they allow users (clients) to communicate with servers to request and receive data. Most websites and web applications today use this type of architecture.

The purpose of this project is to set up the Laravel development environment, install the required software, verify the installation, and successfully run a Laravel application.

---

# Objectives

The following objectives were achieved during this activity:

- Install PHP and verify its version.
- Install Composer and Laravel.
- Install Git, MySQL, and Visual Studio Code.
- Run a Laravel project successfully using Artisan.
- Push the completed Laravel project to GitHub.

---

# Development Environment

| Software | Version |
|----------|---------|
| Operating System | Windows 11 |
| PHP | 8.5.9 |
| Laravel | 13.8.0 |
| Composer | 2.10.2 |
| Git | 2.55.0.windows.3 |
| MySQL | 15.1 |
| Visual Studio Code | 1.128.0 (User Setup) |

---

# Installation Steps

## Step 1 - Install PHP

Installed PHP and verified the installation using:

```bash
php -v
```

Screenshot:

`screenshots/php-version.png`

---

## Step 2 - Install Composer

Verified Composer installation using:

```bash
composer -V
```

Screenshot:

`screenshots/composer-version.png`

---

## Step 3 - Install Laravel

Verified Laravel installation using:

```bash
laravel -V
```

Screenshot:

`screenshots/laravel-version.png`

---

## Step 4 - Install Git

Verified Git installation using:

```bash
git --version
```

Screenshot:

`screenshots/git-version.png`

---

## Step 5 - Install MySQL

Verified MySQL installation using:

```bash
mysql --version
```

Screenshot:

`screenshots/mysql-version.png`

---

## Step 6 - Install Visual Studio Code

Opened the Laravel project in Visual Studio Code.

Screenshot:

`screenshots/vscode.png`

---

## Step 7 - Run Laravel

Started the Laravel development server using:

```bash
php artisan serve
```

Opened:

```
http://127.0.0.1:8000
```

Screenshots:

`screenshots/artisan-serve.png`

`screenshots/hello-laravel-homepage.png`

---

# Project Structure

### app/

Contains the application's business logic, models, controllers, and middleware.

### routes/

Contains all the application's routes.

### resources/

Contains Blade templates, CSS, JavaScript, and other front-end resources.

### public/

Contains publicly accessible files including the application's entry point (`index.php`).

### config/

Contains the application's configuration files.

### database/

Contains migrations, seeders, and database factories.

---

# Problems Encountered

1. PHP was not added to the system PATH, so Composer and Laravel commands could not be used properly.

2. Some required PHP extensions such as OpenSSL, ZIP, Fileinfo, and SQLite were not enabled.

3. The installed PHP version was incompatible with the Laravel project requirements.

---

# Solutions

1. Added the PHP installation directory to the system PATH and verified it using the `php -v` command.

2. Enabled the required PHP extensions by editing the `php.ini` file.

3. Installed a newer PHP version and verified it before running `composer install`.

---

# Screenshots

| Screenshot | Description |
|------------|-------------|
| php-version.png | PHP version verification |
| composer-version.png | Composer version verification |
| laravel-version.png | Laravel installation verification |
| git-version.png | Git version verification |
| mysql-version.png | MySQL version verification |
| vscode.png | Laravel project opened in Visual Studio Code |
| artisan-serve.png | Laravel development server running |
| hello-laravel-homepage.png | Laravel welcome page displayed in the browser |

---

# Reflection

During this activity, I learned how to install and configure Laravel from the beginning. I realized that setting up the development environment is just as important as writing code. Although I expected the installation to be straightforward, I encountered several problems that required patience and troubleshooting.

One of the biggest challenges I experienced was dealing with different installation errors. At first, my PHP version was not compatible with the Laravel project. After updating PHP, I still encountered errors because several required PHP extensions such as OpenSSL, ZIP, Fileinfo, and SQLite were disabled. I also had problems with the system PATH configuration, which prevented some commands from working properly. Solving these issues helped me understand how Laravel, Composer, and PHP work together.

Laravel is important in client-server development because it provides a structured way of building web applications. It includes many built-in features that make development faster and more organized. Instead of writing everything from scratch, developers can focus more on building the application's features.

Overall, this activity helped me gain a better understanding of Laravel and the tools needed to develop web applications. The troubleshooting experience also improved my problem-solving skills. I believe the knowledge I gained from this activity will help me in future software development projects because I now know how to properly install, configure, and troubleshoot a Laravel development environment.

---

# References

Composer. (2026). *Composer Documentation*. https://getcomposer.org/doc/

Git. (2026). *Git Documentation*. https://git-scm.com/doc

Laravel. (2026). *Laravel Documentation*. https://laravel.com/docs

PHP Documentation Group. (2026). *PHP Manual*. https://www.php.net/docs.php