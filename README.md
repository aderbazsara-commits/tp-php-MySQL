# Travaux Pratiques PHP & MySQL

Un TP par branche :

| Branche | TP | Contenu |
|---|---|---|
| `tp01-crud` | TP 01 | CRUD PDO (ajout, liste, recherche/tri, édition, suppression) |
| `tp02-captcha` | TP 02 | CAPTCHA image + session + rafraîchissement |
| `tp03-chat` | TP 03 | Mini chat (pseudo, horodatage, N derniers messages, auto-refresh) |
| `tp04-formulaire` | TP 04 | Formulaire validé (regex, filter_var, XSS, valeurs conservées) |
| `tp05-session` | TP 05 | Authentification, espace membre, déconnexion |
| `tp06-upload` | TP 06 | Upload sécurisé, galerie, suppression |

## Installation
1. Placer le dépôt dans `htdocs` (XAMPP) ou `www` (WAMP), ou lancer `php -S localhost:8000` dans le dossier.
2. Importer `database.sql` dans MySQL (phpMyAdmin ou `mysql -u root < database.sql`).
3. Adapter `config/db.php` si besoin.
4. Changer de TP : `git checkout tp01-crud` (etc.) puis ouvrir `http://localhost/<dossier du TP>/`.

Compte de test TP05 : `admin` / `Admin@123`.
