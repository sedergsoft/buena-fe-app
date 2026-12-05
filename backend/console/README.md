# Database migrations

The initial schema migration is in `console/migrations`.

## Run locally

From `backend/` after installing dependencies and configuring `.env`:

```bash
php yii migrate
```

Review pending migrations without applying them:

```bash
php yii migrate/new
```

Apply migrations only against a disposable local database first. Back up any database containing data before applying schema changes. The initial migration creates the content catalogue and administration tables; it does not seed real artist, album, news or event content.

## Rollback

Yii2's `migrate/down` command can remove the schema created by the initial migration. This is destructive. Use only in a disposable development database unless a reviewed backup and rollback plan exist.
