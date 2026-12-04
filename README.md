<p align="center">
  <img src="mascotte/assets/sprites/tsundere.png" alt="Komi, la mascotte du musée, en mode tsundere" width="260">
</p>

<h1 align="center">Musée des réussites de l'Humanité 2006-2046</h1>

<p align="center">
  <em>« C'est pas comme si je voulais te faire visiter le musée… b-baka ! »</em> — Komi
</p>

<p align="center">
  Projet réalisé dans le cadre de la <strong>Nuit de l'Info</strong>
</p>

---

## Le projet

Le **Musée des Réussites** est un musée virtuel qui retrace quarante ans
d'inventions humaines, de 2006 à 2046. Le visiteur part d'un plan
interactif du musée, entre dans chaque salle et découvre les œuvres
exposées sous forme de cartels (photo, inventeur, légende).

Komi, la mascotte, accompagne le visiteur dans toutes les salles. Ses
dialogues sont interactifs et ses émotions changent selon les réponses.

### Les salles

| N° | Salle              | Thème                                        |
|----|--------------------|----------------------------------------------|
| 01 | Internet           | Smartphone à écran tactile, IA générative    |
| 02 | Espace             | Lanceurs réutilisables, premiers pas sur Mars |
| 03 | Santé & Énergie    | Vaccins à ARN messager, réacteur thermonucléaire |
| 04 | Neuralink          | Implant Neuralink N1 + jeu de la porte mystère |

### La porte mystère

La salle Neuralink contient un mini-jeu : **cette porte se tire-t-elle ou
se pousse-t-elle ?** Chaque tentative est enregistrée en base de données
et un compteur affiche le nombre de visiteurs qui se sont fait avoir.

### Version terminal

Les pages ont aussi une version texte, servie quand le site est appelé
avec un client en ligne de commande (`curl`, `wget`, `httpie`,
`python-requests`) :

```bash
curl http://localhost/NuitDeLinfo/salle-espace
```

---

## Technologies

| Domaine            | Technologies                                              |
|--------------------|-----------------------------------------------------------|
| Back-end           | PHP 8 (architecture MVC maison, routeur `index.php`, autoload) |
| Base de données    | MySQL / MariaDB via PDO (jeu de la porte)                 |
| Front-end          | HTML5, CSS3 (variables CSS, sans framework), JavaScript   |
| Mascotte           | JavaScript, dialogues en JSON, sprites PNG                |
| Serveur            | Apache + `mod_rewrite` (URL propres via `.htaccess`)      |
| Conteneurisation   | Docker, Docker Compose                                    |
| Versionnement      | Git, GitHub                                               |

---

## Structure du projet

```
NuitDeLinfo/
├── index.php            # Routeur : ?controller=…&action=…
├── autoload.php         # Chargement automatique des classes
├── .htaccess            # Réécriture d'URL (accueil, salle-espace…)
├── controller/          # Un contrôleur par page / fonctionnalité
├── model/               # Entités et managers (accès BDD en PDO)
├── view/
│   ├── bases/           # Bannière, footer, mascotte
│   ├── css/             # Feuilles de style
│   ├── curl/            # Versions texte des pages
│   └── porte/           # Vue du jeu de la porte
├── mascotte/
│   ├── assets/          # JS, CSS et sprites de Komi
│   └── dialogues/       # Dialogues JSON par salle
├── img/                 # Images des œuvres et plan du musée
├── bdd/                 # Scripts SQL (création + jeu d'essai)
├── Dockerfile
└── docker-compose.yml
```

---

## Installation

### Avec Apache (recommandé)

1. Cloner le dépôt dans la racine web, par exemple `/srv/http/` ou `/var/www/html/` :
   ```bash
   git clone https://github.com/Misheru504/NuitDeLinfo.git
   ```
2. Activer `mod_rewrite` et autoriser les `.htaccess` (`AllowOverride All`).
3. Créer la base de données et charger le jeu d'essai :
   ```bash
   mysql -u root -p < bdd/bdd_door.sql
   mysql -u root -p < bdd/bdd_door_jeuEssai.sql
   ```
4. Si besoin, adapter les identifiants dans `model/DbManager.php` et
   `BASE_URL` dans `index.php`.
5. Ouvrir <http://localhost/NuitDeLinfo/accueil>.

### Avec Docker

```bash
docker compose up --build
```

Le site est alors servi sur <http://localhost:8080>.

> L'image Docker utilise le serveur intégré de PHP : les règles du
> `.htaccess` ne s'y appliquent pas, et aucune base MySQL n'est fournie.
> Les pages qui lisent la base demandent un serveur MySQL accessible.

---

## L'équipe

Clément LOUQAÏS
Cédric PEREZ
Erwan TAVERNIER
Baptiste FERNANDEZ
Simon BOIRAUD
Daniel MENGI
Janna MANDI
Ava LEVASSEUR
Samy COULAUD
Yanis OUADA
Adel AIT AOUDIA
Merwan ALLOUI
Rian BLONDEAU
Enzo SAYAD
Michel-Ange GRISOLIERE

---

<p align="center">
  Fait avec ☕ et peu de sommeil pendant la <strong>Nuit de l'Info</strong>.
</p>
