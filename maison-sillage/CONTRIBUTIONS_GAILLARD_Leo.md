# Contributions — GAILLARD Léo

**Part du travail : 33 %**

---

## 1. Images des parfums

**Réalisé :** intégration des visuels des flacons et de leur affichage dans la liste et dans la fiche parfum ; tests de l'affichage.

**Fichiers :**
- `src/vue/produit/flacon.php`
- `src/vue/produit/liste.php`
- `src/vue/produit/detail.php`
- `ressources/img/produits/`

## 2. Messages flash et redirections

**Réalisé :** intégration des classes de session/cookie et des messages flash, des redirections après chaque action ; tests des cas d'erreur (parfum inexistant).

**Fichiers :**
- `src/Lib/MessageFlash.php`
- `src/Modele/HTTP/Session.php`
- `src/Modele/HTTP/Cookie.php`
- `src/Controleur/ControleurGenerique.php`
- `web/controleurFrontal.php`

## 3. Panier (« coffret »)

**Réalisé :** intégration de l'ajout, du retrait et de l'affichage du coffret avec le total ; tests.

**Fichiers :**
- `src/Controleur/ControleurPanier.php`
- `src/Lib/Panier.php`
- `src/vue/panier/panier.php`

## 4. Utilisateurs et repository générique

**Réalisé :** intégration du repository générique (CRUD) et du modèle utilisateur, import de la table `p_utilisateur` dans la base IUT ; tests.

**Fichiers :**
- `src/Modele/Repository/AbstractRepository.php`
- `src/Modele/Repository/UtilisateurRepository.php`
- `src/Modele/DataObject/Utilisateur.php`
- `src/Controleur/ControleurUtilisateur.php`
- `sql/maison-sillage.sql`

## 5. Connexion et hachage des mots de passe

**Réalisé :** intégration de la connexion/déconnexion, du hachage (poivre + bcrypt) et du passage du panier en session ; configuration de `ConfigurationSite.ini` ; tests.

**Fichiers :**
- `src/Lib/MotDePasse.php`
- `src/Lib/ConnexionUtilisateur.php`
- `src/Lib/ConfigurationSite.php`
- `src/vue/utilisateur/formulaireConnexion.php`

## 6. Commandes

**Réalisé :** intégration de la validation du coffret en commande et du détail d'une commande, import des tables `p_commande` et `p_ligne_commande` ; tests.

**Fichiers :**
- `src/Controleur/ControleurCommande.php`
- `src/Modele/Repository/CommandeRepository.php`
- `src/Modele/DataObject/Commande.php`
- `src/Modele/DataObject/LigneCommande.php`
- `src/vue/commande/detail.php`

## 7. Historique des commandes

**Réalisé :** intégration de la page « Mes commandes » réservée à l'utilisateur connecté ; tests d'accès.

**Fichiers :**
- `src/Controleur/ControleurCommande.php` (`afficherListe`)
- `src/Modele/Repository/CommandeRepository.php` (`recupererParUtilisateur`)
- `src/vue/commande/liste.php`

## 8. Installation et documentation de l'équipe

**Réalisé :** mise en place de la base IUT et de Docker, guide d'installation PDF pour les coéquipiers (fichiers de configuration ignorés par Git, import SQL).

**Fichiers :**
- `.gitignore`
- `src/Configuration/` (fichiers `.ini` locaux, non versionnés)
