# Contributions — EL HAROUAT Iliès

**Part du travail : 33 %**

---

## 1. Modèle et repository des parfums

**Réalisé :** création de la classe `Produit` (nom, famille olfactive, concentration, contenance, prix, pyramide olfactive tête / cœur / fond, description, thème, image) avec ses accesseurs ; création du `ProduitRepository` : récupération de tous les parfums, d'un parfum par son identifiant et de plusieurs parfums à partir d'une liste d'identifiants (utilisée par le coffret), construction d'un objet à partir d'une ligne SQL ; requêtes préparées.

**Fichiers :**
- `src/Modele/DataObject/Produit.php`
- `src/Modele/Repository/ProduitRepository.php`

## 2. Thèmes visuels et formes de flacon par parfum

**Réalisé :** un univers graphique propre à chaque parfum (Cuir de Minuit, Figue Nue, Brume d'Iris, Sel de Méditerranée, Encens Fumé, Néroli Solaire, plus un thème « classique ») : variables CSS de couleurs, polices, espacement, arrondis et motif de fond dans `themes.css`, forme du visuel propre à chaque flacon ; application du thème sur les cartes de la liste, sur la fiche détaillée et sur toute la page (classe `theme-…` transmise au gabarit via `themePage`).

**Fichiers :**
- `ressources/css/themes.css`
- `ressources/css/site.css`
- `src/vue/vueGenerale.php`
- `src/vue/produit/liste.php`
- `src/vue/produit/detail.php`
- `src/Controleur/ControleurProduit.php` (`afficherDetail`)

## 3. Rôle administrateur

**Réalisé :** ajout du rôle administrateur dans la session à la connexion et de la méthode `estAdministrateur()` ; liste des utilisateurs réservée aux administrateurs ; consultation d'un compte limitée à son propriétaire ou à un administrateur ; case « Administrateur » dans le formulaire d'inscription, visible et prise en compte uniquement si c'est un administrateur qui crée le compte ; lien d'administration dans le menu.

**Fichiers :**
- `src/Lib/ConnexionUtilisateur.php`
- `src/Controleur/ControleurUtilisateur.php`
- `src/vue/vueGenerale.php`
- `src/vue/utilisateur/formulaireCreation.php`

## 4. Mise à jour du compte

**Réalisé :** formulaire de modification (nom, prénom, email, nouveau mot de passe facultatif avec confirmation) ; vérification de l'ancien mot de passe (non demandée à un administrateur) ; vérification des droits côté serveur avec une méthode commune `recupererUtilisateurAutorise` ; changement d'email : la nouvelle adresse est mise en attente avec un nouveau nonce et un lien de validation est envoyé ; un administrateur peut donner ou retirer le rôle administrateur ; messages flash et redirections pour chaque cas d'erreur ; tests.

**Fichiers :**
- `src/Controleur/ControleurUtilisateur.php` (`afficherFormulaireMiseAJour`, `mettreAJour`, `recupererUtilisateurAutorise`)
- `src/vue/utilisateur/formulaireMiseAJour.php`
- `src/vue/utilisateur/detail.php`

## 5. Suppression du compte

**Réalisé :** suppression d'un compte par son propriétaire ou par un administrateur ; déconnexion automatique si l'utilisateur supprime son propre compte, retour à la liste des utilisateurs si c'est un administrateur ; tests.

**Fichiers :**
- `src/Controleur/ControleurUtilisateur.php` (`supprimer`)
- `src/vue/utilisateur/detail.php`

## 6. Modification et suppression des parfums par l'administrateur

**Réalisé :** modification et suppression d'un parfum, réservées aux administrateurs (vérification du rôle au début de chaque action) ; liste fermée des thèmes proposés dans le formulaire et contrôle du thème choisi ; boutons « Modifier » / « Supprimer » sur la fiche parfum visibles uniquement par un administrateur ; suppressions (parfum et compte) passées en formulaire POST au lieu de simples liens ; messages flash de succès et d'erreur (parfum inexistant, données invalides) et redirections ; tests.

**Fichiers :**
- `src/Controleur/ControleurProduit.php` (`afficherFormulaireMiseAJour`, `mettreAJour`, `supprimer`)
- `src/vue/produit/detail.php`
- `src/vue/utilisateur/detail.php`

## 7. README et documentation

**Réalisé :** rédaction du README (fonctionnalités, architecture, base de données, installation, répartition du travail, utilisation de l'IA) et du fichier des comptes de test.

**Fichiers :**
- `README.md`
- `IDENTIFIANTS`
- `PROMPTS_IMAGES.md`
