# 🎨 DIAGRAMMES APPLICATION FACTUMANAGER

## 1. DIAGRAMME DE CLASSES UML (Complet)

```
┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃                          << Entity >>                          ┃
┃                            User                                 ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ - id: int (PK)                                                ┃
┃ - name: string                                                ┃
┃ - email: string (UNIQUE)                                      ┃
┃ - password: string                                            ┃
┃ - role: enum[admin|user] = 'user'                            ┃
┃ - email_verified_at: datetime?                               ┃
┃ - remember_token: string?                                     ┃
┃ - created_at: datetime                                        ┃
┃ - updated_at: datetime                                        ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ + isAdmin(): bool                                             ┃
┃ + isUser(): bool                                              ┃
┃ + clients(): HasMany<Client>                                  ┃
┃ + products(): HasMany<Product>                                ┃
┃ + invoices(): HasMany<Invoice>                                ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛
                               │
                  ┌────────────┼─────────────┐
                  │            │             │
      ┏━━━━━━━━━━▼━━━━━━━━┓   │      ┏━━━━━▼━━━━━━━━━┓
      ┃  << Entity >>      ┃   │      ┃ << Entity >>   ┃
      ┃     Client         ┃   │      ┃    Product     ┃
      ┣━━━━━━━━━━━━━━━━━━┫   │      ┣━━━━━━━━━━━━━━┫
      ┃ - id: int (PK)    ┃   │      ┃ - id: int(PK) ┃
      ┃ - user_id: FK     ┃───┼──────┃ - user_id: FK ┃
      ┃ - nom: string     ┃   │      ┃ - nom: string ┃
      ┃ - email: string?  ┃   │      ┃ - desc: text? ┃
      ┃ - telephone: str? ┃   │      ┃ - prix_unit:$ ┃
      ┃ - adresse: text?  ┃   │      ┃ - unite: str  ┃
      ┃ - ville: str?     ┃   │      ┃ - tva: @%     ┃
      ┃ - ninea: str?     ┃   │      ┃ - created_at  ┃
      ┃ - created_at      ┃   │      ┃ - updated_at  ┃
      ┃ - updated_at      ┃   │      ┗━━━━━━━━━━━━━━┛
      ┣━━━━━━━━━━━━━━━━━━┫   │             │
      ┃ + user(): BelongsTo   ┃             │ 0..* uses
      ┃ + invoices(): HasMany  ┃           │
      ┗━━━━━━━━━━━━━━━━━━┛   │           │
                              │           │
┏━━━━━━━━━━━━━━━━━━━━━━━┓     ▼           │
┃   << Entity >>         ┃                 │
┃      Invoice           ┃◄────────────────┘
┣━━━━━━━━━━━━━━━━━━━━━━━┫
┃ - id: int (PK)        ┃
┃ - user_id: FK         ◄───┐
┃ - client_id: FK       ◄──┐│
┃ - numero: string(UNI) ┃ ││
┃ - date_facture: date  ┃ ││
┃ - date_echeance: date ┃ ││
┃ - statut: enum        ┃ ││
┃ - total_ht: $         ┃ ││
┃ - total_tva: $        ┃ ││
┃ - total_ttc: $        ┃ ││
┃ - notes: text?        ┃ ││
┃ - created_at          ┃ ││
┃ - updated_at          ┃ ││
┣━━━━━━━━━━━━━━━━━━━━━━━┫ ││
┃ + user(): BelongsTo   ┃─┼┘
┃ + client(): BelongsTo ┃─┘
┃ + items(): HasMany    ┃────────┐
┃ + getTotalHT(): $    ┃        │
┃ + getTotalTVA(): $   ┃        │
┃ + getTotalTTC(): $   ┃        │
┃ + isPaid(): bool     ┃        │
┃ + isDraft(): bool    ┃        │
┃ + isCancelled(): bool ┃       │
┗━━━━━━━━━━━━━━━━━━━━━━━┛       │
                                │
              ┏━━━━━━━━━━━━━━━━▼━━━┓
              ┃   << Entity >>      ┃
              ┃   InvoiceItem       ┃
              ┣━━━━━━━━━━━━━━━━━━━┫
              ┃ - id: int (PK)     ┃
              ┃ - invoice_id: FK   ◄┤ (1)
              ┃ - product_id: FK?  ┃
              ┃ - description: str ┃
              ┃ - quantite: int    ┃
              ┃ - prix_unitaire: $ ┃
              ┃ - tva: @%          ┃
              ┃ - total_ht: $      ┃
              ┃ - total_ttc: $     ┃
              ┣━━━━━━━━━━━━━━━━━━━┫
              ┃ + invoice(): BelongsTo
              ┃ + product(): BelongsTo?
              ┃ + subtotal(): $    ┃
              ┗━━━━━━━━━━━━━━━━━━━┛

Légende:
  PK = Primary Key
  FK = Foreign Key
  $ = Decimal(X,2)
  @ = Percentage (0-100)
  ? = Nullable/Optional
  (1) = Cardinalité 1:N
```

---

## 2. DIAGRAMME DES RELATIONS (Entité-Association)

```
┌────────────────────────────────────────────────────────────────┐
│                    RELATIONSHIP DIAGRAM                         │
└────────────────────────────────────────────────────────────────┘

                              1
                     ┌────────────────────┐
                     │      users         │
                     │   (Authenticated)  │
                     └────────┬───────────┘
                              │
              ┌───────────────┼───────────────┐
              │               │               │
          1:N │           1:N │           1:N │
              │               │               │
              ▼               ▼               ▼
        ┌──────────┐    ┌──────────┐   ┌──────────┐
        │ clients  │    │ products │   │invoices  │
        └────┬─────┘    └──────────┘   └────┬─────┘
             │                               │
         1:N │                           1:N │
             │                               │
             └───────────────┬────────────────┘
                             │
                             ▼
                      ┌─────────────────┐
                      │  invoice_items  │
                      │   (join table)  │
                      └─────────────────┘
                             ▲
                         1:N │
                             │
                        ┌────▼─────┐
                        │ products  │ (optionnel)
                        └───────────┘

Cardinalités:
├─ users (1) ──N──> clients
├─ users (1) ──N──> products
├─ users (1) ──N──> invoices
├─ clients (1) ──N──> invoices
├─ invoices (1) ──N──> invoice_items
└─ products (1) ──N──> invoice_items (optional)

Intégrité référentielle:
├─ users.id → clients.user_id [CASCADE]
├─ users.id → products.user_id [CASCADE]
├─ users.id → invoices.user_id [CASCADE]
├─ clients.id → invoices.client_id [CASCADE]
├─ invoices.id → invoice_items.invoice_id [CASCADE]
└─ products.id → invoice_items.product_id [SET NULL]
```

---

## 3. DIAGRAMME D'ÉTATS (Invoice Statuts)

```
                        ┌─────────────────┐
                        │   New Invoice   │
                        └────────┬────────┘
                                 │
                          (Créer facture)
                                 │
                        ┌────────▼────────┐
                        │   BROUILLON     │◄─────────────┐
                        │ (Modifiable)    │              │
                        └────────┬────────┘              │
                                 │                      │
                    ┌────────────┴────────────┐    (Modifier)
                    │                         │
           (Envoyer/Valider)        (Supprimer)
                    │                         │
                    ▼                         ▼
            ┌───────────────┐          ┌──────────┐
            │    ENVOYÉE    │          │ SUPPRIMÉE│
            │ (En attente)  │          │(Définit.)│
            └───────┬───────┘          └──────────┘
                    │
      ┌─────────────┴─────────────┐
      │                           │
  (Payer)                    (Annuler)
      │                           │
      ▼                           ▼
  ┌───────┐                  ┌─────────┐
  │ PAYÉE │                  │ANNULÉE  │
  │(Archivée)                │(Invalide)│
  └───────┘                  └─────────┘
  (Lecture seule)            (Lecture seule)
  
Transitions valides:
├─ brouillon → brouillon (edit)
├─ brouillon → envoyée (send)
├─ brouillon → SUPPRIMÉE (delete)
├─ envoyée → envoyée (edit notes)
├─ envoyée → payée (mark paid)
├─ envoyée → annulée (cancel)
├─ payée → readonly
└─ annulée → readonly

Règles de calcul:
├─ brouillon: Modifiable, ne compte pas revenue
├─ envoyée: Compte pour "en attente paiement"
├─ payée: Compte pour revenue réalisée
└─ annulée: Exclue des calculs
```

---

## 4. DIAGRAMME DE CAS D'UTILISATION

```
                    ╔═════════════════════════════╗
                    ║   FACTUMANAGER SYSTEM       ║
                    ╚═════════════════════════════╝
                              │
        ┌─────────────────────┼─────────────────────┐
        │                     │                     │
    ┌───▼───────┐      ┌──────▼────────┐    ┌─────▼─────────┐
    │  UTILISATEUR ├──┐ │  ADMINISTRATEUR    │  CLIENT (externe)
    │  STANDARD   │  │ │                     │
    └───┬────────┘  │ └────────┬─────────────┘
        │           │          │
        │           ├─────────┐│
        │           │         ││
    ┌───┴──────────────────────────────────────────────────────────────┐
    │                   Cas d'utilisation                              │
    └───────────────────────────────────────────────────────────────────┘
                                  │
                ┌──────────────────┼──────────────────┐
                │                  │                  │
        ┌───────▼────────┐  ┌──────▼──────┐  ┌──────▼──────┐
        │ Gestion Clients│  │ Gestion Pro │  │ Gestion Fact│
        │                │  │ duits       │  │ures         │
        ├────────────────┤  ├─────────────┤  ├─────────────┤
        │ • Créer        │  │ • Créer     │  │ • Créer     │
        │ • Lister       │  │ • Lister    │  │ • Lister    │
        │ • Modifier     │  │ • Modifier  │  │ • Modifier  │
        │ • Supprimer    │  │ • Supprimer │  │ • Supprimer │
        │ • Archiver     │  │             │  │ • Envoyer   │
        │ • Voir factures│  │             │  │ • Payer     │
        └────────────────┘  └─────────────┘  │ • Annuler   │
                                              │ • PDF       │
                                              └─────────────┘
                                                    │
                                        ┌───────────┼───────────┐
                                        │           │           │
                                    ┌───▼───┐   ┌──▼──┐    ┌───▼──┐
                                    │Dshboard   │Admin│    │Client │
                                    │          │Panel │   │Access │
                                    └─────────┘└─────┘    └──────┘
```

---

## 5. FLUX D'INTERACTION - CRÉER UNE FACTURE

```
┌─────────────────────────────────────────────────────────────────┐
│              SEQUENCE: Créer une facture                         │
└─────────────────────────────────────────────────────────────────┘

Utilisateur         Frontend              Backend              DB
    │                  │                    │                  │
    │  Click "Ajouter" │                    │                  │
    ├─────────────────>│                    │                  │
    │                  │ GET /invoices/create                  │
    │                  ├──────────────────> │                  │
    │                  │                    │ Fetch clients    │
    │                  │                    ├─────────────────>│
    │                  │                    │<─ clients list ──┤
    │                  │<─── Form HTML ─────┤                  │
    │<─── Show form ───┤                    │                  │
    │                  │                    │                  │
    │  Select client   │                    │                  │
    │  Add items (qty) │                    │                  │
    │  Click "Save"    │                    │                  │
    ├────────────────>│ POST /invoices      │                  │
    │                  ├──────────────────> │                  │
    │                  │ [data]             │ Validate data    │
    │                  │                    │ Calculate totals │
    │                  │                    │ Generate numero  │
    │                  │                    ├─────────────────>│
    │                  │                    │ INSERT invoice   │
    │                  │                    ├─────────────────>│
    │                  │                    │ INSERT items     │
    │                  │                    │<─────── OK ──────┤
    │                  │<─── Redirect ──────┤                  │
    │<─ Show success ──┤                    │                  │
    │                  │                    │                  │
    │  View invoice    │ GET /invoices/{id} │                  │
    ├────────────────>│ (with relations)    ├─────────────────>│
    │                  │                    │<─ invoice data ──┤
    │<─────── Detail ──┤<──────────────────────────────────────┤
    │                  │                    │                  │

État de la base de données après création:

invoices table:
├─ id: 1
├─ user_id: 2
├─ client_id: 1
├─ numero: "FAC-2026-001"
├─ date_facture: "2026-02-21"
├─ date_echeance: "2026-03-23"
├─ statut: "brouillon"
├─ total_ht: 1200.00
├─ total_tva: 216.00
├─ total_ttc: 1416.00
└─ created_at: "2026-02-21 14:30:00"

invoice_items table:
├─ itemA: {invoice_id: 1, product_id: 1, quantite: 10, prix: 50, total_ht: 500, tva: 18%, ...}
├─ itemB: {invoice_id: 1, product_id: 2, quantite: 2, prix: 350, total_ht: 700, tva: 18%, ...}
└─ itemC: {invoice_id: 1, product_id: null, description: "Bonus", total_ht: 0, ...}
```

---

## 6. DIAGRAMME D'AUTHENTIFICATION & AUTORISATION

```
┌──────────────────────────────────────────────────────────────┐
│           AUTH & AUTHORIZATION FLOW                         │
└──────────────────────────────────────────────────────────────┘

       Visiteur (Non authentifié)
            │
            ▼
      ┌──────────────┐
      │ Peut accéder │
      ├──────────────┤
      │ • /           (homepage)
      │ • /login      (formulaire login)
      │ • /register   (formulaire inscription)
      └──────────────┘
            │
      [Entre identifiants]
            │
            ▼
      ┌───────────────────┐
      │ Vérif. identifiants
      └───────┬───────────┘
              │
         ┌────┴──────┐
         │           │
      ÉCHEC         SUCCÈS
         │           │
         ▼           ▼
      [Error]   ┌────────────────┐
         │      │ Authenticated  │
         │      │ (user_id set)  │
         │      └────────────────┘
         │              │
         └──────┬───────┘
                │
                ▼
      ┌─────────────────────────────────┐
      │  Check role (auth()->user()->role)│
      └──────┬──────────────────┬────────┘
             │                  │
          admin              user
             │                  │
             ▼                  ▼
       ┌─────────────┐   ┌──────────────────┐
       │ADMIN ROUTES │   │ USER ROUTES      │
       ├─────────────┤   ├──────────────────┤
       │ /admin/*    │   │ /dashboard       │
       │             │   │ /clients         │
       │ Middleware: │   │ /products        │
       │ AdminMiddw  │   │ /invoices        │
       │             │   │ /profile         │
       │ Access: ALL │   │                  │
       │             │   │ Middleware:      │
       │             │   │ auth (+ policy)  │
       │             │   │                  │
       │             │   │ Access: Own data │
       └─────────────┘   └──────────────────┘

Contrôle d'accès par routes:

Route::middleware(['web', 'auth'])->group(function() {
    // User authenticated routes
    Route::get('/dashboard', ...);
    Route::get('/clients', ...);
    
    Route::middleware('auth:admin')->group(function() {
        // Admin only routes
        Route::get('/admin/users', ...);
        Route::get('/admin/dashboard', ...);
    });
});

Matrice de permissions:

┌──────────────────┬─────────┬──────┐
│ Action/Resource  │ Admin   │ User │
├──────────────────┼─────────┼──────┤
│ Voir tout users  │ ✓       │ ✗    │
│ Créer user       │ ✓       │ ✗    │
│ Supprimer user   │ ✓       │ ✗    │
│ Voir own clients │ ✓(all)  │ ✓    │
│ Voir own invoices│ ✓(all)  │ ✓    │
│ Créer facture    │ ✓(own)  │ ✓(own)│
│ Voir logs        │ ✓       │ ✗    │
│ Config système   │ ✓       │ ✗    │
└──────────────────┴─────────┴──────┘
```

---

## 7. ARCHITECTURE COUCHES APPLICATION

```
┌─────────────────────────────────────────────────────────────────┐
│                   PRESENTATION LAYER                            │
│ │ Blade Templates (HTML) + Tailwind CSS + JavaScript            │
│ │ - views/clients/index.blade.php                              │
│ │ - views/invoices/create.blade.php                            │
│ │ - views/dashboard.blade.php                                  │
└─────────────────────────────────────────────────────────────────┘
                             │
                    Blade Helper Functions
                             │
┌─────────────────────────────────────────────────────────────────┐
│                   ROUTING LAYER                                 │
│ │ routes/web.php                                               │
│ │ - Route definition                                           │
│ │ - Middleware assignment                                      │
│ │ - Route groups (auth, admin)                                │
└─────────────────────────────────────────────────────────────────┘
                             │
                    HTTP Request/Response
                             │
┌─────────────────────────────────────────────────────────────────┐
│                   MIDDLEWARE LAYER                              │
│ │ app/Http/Middleware/                                         │
│ │ - AdminMiddleware (isAdmin check)                            │
│ │ - Authenticate (login check)                                │
│ │ - CORS, CSRF, etc.                                          │
└─────────────────────────────────────────────────────────────────┘
                             │
                    Middleware Requests
                             │
┌─────────────────────────────────────────────────────────────────┐
│                 CONTROLLER LAYER                                │
│ │ app/Http/Controllers/                                        │
│ │ - ClientController (CRUD operations)                         │
│ │ - ProductController (CRUD operations)                        │
│ │ - InvoiceController (CRUD operations)                        │
│ │ - AdminController (Admin operations)                         │
│ │ - DashboardController (Statistics)                           │
│ │                                                              │
│ │ Responsibilities:                                            │
│ │ - Input validation (Form Requests)                           │
│ │ - Business logic orchestration                              │
│ │ - Response preparation                                       │
└─────────────────────────────────────────────────────────────────┘
                             │
                    Business Logic
                             │
┌─────────────────────────────────────────────────────────────────┐
│                SERVICE LAYER (Optional)                         │
│ │ app/Services/                                                │
│ │ - InvoiceService (complex calculations)                     │
│ │ - ExportService (PDF generation)                            │
│ │ - EmailService (notifications)                              │
│ │ - StatisticsService (dashboard data)                        │
└─────────────────────────────────────────────────────────────────┘
                             │
                   Data Processing
                             │
┌─────────────────────────────────────────────────────────────────┐
│                   MODEL LAYER (Eloquent)                        │
│ │ app/Models/                                                  │
│ │ - User (authentication, relations)                           │
│ │ - Client (client management)                                │
│ │ - Product (product catalog)                                 │
│ │ - Invoice (invoice management)                              │
│ │ - InvoiceItem (invoice items)                               │
│ │                                                              │
│ │ Features:                                                    │
│ │ - Relationships (HasMany, BelongsTo)                        │
│ │ - Scopes (active, byUser, etc.)                            │
│ │ - Accessors/Mutators                                        │
│ │ - Validation (Rules)                                        │
└─────────────────────────────────────────────────────────────────┘
                             │
          Eloquent ORM Query Builder
                             │
┌─────────────────────────────────────────────────────────────────┐
│                   DATABASE LAYER                                │
│ │ MySQL 8.0+                                                  │
│ │ - tables: users, clients, products, invoices, invoice_items│
│ │ - migrations (schema versioning)                            │
│ │ - seeders (demo data)                                       │
│ │ - indexes (performance optimization)                        │
└─────────────────────────────────────────────────────────────────┘
```

---

## 8. DIAGRAMME DE FLUX DE DONNÉES

```
┌──────────────────────────────────────────────────────────────────┐
│                   DATA FLOW DIAGRAM (Facture)                    │
└──────────────────────────────────────────────────────────────────┘

                    USER INPUT
                        │
                        ▼
        ┌───────────────────────────────┐
        │  1. COLLECT DATA              │
        │  - Client selection           │
        │  - Articles (qty, price)      │
        │  - Dates, notes               │
        └───────────────┬───────────────┘
                        │
                        ▼
        ┌───────────────────────────────┐
        │  2. VALIDATE                  │
        │  - Required fields            │
        │  - Data types                 │
        │  - Business rules             │
        └───────────────┬───────────────┘
                        │
              ┌─────────┴──────────┐
              │                    │
          INVALID                VALID
              │                    │
              ▼                    ▼
          ERROR MSG      ┌─────────────────────┐
          (Back to form) │  3. CALCULATE       │
                         │  - Total HT         │
                         │  - TVA par article  │
                         │  - Total TTC        │
                         │  - Generate numéro  │
                         └─────────────────────┘
                                  │
                                  ▼
                         ┌─────────────────────┐
                         │  4. STORE           │
                         │  INSERT invoices    │
                         │  INSERT items       │
                         │  UPDATE user stats  │
                         └─────────────────────┘
                                  │
                              ┌───┴────┐
                              │         │
                          SUCCESS      ERROR
                              │         │
                              ▼         ▼
                        [DB Data]   [Rollback]
                              │         │
                              ▼         ▼
                         ┌──────┐  [Error page]
                         │Done  │
                         └──────┘

DATA STATES:

Client input Form {
  client_id: 1
  date_facture: "2026-02-21"
  date_echeance: "2026-03-23"
  articles: [
    {product_id: 1, quantite: 10, prix: 50},
    {product_id: 2, quantite: 2, prix: 350},
    {description: "Service", qty: 1, price: 100}
  ]
  notes: "Merci pour votre confiance"
}
    │
    ▼ [Validation règles]
    │
Validated Data {
  client: <Client model>,
  items: [<Article 1>, <Article 2>, <Article 3>],
  notes: "Merci pour votre confiance"
}
    │
    ▼ [Calculs]
    │
Enhanced Data {
  ...validated,
  numero: "FAC-2026-001",
  total_ht: 1200.00,
  total_tva: 216.00,  ← (TVA calculée par article)
  total_ttc: 1416.00
}
    │
    ▼ [Persist to DB]
    │
Database State {
  invoices: { id: 1, numero: "FAC-2026-001", ... },
  invoice_items: [
    { id: 1, invoice_id: 1, ... },
    { id: 2, invoice_id: 1, ... },
    { id: 3, invoice_id: 1, ... }
  ]
}
    │
    ▼
Response to User {
  status: 201,
  message: "Facture créée avec succès",
  redirect: "/invoices/1"
}
```

---

## 9. STRUCTURE DES FICHIERS PROJET

```
factuManager/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ClientController.php      [TODO]
│   │   │   ├── ProductController.php     [TODO]
│   │   │   ├── InvoiceController.php     [TODO]
│   │   │   ├── AdminController.php       [TODO]
│   │   │   └── DashboardController.php   [TODO]
│   │   ├── Requests/
│   │   │   ├── StoreClientRequest.php    [TODO]
│   │   │   ├── StoreProductRequest.php   [TODO]
│   │   │   └── StoreInvoiceRequest.php   [TODO]
│   │   └── Middleware/
│   │       └── AdminMiddleware.php       [✓ DONE]
│   │
│   ├── Models/
│   │   ├── User.php                      [✓ DONE]
│   │   ├── Client.php                    [✓ DONE]
│   │   ├── Product.php                   [✓ DONE]
│   │   ├── Invoice.php                   [✓ DONE]
│   │   └── InvoiceItem.php               [✓ DONE]
│   │
│   └── Services/                         [TODO - optional]
│       ├── InvoiceService.php
│       ├── ExportService.php
│       └── StatisticsService.php
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php        [✓]
│   │   ├── 2026_02_20_140405_create_clients_table.php      [✓]
│   │   ├── 2026_02_20_140407_create_products_table.php     [✓]
│   │   ├── 2026_02_20_140408_create_invoices_table.php     [✓]
│   │   ├── 2026_02_20_140410_create_invoice_items_table.php[✓]
│   │   ├── 2026_02_20_142700_add_role_to_users_table.php   [✓]
│   │   └── 2026_02_20_160935_rename_ice_to_ninea.php       [✓]
│   │
│   └── seeders/
│       └── DatabaseSeeder.php             [TODO]
│
├── resources/
│   ├── views/
│   │   ├── welcome.blade.php              [✓ DONE]
│   │   ├── dashboard.blade.php            [⚠ PARTIAL]
│   │   ├── clients/
│   │   │   ├── index.blade.php            [TODO]
│   │   │   ├── create.blade.php           [TODO]
│   │   │   └── edit.blade.php             [TODO]
│   │   ├── products/
│   │   │   ├── index.blade.php            [TODO]
│   │   │   ├── create.blade.php           [TODO]
│   │   │   └── edit.blade.php             [TODO]
│   │   ├── invoices/
│   │   │   ├── index.blade.php            [TODO]
│   │   │   ├── create.blade.php           [TODO]
│   │   │   ├── show.blade.php             [TODO]
│   │   │   └── edit.blade.php             [TODO]
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php        [TODO]
│   │   │   └── users/
│   │   │       ├── index.blade.php        [TODO]
│   │   │       └── create.blade.php       [TODO]
│   │   └── layouts/
│   │       ├── app.blade.php              [✓ DONE]
│   │       └── guest.blade.php            [✓ DONE]
│   │
│   ├── css/
│   │   └── app.css                        [✓ DONE]
│   │
│   └── js/
│       ├── app.js                         [✓ DONE]
│       └── bootstrap.js                   [✓ DONE]
│
├── routes/
│   ├── web.php                            [⚠ PARTIAL]
│   ├── auth.php                           [✓ DONE]
│   └── console.php                        [✓ DONE]
│
├── tests/
│   ├── Feature/
│   │   ├── ClientTest.php                 [TODO]
│   │   ├── InvoiceTest.php                [TODO]
│   │   └── AdminTest.php                  [TODO]
│   │
│   └── Unit/
│       ├── InvoiceCalculationTest.php     [TODO]
│       └── ClientTest.php                 [TODO]
│
├── config/
│   ├── app.php                            [✓]
│   ├── auth.php                           [✓]
│   ├── database.php                       [✓]
│   └── ... (autres configs)
│
├── RAPPORT_PROJET.md                      [✓ NEW]
├── DIAGRAMS.md                            [✓ NEW - THIS FILE]
├── .env                                   [⚠ Configuration]
├── .env.example                           [✓]
├── composer.json                          [✓]
├── package.json                           [✓]
├── artisan                                [✓]
└── README.md                              [✓]

Légende:
  [✓ DONE]      = Fichier créé et fonctionnel
  [⚠ PARTIAL]   = Fichier créé, mais incomplet
  [TODO]        = À créer
```

---

## 10. DÉPENDANCES ET VERSIONS

```
Framework & Core:
├─ Laravel: 12.52.0
├─ PHP: 8.5.0
└─ Composer: latest

Database:
├─ MySQL: 8.0+
└─ Laravel Migrations

Frontend:
├─ Blade Templates
├─ Tailwind CSS: 4.0.7
│  ├─ @tailwindcss/forms
│  └─ @tailwindcss/typography
├─ Alpine.js (optionnel)
└─ Livewire (optionnel pour interactivité)

Authentication:
├─ Laravel Breeze
├─ Laravel Authentication
└─ Session Driver: database

Optional (À implémenter):
├─ barryvdh/laravel-dompdf  [PDF generation]
├─ maatwebsite/excel        [Excel export]
├─ laravel/tinker           [REPL debugging]
├─ laravel/telescope        [Monitoring]
├─ phpunit/phpunit          [Testing]
├─ laravel/octane           [Performance]
└─ spatie/laravel-permission [Advanced ACL]

Development:
├─ Laravel Pint             [Code formatting]
├─ Laravel Sail             [Docker dev env]
├─ PHPUnit                  [Testing framework]
└─ Laravel Debugbar         [Debug toolbar]
```

---

## Résumé des Diagrammes

✅ **Classe UML**: Entités avec attributs et relations  
✅ **E-A Diagram**: Relationships entre tables  
✅ **Diagramme d'états**: Transitions de statuts de facture  
✅ **Cas d'utilisation**: Acteurs et intéractions  
✅ **Flux d'interaction**: Scénario création de facture  
✅ **Auth & Authorization**: Matrice de permissions  
✅ **Architecture en couches**: Separation of concerns  
✅ **Flux de données**: Transformation data du input au DB  
✅ **Structure fichiers**: Organisation du projet  
✅ **Dépendances**: Stack technologique

