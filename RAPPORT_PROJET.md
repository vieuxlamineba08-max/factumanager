# 📋 RAPPORT COMPLET DU PROJET FACTUMANAGER

**Date**: 21 février 2026  
**Projet**: FactuManager - Système de Gestion de Facturation Professionnel  
**Framework**: Laravel 12.52.0 | **PHP**: 8.5.0 | **Base de Données**: MySQL  

---

## 📑 TABLE DES MATIÈRES
1. [Vue d'ensemble du projet](#vue-densemble)
2. [Analyse des acteurs et cas d'utilisation](#analyse-acteurs)
3. [Diagramme de classes](#diagramme-classes)
4. [Architecture de la base de données](#architecture-bdd)
5. [Spécifications détaillées des fonctionnalités](#specifications)
6. [Diagramme des cas d'utilisation](#diagramme-uc)
7. [Plan d'implémentation](#plan-implementation)

---

## 🎯 Vue d'ensemble du projet <a id="vue-densemble"></a>

### Objectif général
FactuManager est une **application web de gestion de facturation** destinée aux **entrepreneurs, petites et moyennes entreprises (PME)** qui ont besoin de :
- Gérer leurs clients professionnellement
- Créer et gérer facilement des factures
- Maintenir un inventaire de produits/services
- Suivre le statut de paiement des factures
- Disposer d'un dashboard analytique

### Valeur proposée
- **Simplicité**: Interface minimaliste et intuitive
- **Professionnalisme**: Design moderne et luxe
- **Fiabilité**: Gestion sécurisée des données financières
- **Efficacité**: Gain de temps dans la création de factures

### Stack technologique
| Composant | Technologie |
|-----------|-------------|
| Backend | Laravel 12 (PHP 8.5) |
| Frontend | Blade Templates + Tailwind CSS 4.0.7 |
| Base de données | MySQL 8.0+ |
| Authentification | Laravel Breeze |
| Styling | Tailwind CSS (Mode sombre inclus) |
| Architecture | MVC + RESTful API |

---

## 👥 Analyse des acteurs et cas d'utilisation <a id="analyse-acteurs"></a>

### 1. UTILISATEUR STANDARD (Entrepreneur/PME)

#### Profil
- Propriétaire de petite entreprise
- Responsable de la facturation
- Compétences informatiques basiques à intermédiaires
- Objectif: Simplifier la gestion des factures

#### Fonctionnalités principales

##### A. **Gestion des Clients**
| Fonctionnalité | Description | Détails |
|---|---|---|
| **Créer un client** | Ajouter un nouveau client | Nom, email, téléphone, adresse, ville, NINEA |
| **Consulter les clients** | Lister tous les clients | Liste paginée, recherche, filtrage |
| **Modifier un client** | Éditer les informations | Modification des coordonnées |
| **Supprimer un client** | Archiver ou supprimer | Conservation de l'historique des factures |
| **Voir l'historique** | Factures associées au client | Historique complet |

##### B. **Gestion des Produits/Services**
| Fonctionnalité | Description | Détails |
|---|---|---|
| **Créer un produit** | Ajouter une ligne de catalogue | Nom, description, prix unitaire, TVA |
| **Consulter les produits** | Lister le catalogue | Liste avec filtrage, recherche |
| **Modifier un produit** | Éditer les caractéristiques | Mise à jour du prix, description, TVA |
| **Supprimer un produit** | Retirer du catalogue | Optionnel: archivage |
| **Gestion des tarifs** | Définir TVA par produit | Flexible par produit ou projet |

##### C. **Gestion des Factures**
| Fonctionnalité | Description | Détails |
|---|---|---|
| **Créer une facture** | Nouvelle facture (brouillon) | Sélection client, ajout d'articles, calcul auto |
| **Ajouter des articles** | Intégrer produits/services | Quantité, prix unitaire, TVA |
| **Calcul automatique** | Total HT, TVA, TTC | Calcul en temps réel |
| **Visualiser la facture** | Aperçu avant envoi | Vue professionnelle |
| **Enregistrer en brouillon** | Sauvegarder sans validation | Modificable ultérieurement |
| **Valider et marquer envoyée** | Finaliser la facture | Passage: brouillon → envoyée |
| **Marquer comme payée** | Confirmer réception du paiement | Passage: envoyée → payée |
| **Annuler une facture** | Invalidation avec justification | Passage: * → annulée |
| **Supprimer une facture** | Suppression définitive | Uniquement brouillon |
| **Rechercher une facture** | Par numéro, client, date | Recherche multi-critères |
| **Filtrer par statut** | Afficher: envoyées, payées, annulées | Dashboard dynamique |

##### D. **Dashboard et Statistiques**
| Fonctionnalité | Description | Détails |
|---|---|---|
| **Vue d'ensemble** | Cards affichant KPIs | Total factures, chiffre d'affaires |
| **Factures en attente** | Liste factures non payées | Alertes visuelles |
| **Chiffre d'affaires** | Total mensuel/annuel | Par période |
| **Clients actifs** | Nombre et liste | Clients avec factures récentes |
| **Produits populaires** | Articles les plus vendus | Statistiques de vente |
| **Graphiques** | Visualisations de tendances | HT, TVA, TTC par période |

##### E. **Profil et Paramètres**
| Fonctionnalité | Description | Détails |
|---|---|---|
| **Modifier mon profil** | Éditer les informations | Nom, email, logo |
| **Changer le mot de passe** | Sécurité du compte | Validation forte |
| **Activer le mode sombre** | Thème visuel | Préférence utilisateur |
| **Télécharger les factures** | Export en PDF | Pour archivage/impression |

---

### 2. ADMINISTRATEUR SYSTÈME

#### Profil
- Gestionnaire de la plateforme
- Responsable de l'administration globale
- Compétences informatiques avancées
- Objectif: Administrer et monitorer le système

#### Fonctionnalités principales

| Fonctionnalité | Description | Détails |
|---|---|---|
| **Voir les utilisateurs** | Liste de tous les comptes | Filtrage par statut, création |
| **Créer un utilisateur** | Ajouter un compte | Email, password, rôle |
| **Modifier un utilisateur** | Éditer les droits | Changement de rôle |
| **Désactiver/Activer** | Contrôle d'accès | Blocage ou déblocage |
| **Consulter les logs** | Historique des actions | Audit trail |
| **Voir les statistiques globales** | Agrégat de tous les utilisateurs | Total factures, utilisateurs actifs |
| **Gérer les paramètres** | Configuration du système | Devise, TVA par défaut |
| **Générer des rapports** | Export de données | PDF, Excel |
| **Voir les factures de tous les utilisateurs** | Audit complet | Par utilisateur |

---

### 3. CLIENT (Utilisateur avec factures)

#### Profil
- Bénéficiaire des factures
- Accès en lecture seule (optionnel)
- Peut consulter ses factures

#### Fonctionnalités principales

| Fonctionnalité | Description | Détails |
|---|---|---|
| **Consulter mes factures** | Voir factures générées | Sans création de compte |
| **Télécharger facture** | Export PDF | Direct sans connexion |
| **Vérifier le statut** | Payée/impayée | Transparent |

> **Note**: Cette fonction peut être optionnelle (lien public/partage)

---

## 📊 Diagramme de classes <a id="diagramme-classes"></a>

### Structure UML du domaine

```
┌─────────────────────────────────────────────────────────────┐
│                         User                                 │
├─────────────────────────────────────────────────────────────┤
│ - id: int (PK)                                               │
│ - name: string                                               │
│ - email: string (UNIQUE)                                     │
│ - password: string (hashed)                                  │
│ - role: enum ['admin', 'user']                               │
│ - email_verified_at: timestamp                               │
│ - created_at: timestamp                                      │
│ - updated_at: timestamp                                      │
├─────────────────────────────────────────────────────────────┤
│ + isAdmin(): bool                                            │
│ + isUser(): bool                                             │
│ + clients(): HasMany<Client>                                 │
│ + products(): HasMany<Product>                               │
│ + invoices(): HasMany<Invoice>                               │
└─────────────────────────────────────────────────────────────┘
         ▲                          ▲                    ▲
         │ 1 owns                   │ 1 creates         │ 1 creates
         │                          │                   │
         │                          │                   │
    ┌────┴──────────┐       ┌──────┴──────────┐   ┌────┴────────────┐
    │    Client     │       │    Product      │   │    Invoice      │
    ├───────────────┤       ├─────────────────┤   ├─────────────────┤
    │ - id: int(PK) │       │ - id: int (PK)  │   │ - id: int (PK)  │
    │ - user_id:FK  │       │ - user_id: FK   │   │ - user_id: FK   │
    │ - nom: string │       │ - nom: string   │   │ - client_id: FK │
    │ - email: str  │       │ - desc: string  │   │ - numero: str   │
    │ - telephone   │       │ - prix_unit: dc │   │ - date_fact: dt │
    │ - adresse     │       │ - unite: string │   │ - date_ech: dt  │
    │ - ville       │       │ - tva: decimal  │   │ - statut: enum  │
    │ - ninea       │       │ - created_at    │   │ - total_ht: dc  │
    │ - created_at  │       │ - updated_at    │   │ - total_tva: dc │
    │ - updated_at  │       └─────────────────┘   │ - total_ttc: dc │
    ├───────────────┤               ▲             │ - notes: text   │
    │ + user():     │               │             │ - created_at    │
    │  BelongsTo    │               │ 0..* uses   │ - updated_at    │
    │ + invoices(): │               │             ├─────────────────┤
    │  HasMany      │               │             │ + user():       │
    └───────────────┘               │             │  BelongsTo      │
             ▲                       │             │ + client():     │
             │                       │             │  BelongsTo      │
             │ 1..* created by       │             │ + items():      │
             │                       │             │  HasMany        │
         ┌───┴────────────────────┐  │             │ + getTotalHT()  │
         │  InvoiceItem           │  │             │ + getTotalTVA() │
         ├────────────────────────┤  │             │ + getTotalTTC() │
         │ - id: int (PK)         │  │             │ + calculateTots │
         │ - invoice_id: FK       │◄─┤             │ + isPaid()      │
         │ - product_id: FK◄──────┼──┘             │ + isDraft()     │
         │ - description: string  │                │ + isCancelled() │
         │ - quantite: int        │                └─────────────────┘
         │ - prix_unitaire: dc    │
         │ - tva: decimal         │     ┌─────────────────────────────┐
         │ - total_ht: decimal    │     │  Statuts valides            │
         │ - total_ttc: decimal   │     ├─────────────────────────────┤
         │ - created_at: timestamp│     │ • brouillon (non envoyée)   │
         │ - updated_at: timestamp│     │ • envoyée (en attente paiement)
         ├────────────────────────┤     │ • payée (complètement payée)│
         │ + invoice():           │     │ • annulée (invalidée)       │
         │  BelongsTo             │     └─────────────────────────────┘
         │ + product():           │
         │ BelongsTo              │
         │ + calculateSubtotal()  │
         └────────────────────────┘
```

### Relations entre entités

```
User (1) ──────── (N) Client
User (1) ──────── (N) Product
User (1) ──────── (N) Invoice

Client (1) ─────── (N) Invoice
Invoice (1) ────── (N) InvoiceItem
Product (1) ────── (N) InvoiceItem

Contraintes d'intégrité:
├─ CASCADE DELETE: User → Client, Product, Invoice
├─ CASCADE DELETE: Client → Invoice
├─ CASCADE DELETE: Invoice → InvoiceItem
└─ SET NULL: Product → InvoiceItem (historique)
```

---

## 🗄️ Architecture de la base de données <a id="architecture-bdd"></a>

### Table: users

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_role (role)
);
```

**Clés**:
- `id`: Identifiant unique auto-incrémentant
- `email`: Email unique pour authentification
- `role`: Énumération pour contrôle d'accès

**Données sample**:
```
id | name        | email          | role  | created_at
1  | Admin User  | admin@fcm.com  | admin | 2026-02-20
2  | John Smith  | john@email.com | user  | 2026-02-20
3  | Jane Doe    | jane@email.com | user  | 2026-02-21
```

---

### Table: clients

```sql
CREATE TABLE clients (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NULL,
    telephone VARCHAR(20) NULL,
    adresse TEXT NULL,
    ville VARCHAR(100) NULL,
    ninea VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_nom (nom),
    UNIQUE KEY unique_user_ninea (user_id, ninea)
);
```

**Description des champs**:
- `nom`: Nom legal de l'entreprise ou personne
- `email`: Email de contact
- `telephone`: Numéro de téléphone
- `adresse`: Adresse complète
- `ville`: Ville de résidence
- `ninea`: Numéro d'Identification Nationale pour les Entreprises (Senegal)

**Données sample**:
```
id | user_id | nom                  | email               | telephone     | ninea
1  | 2       | Acme Corp            | contact@acme.com    | +221775123456 | 12345678
2  | 2       | Tech Solutions Ltd   | info@techsol.sn     | +221778654321 | 87654321
3  | 3       | Digital Agency Inc   | hello@digital.sn    | +221781234567 | 11223344
```

---

### Table: products

```sql
CREATE TABLE products (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    nom VARCHAR(255) NOT NULL,
    description TEXT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    unite VARCHAR(50) DEFAULT 'unité',
    tva DECIMAL(5, 2) DEFAULT 20.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_nom (nom),
    UNIQUE KEY unique_user_product (user_id, nom)
);
```

**Description des champs**:
- `nom`: Nom du produit ou service
- `description`: Détails additionnels
- `prix_unitaire`: Prix initial en devise de base
- `unite`: Unité de facturation (unité, heure, jour, mois, etc.)
- `tva`: Taux de TVA en pourcentage (défaut: 20%)

**Données sample**:
```
id | user_id | nom                | prix_unitaire | unite   | tva
1  | 2       | Consultation (h)   | 50.00         | heure   | 18.00
2  | 2       | Développement (j)  | 350.00        | jour    | 18.00
3  | 2       | Design graphique   | 200.00        | unité   | 18.00
4  | 3       | Service A          | 100.00        | mois    | 20.00
```

---

### Table: invoices

```sql
CREATE TABLE invoices (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    client_id BIGINT UNSIGNED NOT NULL,
    numero VARCHAR(50) NOT NULL UNIQUE,
    date_facture DATE NOT NULL,
    date_echeance DATE NOT NULL,
    statut ENUM('brouillon', 'envoyée', 'payée', 'annulée') DEFAULT 'brouillon',
    total_ht DECIMAL(12, 2) DEFAULT 0,
    total_tva DECIMAL(12, 2) DEFAULT 0,
    total_ttc DECIMAL(12, 2) DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_client_id (client_id),
    INDEX idx_numero (numero),
    INDEX idx_statut (statut),
    INDEX idx_date_facture (date_facture),
    FULLTEXT INDEX ft_numero_notes (numero, notes)
);
```

**Description des champs**:
- `numero`: Numéro unique de facturation (ex: FAC-2026-001)
- `date_facture`: Date d'émission
- `date_echeance`: Date limite de paiement
- `statut`: État actuel de la facture
- `total_ht`: Total Hors Taxes (somme des montants HT)
- `total_tva`: Total TVA (somme des TVAs)
- `total_ttc`: Total TTC (HT + TVA)
- `notes`: Remarques ou conditions spéciales

**Données sample**:
```
id | user_id | client_id | numero    | date_facture | date_echeance | statut   | total_ht | total_tva | total_ttc
1  | 2       | 1         | FAC-001   | 2026-02-15   | 2026-03-15    | payée    | 1000.00  | 200.00    | 1200.00
2  | 2       | 2         | FAC-002   | 2026-02-20   | 2026-03-20    | envoyée  | 1500.00  | 270.00    | 1770.00
3  | 3       | 3         | FAC-001   | 2026-02-18   | 2026-03-18    | brouillon| 500.00   | 100.00    | 600.00
```

**Énumération des statuts**:
```
┌──────────────┬────────────────────────────────────┐
│ Statut       │ Description                        │
├──────────────┼────────────────────────────────────┤
│ brouillon    │ Non finalisée, modifiable          │
│ envoyée      │ Envoyée au client, en attente pmt  │
│ payée        │ Paiement reçu intégralement        │
│ annulée      │ Invalidée, ne compte pas revenue   │
└──────────────┴────────────────────────────────────┘
```

---

### Table: invoice_items

```sql
CREATE TABLE invoice_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    invoice_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NULL,
    description VARCHAR(255) NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    tva DECIMAL(5, 2) DEFAULT 20.00,
    total_ht DECIMAL(12, 2) NOT NULL,
    total_ttc DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    INDEX idx_invoice_id (invoice_id),
    INDEX idx_product_id (product_id)
);
```

**Description des champs**:
- `invoice_id`: Référence à la facture parente
- `product_id`: Référence optionnelle au produit catalogue (NULL = article personnalisé)
- `description`: Libellé affiché sur la facture
- `quantite`: Nombre d'unités
- `prix_unitaire`: Prix à l'unité (pour cette facture)
- `tva`: Taux TVA (sauvegardé pour historique)
- `total_ht`: Sous-total HT (quantite × prix_unitaire)
- `total_ttc`: Total avec TVA

**Données sample**:
```
id | invoice_id | product_id | description            | quantite | prix_unitaire | tva   | total_ht | total_ttc
1  | 1          | 1          | Consultation (10h)     | 10       | 50.00         | 18.00 | 500.00   | 590.00
2  | 1          | 2          | Développement (2j)     | 2        | 350.00        | 18.00 | 700.00   | 826.00
3  | 2          | NULL       | Article personnalisé   | 1        | 1500.00       | 18.00 | 1500.00  | 1770.00
```

---

### Diagramme d'entité-relation (ER)

```
┌──────────┐         ┌─────────────┐        ┌──────────┐
│  users   │◄────────│  clients    │────────►│ invoices │
│ (1------N)         │ (N------1)  │        │ (1------N)
└──────────┘         └─────────────┘        └──────────┘
     ▲                                            │
     │                                            │ (1------N)
     │                 ┌──────────────────────────┘
     │                 │
     │                 ▼
     │            ┌──────────────────┐
     │            │ invoice_items    │
     │            │ (N------1)       │
     │            └──────────────────┘
     │                 ▲
     │                 │ (N------1)
     └─────┬───────────┘
           │
       ┌───┴──────────┐
       │  products    │
       │ (1------N)   │
       └──────────────┘

Cardinalités:
├─ User:1 ──── N:Clients
├─ User:1 ──── N:Products
├─ User:1 ──── N:Invoices
├─ Client:1 ── N:Invoices
├─ Invoice:1 ─ N:InvoiceItems
└─ Product:1 ─ N:InvoiceItems
```

---

## 🎯 Spécifications détaillées des fonctionnalités <a id="specifications"></a>

### A. MODULE DE GESTION DES CLIENTS

#### UC-CLI-001: Créer un client

```
Acteur: Utilisateur Standard
Préconditions: Utilisateur authentifié

Scénario nominal:
1. Utilisateur clique sur "Ajouter un client"
2. Système affiche le formulaire d'ajout
3. Utilisateur saisit:
   - Nom (obligatoire)
   - Email (optionnel, unique)
   - Téléphone (optionnel)
   - Adresse (optionnel)
   - Ville (optionnel)
   - NINEA (optionnel, unique par utilisateur)
4. Utilisateur clique "Enregistrer"
5. Système valide les données
6. Système crée le client
7. Système affiche un message de succès
8. Système redirige vers la liste des clients

Validations:
├─ Nom: longueur 2-255 caractères, requis
├─ Email: format valide, unique
├─ Téléphone: optionnel, format télephonique
├─ Adresse: max 500 caractères
├─ Ville: max 100 caractères
└─ NINEA: max 50 caractères

Messages d'erreur:
├─ "Le nom est requis"
├─ "Cet email est déjà associé à un client"
├─ "Format email invalide"
└─ "Ce NINEA existe déjà"
```

#### UC-CLI-002: Consulter les clients

```
Acteur: Utilisateur Standard
Préconditions: Utilisateur authentifié, a des clients

Scénario nominal:
1. Utilisateur clique sur "Mes clients"
2. Système affiche la liste paginée des clients
3. Système affiche pour chaque client:
   - Nom
   - Email
   - Téléphone
   - Nombre de factures
   - Date d'ajout
   - Actions (modifier, supprimer, voir factures)
4. Utilisateur peut:
   - Rechercher par nom ou email
   - Trier par colonne
   - Filtrer par nombre de factures
   - Voir 10/25/50 clients par page

Affichage:
├─ Tableau avec colonnes: Nom, Email, Téléphone, Factures, Actions
├─ Pagination: 25 clients par défaut
├─ Recherche en temps réel (filtrage côté client)
└─ Tri ascendant/descendant par colonne
```

#### UC-CLI-003: Modifier un client

```
Acteur: Utilisateur Standard
Préconditions: Client existe

Scénario nominal:
1. Utilisateur clique sur "Modifier" pour un client
2. Système affiche le formulaire prérempli
3. Utilisateur modifie les champs
4. Utilisateur clique "Enregistrer"
5. Système valide et met à jour
6. Système affiche message de succès
7. Utilisateur est redirigé

Validation: Identiques à UC-CLI-001
Historique: Aucune trace conservée des modifications
```

#### UC-CLI-004: Supprimer un client

```
Acteur: Utilisateur Standard
Préconditions: Client sans factures ou confirmation requise

Scénario nominal (sans factures):
1. Utilisateur clique sur "Supprimer"
2. Système affiche confirmation
3. Utilisateur confirme
4. Système supprime le client
5. Message de succès

Scénario alternatif (avec factures):
1. Utilisateur clique sur "Supprimer"
2. Système affiche: "Le client a 5 factures. Continuer?"
3. Utilisateur peut:
   a) Archiver: Client inactive, conserve factures
   b) Supprimer: Suppression en cascade
4. Système exécute l'action

Archivage:
├─ Client marqué comme inactif
├─ Conserve historique des factures
└─ Non affiché dans la liste par défaut
```

---

### B. MODULE DE GESTION DES PRODUITS

#### UC-PRD-001: Créer un produit

```
Acteur: Utilisateur Standard
Préconditions: Utilisateur authentifié

Scénario nominal:
1. Utilisateur clique sur "Ajouter un produit"
2. Système affiche le formulaire
3. Utilisateur saisit:
   - Nom (obligatoire)
   - Description (optionnel)
   - Prix unitaire (obligatoire, > 0)
   - Unité (optionnel, défaut: "unité")
   - TVA (optionnel, défaut: 20%)
4. Utilisateur clique "Enregistrer"
5. Système crée le produit
6. Message de succès

Validations:
├─ Nom: requis, 2-255 caractères, unique par utilisateur
├─ Description: max 1000 caractères
├─ Prix: décimal 10,2, > 0, requis
├─ Unité: max 50 caractères
└─ TVA: décimal 5,2, 0-100%

Types d'unités proposées:
├─ unité
├─ heure
├─ jour
├─ mois
├─ kg
├─ litre
└─ m²
```

#### UC-PRD-002: Consulter les produits

```
Acteur: Utilisateur Standard
Préconditions: Utilisateur authentifié

Affichage:
├─ Tableau: Nom, Prix, Unité, TVA, Actions
├─ Recherche par nom
├─ Tri par prix
└─ Stats: Total produits, prix moyen, min/max

Affordances:
├─ Modifier
├─ Dupliquer
├─ Supprimer
└─ Voir utilisation (factures)
```

---

### C. MODULE DE GESTION DES FACTURES

#### UC-FAC-001: Créer une facture

```
Acteur: Utilisateur Standard
Préconditions: Au moins 1 client existe

Scénario nominal (mode pas-à-pas):

ÉTAPE 1: Sélection du client
├─ Affiche liste des clients
├─ Recherche possible
└─ Sélection du client

ÉTAPE 2: Configuration de la facture
├─ Numéro: Générée automatiquement (FAC-2026-XXX)
├─ Date facture: Date du jour (modifiable)
├─ Date échéance: +30 jours (modifiable)
└─ Notes: Conditions spéciales (optionnel)

ÉTAPE 3: Ajout d'articles
├─ Bouton "Ajouter un article"
├─ Pour chaque article:
│  ├─ Sélectionner produit (dropdown) OU saisir manuel
│  ├─ Si produit: auto-populate prix et TVA
│  ├─ Quantité (entier > 0)
│  ├─ Prix unitaire (modifiable)
│  ├─ TVA (modifiable)
│  └─ Calcul automatique: Total HT et TTC
├─ Affichage temps réel:
│  ├─ Total HT
│  ├─ Total TVA
│  └─ Total TTC
└─ Bouton "Ajouter article" répétable

ÉTAPE 4: Validation et enregistrement
├─ Aperçu de la facture complète
├─ Possibilité d'éditer champ
├─ Boutons:
│  ├─ "Enregistrer en brouillon"
│  ├─ "Enregistrer et marquer envoyée"
│  └─ "Annuler"
└─ Redirection vers vue détail

Validations:
├─ Client sélectionné
├─ Au moins 1 article
├─ Pas d'articles avec quantité = 0
├─ Tous prix > 0
└─ TVA entre 0-100%

Calculs:
├─ Par article:
│  └─ total_ht = quantite × prix_unitaire
│  └─ tva_item = total_ht × (tva/100)
│  └─ total_ttc = total_ht + tva_item
└─ Par facture:
   ├─ total_ht = Σ(article.total_ht)
   ├─ total_tva = Σ(article.tva_item)
   └─ total_ttc = total_ht + total_tva
```

#### UC-FAC-002: Modifier une facture

```
Statuts modifiables:
├─ brouillon: Toutes les modifications possibles
├─ envoyée: Modification possible (alerte affichée)
├─ payée: Lecture seule (archivée)
└─ annulée: Lecture seule

Modifications possibles:
├─ Ajouter/supprimer un article (brouillon)
├─ Modifier quantité (brouillon)
├─ Modifier prix (brouillon)
├─ Modifier notes (tous)
└─ Mettre à jour date échéance (brouillon/envoyée)

Alerte si envoyée:
"Cette facture a déjà été envoyée au client.
Toute modification génèrera une correction."
```

#### UC-FAC-003: Valider et envoyer une facture

```
Acteur: Utilisateur Standard
Préconditions: Facture en brouillon

Scénario:
1. Utilisateur clique sur "Marquer comme envoyée"
2. Système affiche l'aperçu final
3. Utilisateur peut imprimer/télécharger PDF
4. Utilisateur clique "Confirmer envoi"
5. Système change statut: brouillon → envoyée
6. Système enregistre date_envoi
7. Message de confirmation
8. Optionnel: Suggestion d'envoyer email au client

Précautions:
├─ Revérification des calculs
├─ Vérification client a email (optionnel)
└─ Sauvegarde avant passage à envoyée
```

#### UC-FAC-004: Marquer comme payée

```
Acteur: Utilisateur Standard
Préconditions: Facture statut "envoyée"

Scénario:
1. Utilisateur clique sur "Marquer comme payée"
2. Système affiche formulaire:
   - Date de paiement (défaut: aujourd'hui)
   - Montant (prérempli: TTC)
   - Mode de paiement (optionnel)
3. Utilisateur confirme
4. Système change statut: envoyée → payée
5. Message de confirmation

Notes:
├─ Possibilité de paiement partiel (optionnel)
├─ Conserve trace de la date et montant
└─ Impacte les statistiques de dashboard
```

#### UC-FAC-005: Annuler une facture

```
Acteur: Utilisateur Standard
Préconditions: Facture statut ≠ annulée

Scénario:
1. Utilisateur clique sur "Annuler"
2. Système demande:
   - Raison (dropdown: erreur, client, autre)
   - Observations optionnelles
3. Utilisateur valide
4. Système change statut: * → annulée
5. Conserve facture en historique

Effets:
├─ Facture ne compte pas dans revenus (dashboard)
├─ Client ne reçoit pas notification
└─ Traçabilité conservée pour audit
```

#### UC-FAC-006: Consulter les factures

```
Acteur: Utilisateur Standard
Préconditions: Utilisateur authentifié

Affichage (Liste):
├─ Tableau avec colonnes:
│  ├─ Numéro (cliquable)
│  ├─ Client
│  ├─ Date facture
│  ├─ Date échéance
│  ├─ Statut (badge coloré)
│  ├─ Total TTC
│  └─ Actions (modifier, voir, télécharger, supprimer)
├─ Pagination: 25 par page
├─ Recherche: Par numéro, client, date
├─ Filtres:
│  ├─ Par statut (multi-select)
│  ├─ Par date (date_from, date_to)
│  ├─ Par client
│  └─ Par montant (min/max)
└─ Tri: Numéro, date, montant

Statuts affichage (badges colorés):
├─ brouillon: gris
├─ envoyée: bleu
├─ payée: vert
└─ annulée: rouge

Affichage (Détail):
└─ En-tête:
   ├─ Numéro, dates, statut
   ├─ Informations client (nom, email, téléphone)
   └─ Montants (HT, TVA, TTC)
└─ Articles:
   └─ Tableau: Description, Quantité, PU, TVA%, Total
└─ Notes
└─ Actions contextuelles (boutons visibles selon statut)
```

#### UC-FAC-007: Télécharger une facture (PDF)

```
Acteur: Utilisateur Standard
Préconditions: Facture créée

Scénario:
1. Utilisateur clique sur "Télécharger PDF"
2. Système génère PDF avec:
   - Logo/en-tête du vendeur (optionnel)
   - Informations facture (numéro, dates)
   - Données client
   - Tableau des articles
   - Totaux (HT, TVA, TTC)
   - Notes
   - Pied de page (optionnel)
3. Système télécharge fichier: FAC-{numero}.pdf
4. Ouverture du fichier ou sauvegarde

Mise en page:
├─ Format A4 paysage/portrait
├─ Design professionnel minimaliste
├─ Thème couleur cohérent avec l'app
└─ QR code de paiement (optionnel futur)
```

#### UC-FAC-008: Supprimer une facture

```
Préconditions: Statut = brouillon uniquement

Scénario:
1. Utilisateur clique sur "Supprimer"
2. Système demande confirmation
3. Utilisateur confirme
4. Système supprime définitivement

Restrictions:
├─ Impossible si statut ≠ brouillon
├─ Impossible si facture a items associées
└─ Suppression en cascade des items
```

---

### D. MODULE DASHBOARD ET STATISTIQUES

#### UC-DAH-001: Voir le dashboard principal

```
Acteur: Utilisateur Standard
Préconditions: Utilisateur authentifié

Affichage (Cards KPI):
├─ Card 1: Chiffre d'affaires (TTC) ce mois
│  └─ Valeur TTC des factures payées + envoyées
├─ Card 2: Factures en attente
│  └─ Nombre factures statut "envoyée"
├─ Card 3: Clients actifs
│  └─ Nombre clients ayant au moins 1 facture ce mois
├─ Card 4: Montant à recevoir
│  └─ Total TTC factures statut "envoyée" (non payées)
└─ Card 5: (Optionnel) Produits populaires
   └─ Top 3 produits par utilisation

Affichage (Graphiques):
├─ Factures par statut: Donut chart
│  └─ brouillon, envoyée, payée, annulée
├─ Évolution revenue: Line chart
│  └─ Revenus mensuels derniers 12 mois
├─ Clients par factures: Bar chart
│  └─ Clients ordonnés par montant total
└─ Produits utilisés: Bar chart
   └─ Produits par nombre d'utilisations

Affichage (Listes):
├─ Dernières factures (5 dernières)
│  └─ Numéro, client, date, statut, montant
├─ Factures non payées
│  └─ Avec alerte si passé date échéance
└─ Clients récents (5 derniers)
   └─ Nom, email, date ajout

Filtres temporels:
├─ Aujourd'hui
├─ Ce mois
├─ Cette année
└─ Personnalisé (date_from, date_to)

Interaction:
├─ Clique sur card → vue détaillée
├─ Clique sur graphique → liste filtrée
└─ Clique sur item liste → détail
```

---

### E. MODULE D'ADMINISTRATION

#### UC-ADM-001: Gérer les utilisateurs (Admin)

```
Acteur: Administrateur
Préconditions: role = 'admin'

Fonctionnalités:
├─ Voir liste utilisateurs: Nom, email, role, créé, actions
├─ Créer utilisateur:
│  ├─ Nom, Email (unique)
│  ├─ Mot de passe temporaire (généré, envoyé)
│  ├─ Assigner rôle: admin ou user
│  └─ Activation immédiate
├─ Modifier utilisateur:
│  ├─ Changer rôle
│  ├─ Réinitialiser mot de passe
│  └─ Désactiver/activer
├─ Supprimer utilisateur:
│  ├─ Archive ou suppression définitive
│  ├─ Choix du devenir données (supprimer/archiver)
│  └─ Confirmation requise
└─ Voir statistiques utilisateur:
   ├─ Nombre factures
   ├─ Revenue total
   └─ Dernière activité

Affichage des droits:
├─ Admin: Accès complet, gestion utilisateurs
└─ User: Accès à ses données seules
```

#### UC-ADM-002: Voir les logs d'audit (Admin)

```
Acteur: Administrateur
Préconditions: role = 'admin'

Tableau des logs:
├─ Date/heure action
├─ Utilisateur
├─ Type d'action (créé, modifié, supprimé, vue)
├─ Entité (facture, client, produit)
├─ Détails des modifications

Recherche/Filtres:
├─ Par utilisateur
├─ Par période
├─ Par type d'action
└─ Par entité

Usages:
├─ Audit trail complet
├─ Traçabilité des données sensibles (factures)
└─ Détection d'abus
```

---

## 🎨 Diagramme des cas d'utilisation <a id="diagramme-uc"></a>

```
                           ┌─────────────────────────────────────┐
                           │     FACTUMANAGER SYSTEM             │
                           └─────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────────┐
│                         USER STANDARD                                     │
└──────────────────────────────────────────────────────────────────────────┘

          ┌─────────────┐
          │Use Standard │
          └─────────────┘
                │
        ┌───────┼──────────────────────────────────────────┐
        │       │                                          │
        ▼       ▼                                          ▼
    ┌─────────────────────┐                    ┌──────────────────────┐
    │  Gestion Clients    │                    │ Gestion Produits     │
    ├─────────────────────┤                    ├──────────────────────┤
    │ • Créer             │                    │ • Créer              │
    │ • Lister            │                    │ • Lister             │
    │ • Modifier          │                    │ • Modifier           │
    │ • Supprimer/Archive │                    │ • Supprimer          │
    │ • Voir factures     │                    │ • Voir utilisation   │
    └─────────────────────┘                    └──────────────────────┘
        │                                              │
        │                                              │
        └──────────────────────┬───────────────────────┘
                               │
                    ┌──────────▼─────────┐
                    │Gestion Factures  │
                    ├──────────────────┤
                    │ • Créer           │
                    │ • Lister          │
                    │ • Modifier        │
                    │ • Valider/Envoyer │
                    │ • Marquer payée   │
                    │ • Annuler         │
                    │ • Supprimer       │
                    │ • Télécharger PDF │
                    └──────────────────┘
                               │
                    ┌──────────▼─────────┐
                    │     Dashboard      │
                    ├──────────────────┤
                    │ • Voir KPIs       │
                    │ • Voir graphiques │
                    │ • Lister factures │
                    │ • Lister clients  │
                    └──────────────────┘

┌──────────────────────────────────────────────────────────────────────────┐
│                        ADMINISTRATOR                                      │
└──────────────────────────────────────────────────────────────────────────┘

          ┌────────────────┐
          │ Administrator  │
          └────────────────┘
                  │
         ┌────────┼─────────┐
         │        │         │
         ▼        ▼         ▼
    ┌─────────┐  ┌──────────────┐  ┌──────────────┐
    │Gestion  │  │  Consultations│  │  Paramètres  │
    │Utilisateurs
    ├─────────┤  ├──────────────┤  ├──────────────┤
    │ • Créer │  │ • Logs audit  │  │ • Config sys │
    │ • Lister│  │ • Statistiques│  │ • TVA défaut │
    │ • Modif │  │ • Rapports    │  │ • Devise     │
    │ • Suppr │  │              │  │ • Sécurité   │
    │ • Assign│  └──────────────┘  └──────────────┘
    │  Rôle  │
    └─────────┘
```

---

## 🏗️ Plan d'implémentation <a id="plan-implementation"></a>

### Phase 1: Foundation (Semaines 1-2)
**État**: ✅ COMPLIÉ

- [x] Initialisation du projet Laravel
- [x] Configuration base de données MySQL
- [x] Scaffolding authentification (Breeze)
- [x] Création migrations:
  - [x] Clients table
  - [x] Products table
  - [x] Invoices table
  - [x] InvoiceItems table
- [x] Création modèles Eloquent
- [x] Relations entre entités
- [x] Ajout colonne `role` à users

### Phase 2: Frontend & Modules CRUD (Semaines 3-4)
**État**: 🔄 EN COURS

#### ✅ Complété:
- [x] Layout global (Blade templates)
- [x] Navigation principale
- [x] Homepage professionnelle
- [x] Dashboard structure
- [x] Authentification UI

#### 🔄 À faire:
- [ ] Gestion Clients:
  - [ ] Vue liste clients
  - [ ] Formulaire créer/modifier client
  - [ ] Recherche et filtrage
  - [ ] Suppression avec confirmation
  
- [ ] Gestion Produits:
  - [ ] Vue liste produits
  - [ ] Formulaire créer/modifier produit
  - [ ] Recherche et tri
  - [ ] Suppression
  
- [ ] Gestion Factures:
  - [ ] Vue liste factures
  - [ ] Assistant de création (multiétape)
  - [ ] Formulaire d'édition
  - [ ] Aperçu avant validation
  - [ ] Actions (envoyer, payer, annuler)
  
- [ ] Dashboard amélioré:
  - [ ] Cards KPI
  - [ ] Graphiques (Chart.js ou Livewire)
  - [ ] Listes dynamiques
  - [ ] Filtres temporels

### Phase 3: Fonctionnalités avancées (Semaines 5-6)

#### Génération PDF:
- [ ] Installation DomPDF
- [ ] Template facture PDF
- [ ] Téléchargement facture
- [ ] Archivage documents

#### Exports et Rapports:
- [ ] Export factures CSV/Excel
- [ ] Rapport mensuel/annuel
- [ ] Analyse financière
- [ ] Logs d'audit

#### Optimisations:
- [ ] Pagination pages lourdes
- [ ] Caching résultats
- [ ] Indexation base données
- [ ] Requêtes optimisées (N+1)

### Phase 4: Administration (Semaine 7)

- [ ] Panneau admin interface
- [ ] Gestion utilisateurs (CRUD)
- [ ] Assigner rôles
- [ ] Logs d'audit view
- [ ] Configuration système

### Phase 5: Polish & Déploiement (Semaine 8)

- [ ] Tests unitaires & feature
- [ ] Sécurité (injection SQL, XSS, CSRF)
- [ ] Responsive design validation
- [ ] Performance testing
- [ ] SEO (if public)
- [ ] Documentation API
- [ ] Déploiement production
- [ ] Sauvegarde données
- [ ] Monitoring

---

## 📋 Checklist des fonctionnalités manquantes

D'après l'analyse, les fonctionnalités suivantes devront être implémentées:

```markdown
### Priorité HAUTE (MVP)
- [ ] Routes CRUD Clients
- [ ] Routes CRUD Produits
- [ ] Routes CRUD Factures (créer, lister, afficher)
- [ ] Actions facture (envoyée, payée, annulée)
- [ ] Dashboard avec KPIs
- [ ] Authentification workflow complet
- [ ] Tests authentification

### Priorité MOYENNE (Enhancement)
- [ ] Génération PDF factures
- [ ] Export données (CSV/Excel)
- [ ] Recherche/filtrage avancée
- [ ] Graphiques dashboard
- [ ] Pagination maîtrisée
- [ ] Messages flash intelligents
- [ ] Validation client-side

### Priorité BASSE (Nice-to-have)
- [ ] Emails (notifications)
- [ ] API REST publique
- [ ] Mobile app
- [ ] Multi-devises
- [ ] Paiements intégrés (Stripe)
- [ ] Imports données
- [ ] White-label setup
```

---

## 📈 Métriques et KPIs

### Dashboard Utilisateur:
```
┌─ Vue d'ensemble mensuelle:
│  ├─ Revenue total TTC
│  ├─ Nombre factures
│  ├─ Nombre clients
│  └─ Taux paiement (%)
│
├─ Tendances:
│  ├─ Revenue vs mois précédent
│  ├─ Factures vs mois précédent
│  └─ Nouveaux clients vs mois précédent
│
└─ Alertes:
   ├─ Factures impayées
   ├─ Factures datepassées
   └─ Clients inactifs
```

### Admin Dashboard:
```
┌─ Statistiques globales:
│  ├─ Nombre utilisateurs
│  ├─ Utilisateurs actifs (derniers 30j)
│  ├─ Revenue totale plateforme
│  └─ Nombre factures (toutes)
│
├─ Santé système:
│  ├─ Disponibilité
│  ├─ Temps réponse moyen
│  ├─ Taille base données
│  └─ Logs d'erreur
│
└─ Activité:
   ├─ Utilisateurs actifs (graph)
   ├─ Factures créées (graph)
   └─ Connexions par jour
```

---

## 🔒 Sécurité et Conformité

### Authentification & Autorisation:
```
├─ Laravel Auth (Breeze)
├─ Hachage password (bcrypt)
├─ CSRF protection (tokens)
├─ Rate limiting (login)
└─ Session management (database driver)
```

### Protection données:
```
├─ SQL Injection: Eloquent ORM, paramètres liés
├─ XSS: Blade escaping, sanitization
├─ Authorization: Middleware AdminMiddleware
├─ Audit trail: Logging actions critiques
└─ Sauvegarde: Backups réguliers
```

### RGPD (Conformité):
```
├─ Droit à l'information
├─ Droit d'accès aux données
├─ Droit d'oubli (suppression)
├─ Portabilité des données
└─ Consentement cookies
```

---

## 📞 Support et Manuels

### Pour les utilisateurs:
```
├─ Guide de démarrage
├─ Tutoriels vidéo (optionnel)
├─ FAQ en-ligne
├─ Email support
└─ Chat support (optionnel)
```

### Pour les développeurs:
```
├─ Documentation API
├─ Diagrammes de flux
├─ Guide installation dev
├─ Conventions de code
└─ Testing guide
```

---

## 🎓 Conclusion

FactuManager est une application bien structurée avec:

✅ **Architecture claire**: MVC avec Eloquent ORM  
✅ **Base de données normalisée**: Relations cohérentes  
✅ **Cas d'usages documentés**: Spécifications précises  
✅ **Design UX focus**: Interface minimaliste professionnelle  
✅ **Sécurité intégrée**: Authentification, autorisation, audit  
✅ **Scalabilité**: Indexation, pagination, caching possibles  

### Prochaines étapes:
1. Implémenter les routes et contrôleurs CRUD
2. Créer les views Blade pour chaque module
3. Ajouter validations côté serveur
4. Générer PDFs des factures
5. Implémenter le dashboard avec graphiques
6. Tester complètement le système
7. Déployer en production

---

**Document préparé le**: 21 février 2026  
**Version**: 1.0  
**Dernier mise à jour**: 2026-02-21

