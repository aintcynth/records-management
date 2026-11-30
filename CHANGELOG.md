# Changelog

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
