# 🚀 Installation & Setup Guide

This guide covers how to set up the **Internship & Project Management Portal** on Windows, macOS, and Linux systems.

---

## ✅ Prerequisites

Before starting, ensure you have the following installed:
*   **PHP 8.1+**
*   **MySQL / MariaDB**
*   **Apache Web Server**
*   (Recommended) **XAMPP / WAMP / MAMP** as an all-in-one solution.

---

## 🪟 Windows Setup (Using XAMPP)

1.  **Download & Install XAMPP**:
    *   Download XAMPP from [apachefriends.org](https://www.apachefriends.org/index.html).
    *   Install it (default location is usually `C:\xampp`).

2.  **Place Project Files**:
    *   Navigate to `C:\xampp\htdocs`.
    *   Create a folder named `internship-project-portal`.
    *   Copy all project files into this folder.
    *   Path should look like: `C:\xampp\htdocs\internship-project-portal\index.php`.

3.  **Start Servers**:
    *   Open **XAMPP Control Panel**.
    *   Start **Apache** and **MySQL**.

4.  **Setup Database**:
    *   Open your browser and go to `http://localhost/phpmyadmin`.
    *   Click **New** on the sidebar.
    *   Database Name: `internship_portal` (Must match `DB_NAME` in `config/config.php`).
    *   Click **Create**.
    *   Select the new database.
    *   Click the **Import** tab.
    *   Choose the `database.sql` file from the project root directory.
    *   Click **Import** at the bottom.

5.  **Configure Application**:
    *   Open `config/config.php`.
    *   Ensure settings match your XAMPP defaults (usually password is empty for root):
        ```php
        define('DB_HOST', 'localhost');
        define('DB_USER', 'root');
        define('DB_PASS', ''); // Leave empty for default XAMPP
        define('DB_NAME', 'internship_portal');
        define('APP_URL', 'http://localhost/internship-project-portal');
        ```

6.  **Run**:
    *   Visit `http://localhost/internship-project-portal` in your browser.

---

## 🍎 macOS Setup (Using XAMPP)

1.  **Download & Install XAMPP**:
    *   Download XAMPP for macOS from [apachefriends.org](https://www.apachefriends.org/index.html).
    *   Install and open the XAMPP Application Manager.

2.  **Place Project Files**:
    *   Open Finder and go to `/Applications/XAMPP/xamppfiles/htdocs/`.
    *   Create a folder `internship-project-portal`.
    *   Copy project files here.

3.  **Start Servers**:
    *   In the XAMPP Manager, go to **Manage Servers** and start specific servers (Apache, MySQL) or simply click "Start All".

4.  **Setup Database**:
    *   Go to `http://localhost/phpmyadmin`.
    *   Create database `internship_portal`.
    *   Import `database.sql` (same steps as Windows).

5.  **Permissions (Important for Mac)**:
    *   You might need to set write permissions for the uploads folder. Open Terminal:
        ```bash
        chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/internship-project-portal/uploads
        ```

6.  **Run**:
    *   Visit `http://localhost/internship-project-portal`.

---

## 🐧 Linux Setup (Ubuntu/Debian LAMP)

1.  **Install LAMP Stack**:
    ```bash
    sudo apt update
    sudo apt install apache2 mysql-server php php-mysql libapache2-mod-php
    ```

2.  **Place Project Files**:
    ```bash
    cd /var/www/html
    sudo git clone <your-repo-url> internship-project-portal
    # OR copy files manually
    ```

3.  **Set Permissions**:
    ```bash
    sudo chown -R www-data:www-data /var/www/html/internship-project-portal
    sudo chmod -R 755 /var/www/html/internship-project-portal
    sudo chmod -R 777 /var/www/html/internship-project-portal/uploads
    ```

4.  **Setup Database**:
    *   Log in to MySQL: `sudo mysql -u root -p`
    *   Create Config:
        ```sql
        CREATE DATABASE internship_portal;
        CREATE USER 'portal_user'@'localhost' IDENTIFIED BY 'secure_password';
        GRANT ALL PRIVILEGES ON internship_portal.* TO 'portal_user'@'localhost';
        FLUSH PRIVILEGES;
        EXIT;
        ```
    *   Import SQL:
        ```bash
        mysql -u portal_user -p internship_portal < /var/www/html/internship-project-portal/database.sql
        ```

5.  **Configure Application**:
    *   Edit `config/config.php`:
        ```php
        define('DB_USER', 'portal_user');
        define('DB_PASS', 'secure_password'); // Use the password you set above
        ```

6.  **Enable Apache Rewrite (Optional but recommended)**:
    ```bash
    sudo a2enmod rewrite
    sudo systemctl restart apache2
    ```

---

## 🔐 Default Login Credentials

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@portal.com` | `password` |
| **Faculty** | `faculty@portal.com` | `password` |
| **Student** | `student@portal.com` | `password` |
