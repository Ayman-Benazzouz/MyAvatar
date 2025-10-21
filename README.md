# Scavatar

A simple web project for managing and displaying avatars.  
Follow the steps below to set up the project after pulling it.

---

## 🚀 Project Initialization

Run the following commands **inside your web server or Docker bash**:

```bash
composer install
npm install
npm run dev
```

## 🗄️ Database Setup

Create a new file named .env.local (copy from .env) and update the database URL:

DATABASE_URL="mysql://root:root@db:3306/scavatar"

Then run these commands in Docker bash or your web server terminal:

```bash
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

## 🧩 FAQ

🖼️ Avatars not displaying correctly?

Run the following commands from project root:

```bash
chown -R 1000:www-data ./storage/img/utilisateurs/uploads
chmod g+w ./storage/img/utilisateurs/uploads
```