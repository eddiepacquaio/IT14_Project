# IT14_Project
Track&amp;Tally - Inventory, Sales, Debtors, and Reports Management System

## Run with Docker

Requirements: Docker Desktop with the Linux containers engine.

```bash
cd IT14_Project-main
docker compose up --build
```

Open http://localhost:8000.

The SQLite database is stored in `database/database.sqlite`; application uploads and generated storage data are persisted in Docker volumes.
