SET NAMES utf8mb4;
DROP TABLE IF EXISTS p_ligne_commande, p_commande, p_produit, p_utilisateur;

CREATE TABLE p_utilisateur (
  login         VARCHAR(64)  NOT NULL,
  nom           VARCHAR(64)  NOT NULL,
  prenom        VARCHAR(64)  NOT NULL,
  mdpHache      VARCHAR(256) NOT NULL,
  estAdmin      BOOLEAN      NOT NULL DEFAULT 0,
  email         VARCHAR(256) NULL DEFAULT NULL,
  emailAValider VARCHAR(256) NULL DEFAULT NULL,
  nonce         VARCHAR(32)  NULL DEFAULT NULL,
  PRIMARY KEY (login),
  UNIQUE KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE p_produit (
  id               INT NOT NULL AUTO_INCREMENT,
  nom              VARCHAR(64)  NOT NULL,
  familleOlfactive VARCHAR(64)  NOT NULL,
  concentration    VARCHAR(32)  NOT NULL,
  contenanceMl     INT          NOT NULL,
  prix             INT NOT NULL,
  notesTete        VARCHAR(255) NOT NULL,
  notesCoeur       VARCHAR(255) NOT NULL,
  notesFond        VARCHAR(255) NOT NULL,
  description      TEXT         NOT NULL,
  theme            VARCHAR(32)  NOT NULL DEFAULT 'classique',
  image            VARCHAR(128) NULL DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE p_commande (
  id               INT NOT NULL AUTO_INCREMENT,
  loginUtilisateur VARCHAR(64) NOT NULL,
  dateCommande     DATETIME    NOT NULL,
  PRIMARY KEY (id),
  KEY (loginUtilisateur),
  CONSTRAINT fk_commande_utilisateur FOREIGN KEY (loginUtilisateur)
    REFERENCES p_utilisateur (login) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE p_ligne_commande (
  id         INT NOT NULL AUTO_INCREMENT,
  idCommande INT NOT NULL,
  idProduit  INT NULL,
  nomProduit VARCHAR(64)  NOT NULL,
  prix       INT NOT NULL,
  PRIMARY KEY (id),
  KEY (idCommande), KEY (idProduit),
  CONSTRAINT fk_ligne_commande FOREIGN KEY (idCommande)
    REFERENCES p_commande (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_ligne_produit FOREIGN KEY (idProduit)
    REFERENCES p_produit (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO p_utilisateur (login, nom, prenom, mdpHache, estAdmin, email, emailAValider, nonce) VALUES
('admin',   'Sillage', 'Maison',  '$2y$10$TxViN6b5IVVvCsySuNoO..4DA8.mNFTQI3oC5PwxKLXoF5GjzzBgC',   1, 'admin.sillage@yopmail.com',   NULL, NULL),
('camille', 'Martin',  'Camille', '$2y$10$XkcTqCFYLhn3ANn28p1Vo.oo4LyK9WLWylmiQGom3F0lK/nsQl/X2',  0, 'camille.sillage@yopmail.com', NULL, NULL),
('nouveau', 'Durand',  'Sacha',   '$2y$10$Ko.Iryekk9scu/anMWclV.J92S9exc/6qNWIIm0BF6Z4RUnulKMEq', 0, NULL, 'sacha.sillage@yopmail.com', 'NonceDeDemonstrationNonValide000');

INSERT INTO p_produit (id, nom, familleOlfactive, concentration, contenanceMl, prix, notesTete, notesCoeur, notesFond, description, theme, image) VALUES
(1, 'Cuir de Minuit', 'Cuir ambré', 'Extrait de parfum', 50, 185,
 'Safran, poivre noir', 'Cuir souple, iris fumé', 'Ambre, labdanum, vanille noire',
 'Le parfum des heures tardives : un cuir patiné réchauffé par l''ambre, comme une veste noire qui garde la chaleur d''une nuit de fête.',
 'cuir-de-minuit', 'cuir-de-minuit.jpg'),
(2, 'Figue Nue', 'Vert fruité', 'Eau de parfum', 75, 128,
 'Feuille de figuier, bergamote', 'Lait de figue, fleur de coco', 'Bois de cèdre, musc blanc',
 'Une sieste à l''ombre d''un figuier en août : la sève verte de la feuille, la chair lactée du fruit mûr.',
 'figue-nue', 'figue-nue.jpg'),
(3, 'Brume d''Iris', 'Floral poudré', 'Eau de parfum', 50, 142,
 'Aldéhydes, poire', 'Iris pallida, violette', 'Musc poudré, ambrette',
 'Un voile de poudre au petit matin. L''iris, précieux et froid, s''adoucit lentement sur la peau comme une brume qui se lève.',
 'brume-iris', 'brume-iris.jpg'),
(4, 'Sel de Méditerranée', 'Aromatique marin', 'Eau de toilette', 100, 98,
 'Citron de Menton, embruns', 'Romarin, immortelle', 'Sel marin, bois flotté',
 'Le littoral entre Sète et Palavas : peau salée, garrigue chauffée au soleil, vent du large.',
 'sel-mediterranee', 'sel-mediterranee.jpg'),
(5, 'Encens Fumé', 'Boisé oriental', 'Extrait de parfum', 50, 168,
 'Encens, baies roses', 'Myrrhe, cyprès', 'Bois de gaïac, oud, braise',
 'Une chapelle de pierre où l''encens vient de brûler : fumée minérale, résines sombres et dernières braises.',
 'encens-fume', 'encens-fume.jpg'),
(6, 'Néroli Solaire', 'Hespéridé floral', 'Eau de parfum', 75, 115,
 'Orange amère, mandarine', 'Néroli, fleur d''oranger', 'Monoï, musc doré',
 'Midi sur une terrasse de Séville : fleur d''oranger gorgée de soleil et zestes qui pétillent.',
 'neroli-solaire', 'neroli-solaire.jpg');

INSERT INTO p_commande (id, loginUtilisateur, dateCommande) VALUES
(1, 'camille', '2026-10-03 18:42:00'),
(2, 'camille', '2026-11-05 12:10:00');
INSERT INTO p_ligne_commande (idCommande, idProduit, nomProduit, prix) VALUES
(1, 2, 'Figue Nue', 128),
(1, 4, 'Sel de Méditerranée', 98),
(2, 3, 'Brume d''Iris', 142);
