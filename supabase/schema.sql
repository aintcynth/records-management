-- =====================================================================
-- Records Management / Documents Tracking System - Supabase schema
-- Run once in: Supabase Dashboard -> SQL Editor -> New query -> Run
-- Safe to re-run (uses IF NOT EXISTS).
-- Replaces the MySQL tables tbl_users, tbl_incoming, tbl_outgoing.
-- =====================================================================

create table if not exists public.users (
  id              bigint generated always as identity primary key,
  username        text not null unique,
  password_hash   text not null,
  level           smallint not null default 3 check (level in (1, 2, 3)), -- 1 super admin, 2 administrator, 3 user
  first_name      text not null,
  middle_name     text,
  middle_initial  text,
  last_name       text not null,
  job_position    text,
  designation     text,
  unit            text,
  created_at     timestamptz not null default now()
);

create table if not exists public.incoming_documents (
  id             bigint generated always as identity primary key,
  ctrl_year      smallint not null,            -- 2-digit year, e.g. 26
  ctrl_series    integer  not null,            -- running number within the year
  ctrl_alpha     text,                         -- A, B, ... AA when a document is "inserted"
  ctrl_num       text not null,                -- 26-0001 or 26-0001-A (unique unless legacy_duplicate)
  legacy_duplicate boolean not null default false, -- imported record that shares a control no. with an older one
  doc_type       text not null,
  subject        text not null,
  origin        text not null,                -- "From"
  source         text not null check (source in ('E-mail', 'Personal')),
  received_by    text not null,
  date_received  date not null default ((now() at time zone 'Asia/Manila')::date),
  addressee      text not null,
  date_routed    date,
  remarks        text,                         -- directives; empty = still pending routing
  action_class   text,
  filed          boolean not null default false,
  location       text,
  has_deadline   boolean not null default false,
  deadline       date,
  action_taken   text,
  file_path      text,                         -- object path inside the "documents" bucket
  created_by     bigint references public.users (id) on delete set null,
  created_at     timestamptz not null default now()
);

-- Control numbers stay unique for everything created in this app. The old PHP system let ~135 numbers be
-- issued twice (race condition); those imported rows are flagged legacy_duplicate and kept, not merged.
create unique index if not exists incoming_ctrl_num_uniq on public.incoming_documents (ctrl_num) where not legacy_duplicate;

create index if not exists incoming_order_idx   on public.incoming_documents (ctrl_year desc, ctrl_series desc);
create index if not exists incoming_received_idx on public.incoming_documents (date_received);
create index if not exists incoming_addressee_idx on public.incoming_documents (addressee);

create table if not exists public.outgoing_documents (
  id             bigint generated always as identity primary key,
  ctrl_year      smallint not null,
  ctrl_series    integer  not null,
  ctrl_alpha     text,
  ctrl_num       text not null,
  legacy_duplicate boolean not null default false,
  doc_type       text not null,
  doc_count      integer not null,            -- running document number per type per year
  doc_alpha      text,                         -- letter when inserted, e.g. "12 - A"
  doc_number     text not null,                -- display value: "12" or "12 - A"
  subject        text not null,
  date_document  date not null,
  recipient      text not null,
  date_sent      date,                         -- null = still pending update
  action_taken   text,
  filed_location text,
  file_path      text,
  created_by     bigint references public.users (id) on delete set null,
  created_at     timestamptz not null default now()
);

create unique index if not exists outgoing_ctrl_num_uniq on public.outgoing_documents (ctrl_num) where not legacy_duplicate;

create index if not exists outgoing_order_idx on public.outgoing_documents (ctrl_year desc, ctrl_series desc);
create index if not exists outgoing_date_idx  on public.outgoing_documents (date_document);

-- ---------------------------------------------------------------------
-- Row Level Security: lock everything down.
-- The app talks to Supabase only from the server with the service-role
-- key (which bypasses RLS). With RLS on and NO policies, the public anon
-- key can read/write nothing.
-- ---------------------------------------------------------------------
alter table public.users               enable row level security;
alter table public.incoming_documents  enable row level security;
alter table public.outgoing_documents  enable row level security;

-- ---------------------------------------------------------------------
-- Storage: private bucket for scanned PDFs / images (10 MB per file).
-- Files are only reachable through short-lived signed URLs issued by
-- the app after the user is authenticated.
-- ---------------------------------------------------------------------
insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values (
  'documents', 'documents', false, 10485760,
  array['application/pdf', 'image/png', 'image/jpeg', 'image/webp']
)
on conflict (id) do update
  set public = false,
      file_size_limit = excluded.file_size_limit,
      allowed_mime_types = excluded.allowed_mime_types;
