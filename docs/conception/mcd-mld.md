# Analyse & Conception — MCD et MLD (EduBiblio)

> **Pièce jointe Jira (Sprint 0 — Tâche Analyse et conception)**

## 1. Règles de gestion

1. Un livre appartient obligatoirement à **une et une seule** catégorie (`1,1`). Une catégorie peut contenir **0 ou plusieurs** livres (`0,n`).
2. Un membre est identifié par un matricule unique et possède un rôle : `ETUDIANT` (quota max : 3 emprunts simultanés), `ENSEIGNANT` (quota max : 5 emprunts simultanés) ou `BIBLIOTHECAIRE`.
3. Un emprunt concerne **un seul** livre et **un seul** membre, pour une durée par défaut de **14 jours**.
4. Un membre peut effectuer **0 ou plusieurs** emprunts au fil du temps ; un livre peut faire l'objet de **0 ou plusieurs** emprunts.
5. En cas de retour après `due_date`, une pénalité de **250 FCFA par jour de retard** est appliquée, plafonnée à **5 000 FCFA**.

---

## 2. Modèle Conceptuel de Données (MCD)

```mermaid
erDiagram
    CATEGORY ||--o{ BOOK : "classifie (0,n - 1,1)"
    BOOK ||--o{ LOAN : "concerne (0,n - 1,1)"
    MEMBER ||--o{ LOAN : "effectue (0,n - 1,1)"

    CATEGORY {
        int id PK
        string name UK
        string description
    }

    BOOK {
        int id PK
        string isbn UK
        string title
        string author
        int publication_year
        int total_copies
        int available_copies
    }

    MEMBER {
        int id PK
        string matricule UK
        string full_name
        string email UK
        string role
        string password_hash
        bool is_active
    }

    LOAN {
        int id PK
        date loan_date
        date due_date
        date return_date
        decimal penalty_amount
        string status
    }
```

---

## 3. Modèle Logique de Données (MLD)

- **`categories`** (`#id`, `name` [UNIQUE], `description`, `created_at`)
- **`members`** (`#id`, `matricule` [UNIQUE], `full_name`, `email` [UNIQUE], `role`, `password_hash`, `is_active`, `created_at`)
- **`books`** (`#id`, `isbn` [UNIQUE], `title`, `author`, `publication_year`, `total_copies`, `available_copies`, `#category_id` → `categories.id`, `created_at`)
- **`loans`** (`#id`, `#book_id` → `books.id`, `#member_id` → `members.id`, `loan_date`, `due_date`, `return_date`, `penalty_amount`, `status`, `created_at`)
