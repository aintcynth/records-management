# CLAUDE.md — working agreement for this repo

Owner's standing instructions (from the Claude Project "records-management"):

1. **Every prompt: read everything that was uploaded** (project docs, the GitHub repo
   `aintcynth/records-management`, any attachments) before changing anything.
2. **Update this file and `CHANGELOG.md` on every major change.**
3. **Always keep a way to roll back** — see `ROLLBACK.md`. Tag a restore point *before* risky work.
4. Act as a senior full-stack developer: Vercel hosting, Supabase for database **and** file storage.

## What this is
Documents Tracking System for TESDA Cagayan Provincial Office - Region II. A port of the original
PHP/MySQL app (https://github.com/aintcynth/records-management) to Next.js 15 + Supabase.

## Source-of-truth mapping (old PHP -> new)
| Old file(s) | New route / file |
|---|---|
| `index.php`, `login.php`, `logout.php` | `/login`, `src/app/actions/auth.ts` |
| `Home.php`, `header.php` | `/` (dashboard), `src/components/Navbar.tsx` |
| `Incoming.php` (list + register modal) | `/incoming`, `/incoming/new` |
| `Insert.php` | `/incoming/[id]/insert` |
| `EditIncoming.php` (subject only) | `/incoming/[id]/edit` |
| `Update.php`, `incomingupdate.php` | `/incoming/[id]/routing`, `/incoming/queue` |
| `Updateactiontaken.php` | `/incoming/[id]/action` |
| `Outgoing.php`, `AddOutgoing.php` | `/outgoing`, `/outgoing/new` |
| `ODInsert.php`, `InsOutgoing.php` | `/outgoing/[id]/insert` |
| `O_Update.php`, `outgoingupdate.php` | `/outgoing/[id]/update`, `/outgoing/queue` |
| `Upload.php`, `Uploadconfirm.php`, `View.php` | `/…/[id]/upload`, `/…/[id]/view`, `/api/upload/*`, `/api/files/*` |
| `Users.php`, `signup.php` | `/users` (+`/new`, `/[id]`), level 1 only |
| `trailsheet.php` | `/trailsheet/incoming/[id]` (people list in `src/lib/trail.ts`) |
| `backup-db.php` | `/api/backup` (Super Admin only) + `npm run restore-backup` |
| Excel export | `/api/export/incoming`, `/api/export/outgoing` |

Column mapping (MySQL -> Postgres) lives in `scripts/import-mysql.mjs`.

## Conventions
- Server-only Supabase access with the service-role key (`src/lib/supabase.ts`); RLS is ON with no
  policies, so the public anon key can read nothing. Never expose the service key to the browser.
- Auth: bcrypt + signed JWT cookie (`src/lib/token.ts`, 8 h). Levels: 1 Super Admin, 2 Administrator, 3 User.
- Control numbers: `yy-0001`, inserted records `yy-0001-A`. Allocated in `src/lib/incoming.ts` / `outgoing.ts`
  with retry on the unique constraint.
- Dates are real `date` columns (old system stored text `m/d/y`); displayed as `mm/dd/yy`.
- Run `npx tsc --noEmit` and `npx next build` before declaring work done.

## Known gaps / assumptions (keep updated)
- `includes/dts_reg.inc.php` (the old registration handler) is **not in the repo**, so two old columns are inferred:
  `ind_docres` -> `filed`, and deadline-yes/no is derived from whether `ind_docdod` has a date.
- Old uploaded PDFs are not migrated automatically (they are on the old host).
- Incoming "pending" = no directives (`remarks` empty). The old rule also counted `ind_docres = 'No'`.
- Only incoming has a trail sheet (matches the original).
