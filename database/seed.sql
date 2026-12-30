-- Jeu de données initial pour EduBiblio
USE edubiblio;

INSERT INTO categories (name, description) VALUES
('Informatique', 'Génie logiciel, DevOps, réseaux et systèmes'),
('Mathématiques', 'Algèbre, analyse et probabilités'),
('Management SI', 'Gestion de projet Agile, Scrum et gouvernance IT');

INSERT INTO members (matricule, full_name, email, role, password_hash) VALUES
('IUT-2025-001', 'Bimai Lucien Pascal', 'miguel@edubiblio.local', 'BIBLIOTHECAIRE', '$2y$10$examplehashplaceholder000000000000000000000000000000000'),
('IUT-2025-002', 'Nadia Kamga', 'nadia@edubiblio.local', 'ETUDIANT', '$2y$10$examplehashplaceholder000000000000000000000000000000000'),
('IUT-2025-003', 'Eric Fotso', 'eric@edubiblio.local', 'ETUDIANT', '$2y$10$examplehashplaceholder000000000000000000000000000000000'),
('IUT-2025-004', 'Dr. Joel Minka', 'joelminka@ccntechnologies.com', 'ENSEIGNANT', '$2y$10$examplehashplaceholder000000000000000000000000000000000');

INSERT INTO books (isbn, title, author, publication_year, total_copies, available_copies, category_id) VALUES
('978-0132350884', 'Clean Code', 'Robert C. Martin', 2008, 4, 3, 1),
('978-1491950357', 'Designing Data-Intensive Applications', 'Martin Kleppmann', 2017, 2, 2, 1),
('978-1942788003', 'The DevOps Handbook', 'Gene Kim', 2016, 3, 2, 3),
('978-0321125217', 'Domain-Driven Design', 'Eric Evans', 2003, 2, 2, 1);

INSERT INTO loans (book_id, member_id, loan_date, due_date, return_date, penalty_amount, status) VALUES
(1, 2, '2025-01-05', '2025-01-19', NULL, 0.00, 'EN_COURS'),
(3, 3, '2025-01-02', '2025-01-16', '2025-01-15', 0.00, 'RETOURNE');
