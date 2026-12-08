# Maison Sillage — boutique de parfums de niche

Projet R3.01 (Développement web), BUT Informatique, IUT Montpellier-Sète.
Maison de parfums **fictive** : six parfums, chacun avec son propre univers visuel
(couleurs, typographie, forme du flacon) inspiré de ses notes olfactives.

- **Site déployé :** https://webinfo.iutmontp.univ-montp2.fr/~elharouati/maison-sillage/web/controleurFrontal.php
- **Dépôt Git :** https://gitlabinfo.iutmontp.univ-montp2.fr/elharouati/projet_php
- **Comptes de test :** voir le fichier `IDENTIFIANTS`.

## Fonctionnalités

| Fonctionnalité | Où |
|---|---|
| Catalogue (liste, fiche détaillée avec pyramide olfactive) | `ControleurProduit`, `vue/produit/` |
| Panier sans quantité, pour tout visiteur, en session | `Lib/Panier`, `ControleurPanier` |
| Inscription, validation de l'email par nonce, connexion, compte (voir, modifier, supprimer), déconnexion | `ControleurUtilisateur`, `Lib/VerificationEmail`, `Lib/ConnexionUtilisateur`, `Lib/MotDePasse` |
| Commande : validation du panier, puis panier vidé | `ControleurPanier::valider`, `CommandeRepository::creerCommande` |
| Historique des commandes et de leur contenu | `ControleurCommande`, `vue/commande/` |
| Administration : CRUD des parfums, gestion des comptes et du rôle administrateur | `ControleurProduit` (actions protégées), `ControleurUtilisateur` |
| Messages flash et redirections | `Lib/MessageFlash`, `ControleurGenerique::rediriger` |

## Architecture

- **Contrôleur frontal** `web/controleurFrontal.php` : seul fichier accessible (`.htaccess`), lit `controleur` et `action`
  dans `$_REQUEST`, vérifie qu'ils existent puis appelle l'action.
- **Autoloader PSR-4** (`src/Lib/Psr4AutoloaderClass.php`) : `App\MaisonSillage\…` → `src/…`.
- **MVC** : contrôleurs dans `src/Controleur` (héritent de `ControleurGenerique`), vues dans `src/vue`
  (gabarit commun `vueGenerale.php`).
- **Modèle** : `DataObject` (Produit, Utilisateur, Commande, LigneCommande) et `Repository` générique
  (`AbstractRepository` + une classe fille par table), requêtes préparées uniquement.
- **Sécurité** : mots de passe poivrés + salés + hachés (bcrypt), seuls le login et le rôle administrateur en session,
  vérifications côté serveur dans chaque action, `htmlspecialchars` / `rawurlencode`, formulaires en POST
  (mode `debug` = GET), suppressions par formulaire POST, `session_regenerate_id` à la connexion, expiration de la session après 30 minutes d'inactivité.
- **Styles par parfum** : chaque produit a un champ `theme` ; `ressources/css/themes.css` définit, pour chaque thème,
  des variables CSS (couleurs, polices, motif de fond) utilisées par `site.css`.

### Base de données

`p_utilisateur` (login PK) — `p_produit` (id auto-incrémenté) — `p_commande` (id, loginUtilisateur → p_utilisateur)
— `p_ligne_commande` (une ligne par produit commandé ; nom et prix copiés au moment de l'achat pour que l'historique
reste exact si un produit est modifié ou supprimé : `idProduit` passe alors à NULL).

## Installation

1. Importer `sql/maison-sillage.sql` dans phpMyAdmin.
2. Remplir `src/Configuration/ConfigurationBaseDeDonnees.ini` (hôte, port 3316, login, mot de passe).
3. Vérifier `src/Configuration/ConfigurationSite.ini` : `url_absolue` (lien de validation email), `debug`.
   Le poivre fourni correspond aux comptes de démonstration.
4. Déposer le dossier dans `~/public_html` (FileZilla, SFTP `ftpinfo.iutmontp.univ-montp2.fr`), puis en SSH :
   `setfacl -R -m u:www-data:r-x ~/public_html` et `setfacl -R -m d:u:www-data:r-x ~/public_html`.


## Répartition du travail

Le détail de chaque contribution (ce qui a été réalisé et les fichiers concernés) est dans les fichiers
`CONTRIBUTIONS_NOM_Prenom.md` dans le dossier `maison-sillage/`.

| Membre | Contribution | %    |
|---|---|------|
| EL HAROUAT Iliès | Modèle et repository des parfums, thèmes visuels et formes de flacon par parfum, rôle administrateur, mise à jour et suppression du compte, modification et suppression des parfums par l'administrateur, README — voir `CONTRIBUTIONS_EL-HAROUAT_Ilies.md` | 30 % |
| GAILLARD Léo | Architecture de départ et base de données, catalogue, images des parfums, messages flash et redirections, panier (« coffret »), repository générique et utilisateurs, connexion et hachage des mots de passe, commandes et historique, installation de l'équipe (base IUT, Docker, guide) — voir `CONTRIBUTIONS_GAILLARD_Leo.md` | 40 % |
| MICHEL Clément | Inscription, validation de l'email par nonce, création de parfums par l'administrateur, formulaires en POST (GET en mode debug), expiration de session, fiabilisation des commandes (transaction), corrections de sécurité et de bugs — voir `CONTRIBUTIONS_MICHEL_Clement.md` | 30 % |

## Utilisation de l'IA

Nous avons utilisé l'IA dans ce projet pour générer les images et les descriptions des parfums, ainsi que
pour trouver certaines idées de parfums (les prompts des images sont dans `PROMPTS_IMAGES.md`).
Côté code, nous l'avons utilisée pour rechercher des morceaux de code ou des méthodes répondant à un besoin
bien défini. Une partie des corrections de bugs et de sécurité a été réalisée avec l'aide d'une IA,
puis relue, testée et comprise par l'équipe.
