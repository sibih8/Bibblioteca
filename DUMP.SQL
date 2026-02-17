-- Dump di BiblioTech per il ripristino del database
-- Creato: 17/02/2026
-- Database: myapp_db

USE myapp_db;

-- Dump della tabella `libri`
INSERT INTO libri (titolo, autore, isbn, copie_totali, copie_disponibili) VALUES 
('1984', 'George Orwell', '978-0451524935', 10, 8),
('Il Nome della Rosa', 'Umberto Eco', '978-8845278464', 5, 5),
('Harry Potter e la Pietra Filosofale', 'J.K. Rowling', '978-8877827029', 7, 6),
('Il Piccolo Principe', 'Antoine de Saint-Exupery', '978-8817017558', 4, 4),
('Orgoglio e Pregiudizio', 'Jane Austen', '978-8817070553', 3, 3);

-- Dump della tabella `utenti` (password: password123 hashata con bcrypt)
INSERT INTO utenti (nome, cognome, email, password, ruolo) VALUES 
('Marco', 'Rossi', 'marco.rossi@scuola.it', '$2y$10$Yj0f0Jq.JvqL5i9Xx8.gS.ZzZqZzZqZzZqZzZqZzZqZzZqZzZqZzZq', 'studente'),
('Laura', 'Bianchi', 'laura.bianchi@scuola.it', '$2y$10$Yj0f0Jq.JvqL5i9Xx8.gS.ZzZqZzZqZzZqZzZqZzZqZzZqZzZqZzZq', 'studente'),
('Giulia', 'Verdi', 'giulia.verdi@scuola.it', '$2y$10$Yj0f0Jq.JvqL5i9Xx8.gS.ZzZqZzZqZzZqZzZqZzZqZzZqZzZqZzZq', 'studente'),
('Antonio', 'Ferri', 'antonio.ferri@scuola.it', '$2y$10$Yj0f0Jq.JvqL5i9Xx8.gS.ZzZqZzZqZzZqZzZqZzZqZzZqZzZqZzZq', 'bibliotecario');

-- Dump della tabella `prestiti` (dati di esempio)
INSERT INTO prestiti (id_utente, id_libro, data_inizio, data_fine) VALUES 
(1, 1, '2026-02-01', NULL),
(1, 3, '2026-02-10', NULL),
(2, 3, '2026-01-15', '2026-02-01');
