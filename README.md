# Documents Tracking System

TESDA Cagayan Provincial Office - Region II. Next.js 15 (App Router) on **Vercel**, **Supabase** for the
Postgres database and private file storage. Ported from the original PHP/MySQL app.

## 1. Supabase (≈5 min)
1. Create a project at supabase.com.
2. **SQL Editor -> New query**, paste all of `supabase/schema.sql`, **Run**. This creates the tables, locks them
   down with RLS, and creates the private `documents` storage bucket.
3. **Project Settings -> API**: copy the *Project URL*, *anon* key and *service_role* key.

## 2. Run locally
```bash
cp .env.example .env.local      # fill in the values
openssl rand -base64 48         # paste output as SESSION_SECRET
npm install
npm run create-admin -- --username admin --password "choose-a-long-password" --first Juan --last Cruz
npm run dev                     # http://localhost:3000
```

## 3. Deploy to Vercel
1. Push this folder to a GitHub repo and **Import** it in Vercel (framework: Next.js, no settings needed).
2. **Settings -> Environment Variables**: add every name from `.env.example`
   (`SUPABASE_URL`, `SUPABASE_SERVICE_ROLE_KEY`, `NEXT_PUBLIC_SUPABASE_URL`, `NEXT_PUBLIC_SUPABASE_ANON_KEY`,
   `SESSION_SECRET`, optional `SIGNATORY_NAME`). The service-role key must **not** have a `NEXT_PUBLIC_` prefix.
3. Deploy. Then create your admin (step 2 command works against the same Supabase project).

## 4. Move the old data
Use the phpMyAdmin **SQL dump** of the old database (Export -> SQL). Do these in order.

**Step 0 - database must be current.** New project: run `supabase/schema.sql`. Project created earlier: also run
`supabase/migrations/001_legacy_duplicates.sql` once (the old data contains control numbers that were issued twice,
so uniqueness is now enforced only for records created in the new app).

**Step 1 - check (changes nothing):**
```bash
npm run import-mysql -- --sql path/to/dump.sql --dry-run
```
It prints the counts and writes `legacy-import-report.json` listing every date it had to repair and every record
that had an uploaded file on the old host.

**Step 2 - import, either way:**
- *Direct* (needs `.env.local`): `npm run import-mysql -- --sql path/to/dump.sql`
  Refuses to run if the document tables already have rows, so it can't create doubles.
- *No terminal keys needed*: `npm run import-mysql -- --sql path/to/dump.sql --emit-sql legacy-import`
  then open each file in `legacy-import/` **in order** (`1_users`, `2_incoming_01..`, `3_outgoing_01..`) and run it in
  Supabase **SQL Editor**. Each file is about 1.2 MB; run each one once.

What happens to the data:
- Old PHP password hashes keep working: users sign in with their old passwords. A user with the same username that
  you already created in Supabase is replaced by the old profile and password.
- Control numbers that appear more than once in the old data (all rows are kept, nothing merged) are flagged
  `legacy_duplicate`. New records still get unique numbers.
- Dates stored as text are converted. A few malformed ones are repaired or defaulted and listed in the report.
- **Uploaded PDFs are not in a SQL dump.** The report lists which records had one; re-upload with each record's **Upload** button.
- Outgoing records almost all have no "date sent", so they appear in the outgoing pending queue exactly as in the old system.

## Roles
| Level | Role | Can |
|---|---|---|
| 1 | Super Administrator | everything, incl. Users and `/api/backup` |
| 2 | Administrator | incoming / outgoing / trail sheet / export |
| 3 | User | same as level 2 for now |

The original login sent each level to its own folder (`Admin/`, `Director/`, `User/`), but those folders are not in the
GitHub repo, so I could not see how their rights differed. Tell me the intended differences and I'll enforce them.

## Open questions to confirm
- User levels 2 and 3 currently have identical access (the old `Admin/`, `Director/`, `User/` folders were never in the repo).
- Trail sheet staff names are hard-coded in `src/lib/trail.ts` (as in the original) — edit when staff change.

See `ROLLBACK.md` for undoing code, deployments or data, and `CLAUDE.md` for the old-to-new file map.

> **Migration note:** the original PHP/MySQL application now lives in [`legacy-php/`](legacy-php/) (unchanged).
> The app at the repo root is the Next.js + Supabase version described above.
