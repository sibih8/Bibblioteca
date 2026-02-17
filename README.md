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




