# Analyse & Conception — Diagrammes UML (EduBiblio)

> **Pièce jointe Jira (Sprint 0 — Tâche Analyse et conception)**

## 1. Diagramme de Cas d'Utilisation

```mermaid
flowchart LR
    M["Membre\n(Étudiant / Enseignant)"]
    B["Bibliothécaire"]

    UC1(["Consulter le catalogue"])
    UC2(["Rechercher un livre"])
    UC3(["Consulter son historique d'emprunts"])
    UC4(["Gérer les livres et catégories"])
    UC5(["Gérer les membres"])
    UC6(["Enregistrer un emprunt"])
    UC7(["Enregistrer un retour & pénalités"])
    UC8(["Suivre les retards & KPI"])

    M --> UC1
    M --> UC2
    M --> UC3

    B --> UC1
    B --> UC2
    B --> UC4
    B --> UC5
    B --> UC6
    B --> UC7
    B --> UC8
```

---

## 2. Diagramme de Classes (POO PHP)

```mermaid
classDiagram
    class Book {
        -int id
        -string isbn
        -string title
        -string author
        -int publicationYear
        -int totalCopies
        -int availableCopies
        -int categoryId
        +isAvailable() bool
        +borrowCopy() void
        +returnCopy() void
    }

    class Member {
        -int id
        -string matricule
        -string fullName
        -string email
        -string role
        -bool isActive
        +getMaxActiveLoans() int
        +deactivate() void
    }

    class Loan {
        -int id
        -int bookId
        -int memberId
        -DateTimeImmutable loanDate
        -DateTimeImmutable dueDate
        -DateTimeImmutable returnDate
        -float penaltyAmount
        -string status
        +isOverdue(DateTimeImmutable) bool
        +markReturned(DateTimeImmutable, float) void
    }

    class PenaltyCalculator {
        +DAILY_RATE_FCFA : float
        +MAX_PENALTY_FCFA : float
        +calculateLateDays(dueDate, returnDate) int
        +calculatePenalty(dueDate, returnDate) float
    }

    class LoanService {
        +DEFAULT_LOAN_DAYS : int
        -PenaltyCalculator penaltyCalculator
        +createLoan(Book, Member, int, DateTimeImmutable) Loan
        +returnLoan(Loan, Book, DateTimeImmutable) Loan
    }

    class Validator {
        +isValidIsbn(string) bool
        +isValidPublicationYear(int) bool
        +isValidMatricule(string) bool
    }

    LoanService --> PenaltyCalculator : utilise
    LoanService --> Book : manipule
    LoanService --> Member : vérifie
    LoanService --> Loan : crée / clôture
```

---

## 3. Diagramme de Séquence — Enregistrement d'un retour avec pénalité

```mermaid
sequenceDiagram
    actor Bib as Bibliothécaire
    participant LS as LoanService
    participant PC as PenaltyCalculator
    participant L as Loan
    participant B as Book

    Bib->>LS: returnLoan(loan, book, returnDate)
    LS->>L: getStatus()
    alt Déjà retourné
        LS-->>Bib: RuntimeException("Déjà clôturé")
    else Emprunt actif
        LS->>PC: calculatePenalty(dueDate, returnDate)
        PC-->>LS: penaltyAmount (FCFA)
        LS->>L: markReturned(returnDate, penaltyAmount)
        LS->>B: returnCopy()
        LS-->>Bib: Loan mis à jour
    end
```
