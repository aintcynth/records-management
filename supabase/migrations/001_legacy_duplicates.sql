-- Run ONCE in the Supabase SQL Editor if you already ran an earlier version of schema.sql
-- (i.e. your tables exist and ctrl_num is still declared UNIQUE). Safe to re-run.
--
-- Why: your old database contains control numbers that were issued twice. They must be imported as-is,
-- so uniqueness is now enforced only for records that are NOT flagged legacy_duplicate.

alter table public.incoming_documents add column if not exists legacy_duplicate boolean not null default false;
alter table public.outgoing_documents add column if not exists legacy_duplicate boolean not null default false;

alter table public.incoming_documents drop constraint if exists incoming_documents_ctrl_num_key;
alter table public.outgoing_documents drop constraint if exists outgoing_documents_ctrl_num_key;

create unique index if not exists incoming_ctrl_num_uniq on public.incoming_documents (ctrl_num) where not legacy_duplicate;
create unique index if not exists outgoing_ctrl_num_uniq on public.outgoing_documents (ctrl_num) where not legacy_duplicate;

-- The earlier schema also had a trail_group column on users; the app no longer uses it.
alter table public.users drop column if exists trail_group;
