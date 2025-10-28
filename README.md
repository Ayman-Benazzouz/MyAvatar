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


# ⚙️ Commandes Symfony Personnalisées

Ce projet comprend deux **commandes personnalisées** Symfony destinées à la gestion des utilisateurs.  
Elles permettent de **créer** et **supprimer** des utilisateurs directement via la console, avec prise en charge des **modes direct et interactif**.

---

## 👤 Commande `app:create-utilisateur`

Crée un nouvel utilisateur dans la base de données.

### Utilisation

#### Mode direct (avec arguments)

```bash
php bin/console app:create-utilisateur <login> <email> <mot_de_passe> <role>
```

#### Mode interactif

```bash
Login : johndoe
Email : john@example.com
Mot de passe : ********
Admin ? (yes/no) : yes
```

## 🗑️ Commande `app:delete-utilisateur`

Supprime un utilisateur existant de la base de données, ainsi que sa photo de profil s’il en possède une.

### Utilisation

#### Mode direct (avec arguments)
```bash
php bin/console app:delete-utilisateur <login>
```

#### Mode interactif

```bash
Login de l'utilisateur à supprimer : johndoe
Êtes-vous sûr de vouloir supprimer l'utilisateur "johndoe" ? (yes/no) : yes
Utilisateur "johndoe" supprimé avec succès.
```





