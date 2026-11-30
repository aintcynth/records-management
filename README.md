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
In phpMyAdmin export `tbl_users`, `tbl_incoming`, `tbl_outgoing` as **CSV with column names in the first line**, then:
```bash
npm run import-mysql -- --users tbl_users.csv --incoming tbl_incoming.csv --outgoing tbl_outgoing.csv
```
Existing PHP password hashes keep working (users log in with their old passwords). Re-running is safe.
Old PDFs are not copied automatically — re-upload them with each record's **Upload** button.

## Roles
| Level | Role | Can |
|---|---|---|
| 1 | Super Administrator | everything, incl. Users and `/api/backup` |
| 2 | Administrator | incoming / outgoing / trail sheet / export |
| 3 | User | same as level 2 for now |

The original login sent each level to its own folder (`Admin/`, `Director/`, `User/`), but those folders are not in the
GitHub repo, so I could not see how their rights differed. Tell me the intended differences and I'll enforce them.

## Open questions to confirm
- `ind_docres` meaning and the exact incoming "pending" rule (see `CLAUDE.md`). The old registration handler
  `includes/dts_reg.inc.php` was missing from the repo; upload it or an SQL dump if you want these matched exactly.
- Trail sheet staff names are hard-coded in `src/lib/trail.ts` (as in the original) — edit when staff change.

See `ROLLBACK.md` for undoing code, deployments or data, and `CLAUDE.md` for the old-to-new file map.

> **Migration note:** the original PHP/MySQL application now lives in [`legacy-php/`](legacy-php/) (unchanged).
> The app at the repo root is the Next.js + Supabase version described above.
