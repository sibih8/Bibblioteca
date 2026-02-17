# BiblioTech - Istruzioni Git

## Iniziare il repository

```bash
git init
git config user.name "Il Tuo Nome"
git config user.email "tuo.email@scuola.it"
```

## Commit principali da fare

1. **Initial commit** - Struttura base
```bash
git add .
git commit -m "Initial commit: BiblioTech system setup with Docker"
```

2. **Dopo aggiornamenti**
```bash
git add src/
git commit -m "Add: login and registration pages"
```

3. **Bug fixes**
```bash
git add src/libri.php
git commit -m "Fix: query results in book catalog"
```

4. **Features**
```bash
git add src/gestione_restituzioni.php
git commit -m "Feature: librarian return management interface"
```

## Messaggi di commit buoni

✅ BENE:
- "Add: user registration page"
- "Fix: database connection error"
- "Feature: book loan retrieval"
- "Docs: update README with API"

❌ MALE:
- "aaa"
- "fixed"
- "vari fix"
- "update"

## Visualizzare i commit

```bash
git log --oneline
```

## Branch (opzionale)

```bash
git branch develop
git checkout develop
git commit -m "Feature: search functionality"
git checkout main
git merge develop
```
