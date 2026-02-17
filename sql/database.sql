USE myapp_db;

CREATE TABLE libri (
    id INT(11) NOT NULL AUTO_INCREMENT,
    titolo VARCHAR(200) NOT NULL,
    autore VARCHAR(150) NOT NULL,
    isbn VARCHAR(20),
    copie_totali INT NOT NULL DEFAULT 1,
    copie_disponibili INT NOT NULL DEFAULT 1,
    PRIMARY KEY (id)
);

CREATE TABLE utenti (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    cognome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    ruolo VARCHAR(20) NOT NULL DEFAULT 'studente',
    PRIMARY KEY (id)
);

CREATE TABLE prestiti (
    id INT(11) NOT NULL AUTO_INCREMENT,
    id_utente INT(11) NOT NULL,
    id_libro INT(11) NOT NULL,
    data_inizio DATE NOT NULL,
    data_fine DATE,
    PRIMARY KEY (id)
);

INSERT INTO libri (titolo, autore, isbn, copie_totali, copie_disponibili) VALUES ('1984', 'George Orwell', '978-0451524935', 10, 8);
INSERT INTO libri (titolo, autore, isbn, copie_totali, copie_disponibili) VALUES ('Il Nome della Rosa', 'Umberto Eco', '978-8845278464', 5, 5);
INSERT INTO libri (titolo, autore, isbn, copie_totali, copie_disponibili) VALUES ('Harry Potter e la Pietra Filosofale', 'J.K. Rowling', '978-8877827029', 7, 6);
INSERT INTO libri (titolo, autore, isbn, copie_totali, copie_disponibili) VALUES ('Il Piccolo Principe', 'Antoine de Saint-Exupery', '978-8817017558', 4, 4);
INSERT INTO libri (titolo, autore, isbn, copie_totali, copie_disponibili) VALUES ('Orgoglio e Pregiudizio', 'Jane Austen', '978-8817070553', 3, 3);

INSERT INTO utenti (nome, cognome, email, password, ruolo) VALUES ('Marco', 'Rossi', 'marco.rossi@scuola.it', 'DA_GENERARE', 'studente');
INSERT INTO utenti (nome, cognome, email, password, ruolo) VALUES ('Laura', 'Bianchi', 'laura.bianchi@scuola.it', 'DA_GENERARE', 'studente');
INSERT INTO utenti (nome, cognome, email, password, ruolo) VALUES ('Giulia', 'Verdi', 'giulia.verdi@scuola.it', 'DA_GENERARE', 'studente');
INSERT INTO utenti (nome, cognome, email, password, ruolo) VALUES ('Antonio', 'Ferri', 'antonio.ferri@scuola.it', 'DA_GENERARE', 'bibliotecario');

INSERT INTO prestiti (id_utente, id_libro, data_inizio, data_fine) VALUES (1, 1, '2026-02-01', NULL);
INSERT INTO prestiti (id_utente, id_libro, data_inizio, data_fine) VALUES (1, 3, '2026-02-10', NULL);
INSERT INTO prestiti (id_utente, id_libro, data_inizio, data_fine) VALUES (2, 3, '2026-01-15', '2026-02-01');
