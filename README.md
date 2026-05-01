# Portfolio K&B Studio

Projet de portfolio professionnel réalisé dans le cadre du module LTI3 2025-2026.

## 🌟 Présentation
Ce projet est une plateforme de vitrine numérique pour **Khadimou Rassoul NDOYE** et **Ahmadou Bamba DIOP**. Il met en avant leurs compétences et leurs réalisations avec un design premium "Float & Minimalist".

## 🛠️ Technologies
- **Framework** : Laravel 11
- **Frontend** : Tailwind CSS, Blade, Alpine.js
- **Base de données** : SQLite (par défaut)


## 🚀 Installation & Utilisation

1. **Cloner le projet**
2. **Installation des dépendances** :
   ```bash
   composer install
   npm install
   ```
3. **Configuration** :
   - Dupliquer le fichier `.env.example` en `.env`
   - Générer la clé : `php artisan key:generate`
   - Configurer la base de données (SQLite par défaut)
4. **Initialisation** :
   ```bash
   php artisan migrate --seed
   ```
5. **Lancement** :
   ```bash
   php artisan serve
   npm run dev
   ```

## 🔒 Administration
Le projet inclut une interface de gestion sécurisée pour ajouter, modifier ou supprimer des compétences et des projets.

