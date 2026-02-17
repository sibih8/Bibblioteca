# BiblioTech

Sistema per gestire i prestiti di libri.

## Come avviare

```
docker compose up -d
```

Aprire http://localhost:8080

## Account di test (password: password123)

- marco.rossi@scuola.it (studente)
- laura.bianchi@scuola.it (studente)  
- giulia.verdi@scuola.it (studente)
- antonio.ferri@scuola.it (bibliotecario)

## Per fermare

```

📚 BiblioTech
Sistema di Gestione Digitale dei Prestiti Librari

1️⃣ Descrizione Generale del Sistema
BiblioTech è una piattaforma web centralizzata progettata per digitalizzare e ottimizzare la gestione dei prestiti librari all’interno di un istituto scolastico.
🎯 Obiettivi principali
Eliminazione dei registri cartacei.
Monitoraggio in tempo reale delle giacenze.
Tracciamento completo dello storico dei prestiti.
Controllo degli accessi basato su ruoli.
Garanzia di integrità e sicurezza dei dati.
Il sistema consente di distinguere chiaramente:
Copie Totali → Patrimonio fisico posseduto.
Copie Disponibili → Copie effettivamente presenti a scaffale.

2️⃣ Tipologie di Utenti e Permessi
👨‍🎓 Studenti
Possono:
Consultare il catalogo libri.
Visualizzare la disponibilità aggiornata.
Richiedere un prestito con un click.
Visualizzare lo storico dei propri prestiti attivi.
Non possono:
Registrare restituzioni.
Accedere alla dashboard gestionale.

📚 Bibliotecari
Possono:
Visualizzare tutti i prestiti attivi.
Registrare la restituzione fisica dei volumi.
Monitorare lo stato delle giacenze.
Accedere alla dashboard amministrativa.

3️⃣ Sicurezza del Sistema
Il sistema implementa:
🔐 Autenticazione Sicura
Login obbligatorio.
Password memorizzate tramite hash crittografico (es. password_hash() PHP).
Verifica tramite password_verify().
🛡 Protezione da SQL Injection
Utilizzo esclusivo di Prepared Statements (PDO).
👤 RBAC – Role Based Access Control
Gestione sessione differenziata.
Verifica ruolo prima di ogni operazione sensibile.
Blocco accesso funzioni riservate.
🔄 Integrità Transazionale
L’operazione di prestito avviene in modo atomico tramite:
Transazioni SQL (BEGIN, COMMIT, ROLLBACK)
oppure
Logica applicativa che garantisce coerenza tra:
decremento copie
inserimento record prestito

4️⃣ Requisiti Non Funzionali
Interfaccia Responsive tramite Bootstrap.
Compatibilità mobile (tablet/smartphone).
Aggiornamento in tempo reale delle disponibilità.
Architettura modulare e separazione responsabilità.

5️⃣ Modello Concettuale (Diagramma E-R)
Entità Principali
🧑‍💻 UTENTE
id (PK)
username (univoco)
password
ruolo
📘 LIBRO
id (PK)
titolo
autore
copie_totali
copie_disponibili
📄 PRESTITO
id (PK)
data_inizio
data_fine

Relazioni
UTENTE — PRESTITO
Cardinalità: 1 : N
Un utente può effettuare molti prestiti.
Ogni prestito appartiene a un solo utente.
LIBRO — PRESTITO
Cardinalità: 1 : N
Un libro può comparire in molti prestiti nel tempo.
Ogni prestito riguarda un solo libro.
Interpretazione Storica
La relazione tra Utente e Libro è N : M, mediata dall’entità associativa PRESTITO.

6️⃣ Modello Logico (Schema Relazionale)
UTENTI (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    ruolo ENUM('studente','bibliotecario') NOT NULL
)

LIBRI (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titolo VARCHAR(100) NOT NULL,
    autore VARCHAR(100),
    copie_totali INT DEFAULT 1,
    copie_disponibili INT DEFAULT 1
)

PRESTITI (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_utente INT NOT NULL,
    id_libro INT NOT NULL,
    data_inizio DATE NOT NULL,
    data_fine DATE NULL,
    FOREIGN KEY (id_utente) REFERENCES UTENTI(id),
    FOREIGN KEY (id_libro) REFERENCES LIBRI(id)
)


7️⃣ Vincoli di Integrità
🔗 Integrità Referenziale
id_utente deve esistere in UTENTI.
id_libro deve esistere in LIBRI.
📦 Vincolo di Giacenza
A livello applicativo:
copie_disponibili > 0

Condizione obbligatoria prima dell’inserimento in PRESTITI.
📊 Coerenza Copie
Deve sempre valere:
copie_disponibili ≤ copie_totali
copie_disponibili ≥ 0


8️⃣ Architettura Backend
Il sistema segue una separazione delle responsabilità.
📁 Struttura Modulare
db.php
Connessione PDO al database MySQL.
login.php / logout.php
Gestione autenticazione e sessione.
libri.php / dettaglio.php
Recupero e visualizzazione catalogo.
presta.php
Funzione effettuaPrestito()
Verifica disponibilità.
Inserimento record.
Decremento copie.
restituisci.php
Funzione registraRestituzione()
Aggiornamento data_fine.
Incremento copie.

9️⃣ Flusso Operativo del Prestito
Studente clicca “Presta”.
Sistema verifica:
Autenticazione valida.
Ruolo = studente.
copie_disponibili > 0.
Avvio transazione.
Inserimento record in PRESTITI.
Decremento copie_disponibili.
Commit.
In caso di errore → Rollback.

🔟 Flusso Operativo della Restituzione
Bibliotecario accede alla dashboard.
Seleziona prestito attivo.
Aggiorna data_fine.
Incrementa copie_disponibili.

1️⃣1️⃣ Punti di Forza del Sistema
✔ Digitalizzazione completa
✔ Monitoraggio in tempo reale
✔ Sicurezza avanzata
✔ Integrità dei dati garantita
✔ Interfaccia moderna e responsive
✔ Separazione tra logica, sicurezza e presentazione




docker compose down
```

## Database

**Tabelle:**
- utenti (id, nome, cognome, email, password, ruolo)
- libri (id, titolo, autore, isbn, copie_totali, copie_disponibili)
- prestiti (id, id_utente, id_libro, data_inizio, data_fine)

**Relazioni:**
- Un utente può avere più prestiti
- Un libro può apparire in più prestiti

## Pagine

- **login.php** - Login 
- **libri.php** - Catalogo libri
- **libro.php** - Dettaglio libro
- **prestiti.php** - I miei prestiti (studente)
- **gestione_restituzioni.php** - Gestione restituzioni (bibliotecario)
- **prestito_azione.php** - Logica prestito
- **logout.php** - Logout

## Note

Usa prepared statements per sicurezza, password hashate con bcrypt.




