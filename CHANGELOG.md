# Changelog

## 1.1.1 - 2026-12-05 (restore point: commit acca960, the state before this change)
Text-encoding fix for migrated data.
- The old PHP app stored UTF-8 text in latin1 tables, so the dump contained garbled text ("NiÃ±o"). `scripts/_legacy.mjs`
  now repairs it during conversion (284 fields repaired; 3 fields ending in a truncated closing quote are left as-is).
- `supabase/migrations/002_fix_legacy_encoding.sql`: run once if you already imported the first version. Idempotent,
  leaves correct text untouched. Tested in PGlite: repaired data is identical to a fresh corrected import.

## 1.1.0 - 2026-12-01 (restore point: commit b485064, the state before this change)
Migration of the real production dump (13,863 incoming, 7,192 outgoing, 16 users).
- `scripts/import-mysql.mjs` now reads the phpMyAdmin `.sql` dump directly (was CSV): `--dry-run`, `--emit-sql DIR`, direct import.
  Shared conversion in `scripts/_legacy.mjs` (parser cross-checked field-by-field against an independent parser).
- Schema: `legacy_duplicate` flag; `ctrl_num` uniqueness is now a partial unique index. Upgrade with
  `supabase/migrations/001_legacy_duplicates.sql`.
- Tolerant date repair for malformed legacy dates, each logged to `legacy-import-report.json`.
- Tested against a real Postgres engine (PGlite): fresh schema and upgrade path, counts, constraints, idempotent user upsert.
- Scripts no longer need `node --env-file`; `.env.local` is read if present. Removed the `csv-parse` dependency.

## 1.0.0 — 2026-11-29 (restore point: `restore-1.0.0-initial`)
Initial port of the PHP/MySQL Documents Tracking System to Next.js 15 + Supabase, built from
`aintcynth/records-management` @ 592ca41.

- Login (bcrypt, signed cookie), role levels 1/2/3, Users admin (level 1).
- Incoming: register, list with search/filters/pagination, insert (lettered), edit subject, route queue,
  action taken, PDF/image upload + viewer, trail sheet (A4 print), Excel export.
- Outgoing: register with per-type document numbers, insert, update/dispatch queue, upload + viewer, Excel export.
- Supabase: schema + RLS, private storage bucket with signed URLs, direct-to-storage uploads.
- Tooling: `create-admin`, `import-mysql` (CSV from phpMyAdmin), `restore-backup`, `/api/backup`.
- Security fixes vs. original: parameterised queries (old code interpolated `$_GET` into SQL), no secrets in
  source, backup behind login instead of a URL token, upload type/size validation, security headers.
