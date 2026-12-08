# Contributions — MICHEL Clément

**Part du travail : 34 %**

---

## 1. Inscription

**Réalisé :** formulaire de création de compte (login, prénom, nom, email, mot de passe et vérification) ; action de création avec contrôle des champs manquants, des mots de passe différents, du format de l'email et du login déjà utilisé ; messages flash et redirections ; lien « Créer un compte » dans le menu ; tests.

**Fichiers :**
- `src/Controleur/ControleurUtilisateur.php` (`afficherFormulaireCreation`, `creerDepuisFormulaire`, `construireDepuisFormulaire`)
- `src/vue/utilisateur/formulaireCreation.php`
- `src/vue/vueGenerale.php`

## 2. Validation de l'adresse email

**Réalisé :** génération d'un nonce aléatoire à l'inscription, envoi d'un email contenant le lien de validation (adresses yopmail sur webinfo), action `validerEmail` qui vérifie le nonce et passe l'adresse de `emailAValider` à `email` ; connexion refusée tant que l'email n'est pas validé ; affichage du lien dans un message flash en mode debug ; ajout des colonnes `email`, `emailAValider` et `nonce` dans le script SQL ; tests.

**Fichiers :**
- `src/Lib/VerificationEmail.php`
- `src/Controleur/ControleurUtilisateur.php` (`validerEmail`, `connecter`)
- `sql/maison-sillage.sql`

## 3. Création de parfums par l'administrateur

**Réalisé :** formulaire de parfum commun à la création et à la modification (nom, famille olfactive, concentration, contenance, prix, pyramide olfactive, description, thème, image) ; actions de création réservées aux administrateurs (`verifierAdministrateur`) ; contrôle des données du formulaire ; bouton « Nouveau parfum » sur la collection, visible uniquement par un administrateur ; tests.

**Fichiers :**
- `src/Controleur/ControleurProduit.php` (`verifierAdministrateur`, `afficherFormulaireCreation`, `creerDepuisFormulaire`, `construireDepuisFormulaire`)
- `src/vue/produit/formulaire.php`
- `src/vue/produit/liste.php`

## 4. Formulaires en POST et mode debug

**Réalisé :** tous les formulaires (connexion, inscription, mise à jour du compte, parfum) envoyés en POST pour ne plus faire apparaître les mots de passe dans l'URL, et en GET lorsque le mode `debug` de `ConfigurationSite.ini` est activé ; variable `$debug` transmise à toutes les vues ; tests.

**Fichiers :**
- `src/Controleur/ControleurGenerique.php` (`afficherVue`)
- `src/vue/produit/formulaire.php`
- `src/vue/utilisateur/formulaireConnexion.php`
- `src/vue/utilisateur/formulaireCreation.php`
- `src/vue/utilisateur/formulaireMiseAJour.php`

## 5. Expiration de la session

**Réalisé :** la session est vidée après une durée d'inactivité définie dans `ConfigurationSite.ini` (`duree_expiration`, 30 minutes) ; lecture d'une clé absente de la session sans erreur ; tests.

**Fichiers :**
- `src/Modele/HTTP/Session.php` (`verifierDerniereActivite`)

## 6. Fiabilisation des commandes

**Réalisé :** création d'une commande et de ses lignes dans une transaction (annulée en cas d'erreur) et récupération de l'identifiant avec `lastInsertId` ; tests.

**Fichiers :**
- `src/Modele/Repository/CommandeRepository.php` (`creerCommande`)

## 7. Corrections et sécurité

**Réalisé :** restauration de `ConnexionUtilisateur` et des vues de détail écrasées lors d'une fusion ; rôle administrateur mis à jour en session après la modification de son propre compte et vérification plus sûre de ce rôle ; nom de l'image limité au nom de fichier (`basename`) ; correction des apostrophes affichées dans les messages flash ; erreur gérée si l'email validé est déjà utilisé ; correction du nom du fichier `ConfigurationBaseDeDonnees.ini`.

**Fichiers :**
- `src/Lib/ConnexionUtilisateur.php`
- `src/Controleur/ControleurUtilisateur.php` (`connecter`, `mettreAJour`)
- `src/Controleur/ControleurProduit.php`
- `src/Controleur/ControleurPanier.php`
- `src/Lib/VerificationEmail.php`
