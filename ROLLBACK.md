# Rollback guide

There are three independent things you can roll back. Use the one that matches the problem.

## 1. A bad code change (Git)
Every milestone is tagged. List restore points:

```bash
git tag --list "restore-*"
```

Look at a restore point without changing anything:
```bash
git diff restore-1.0.0-initial..HEAD --stat
```

Go back to it **safely** (keeps history, creates a new "undo" commit):
```bash
git revert --no-edit restore-1.0.0-initial..HEAD
git push
```
Emergency only (rewrites history — others must re-clone):
```bash
git reset --hard restore-1.0.0-initial && git push --force-with-lease
```
Before starting risky work, make a new restore point:
```bash
git tag -a restore-$(date +%Y%m%d-%H%M) -m "before <what you're about to do>" && git push --tags
```

## 2. A bad deployment (Vercel — fastest, no code needed)
Vercel dashboard -> your project -> **Deployments** -> pick the last good one -> **⋯ -> Promote to Production**
(or "Instant Rollback"). This takes seconds and does not touch the database.

## 3. Bad or deleted data (Supabase)
**Take a backup before big changes:** sign in as a Super Administrator and open `/api/backup`
(downloads `records-backup-<timestamp>.json`; contains password hashes — keep it private, it is git-ignored).

**Restore it:**
```bash
npm run restore-backup -- path/to/records-backup-....json
```
This re-creates/overwrites rows by id and never deletes newer rows.

Supabase also keeps its own backups (Dashboard -> Database -> Backups; point-in-time recovery is a paid add-on).

**Schema rollback:** `supabase/schema.sql` only *creates* things (idempotent). To undo it entirely on a
throw-away project: `drop table incoming_documents, outgoing_documents, users cascade;`
**Do not run that on production data.**

## Files in Storage
Uploaded scans live in the private `documents` bucket and are not touched by code rollbacks. Deleting a
record row does not delete its file; remove files from Dashboard -> Storage if needed.
