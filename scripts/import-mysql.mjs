// Import existing data from the old PHP/MySQL system into Supabase.
//
// 1. In phpMyAdmin open each table -> Export -> Format: CSV -> "Put columns names in the first line".
// 2. Run (any subset of the three is fine; safe to re-run, rows are matched on username / control number):
//    npm run import-mysql -- --users tbl_users.csv --incoming tbl_incoming.csv --outgoing tbl_outgoing.csv
//
// Not migrated: the uploaded PDFs themselves (they live in ../uploads on the old host).
// Records keep a blank file so you can re-upload through the new "Upload" button.
import fs from 'node:fs';
import { parse } from 'csv-parse/sync';
import { arg, chunked, client } from './_lib.mjs';

const sb = client();

const read = (p) => parse(fs.readFileSync(p), { columns: true, skip_empty_lines: true, bom: true, relax_quotes: true });
const s = (v) => (v == null ? '' : String(v).trim());
const orNull = (v) => (s(v) === '' ? null : s(v));
const int = (v) => Number.parseInt(s(v), 10);

/** "11/29/26", "11/29/2026" or "2026-11-29" -> "2026-11-29" (null when unreadable). */
function date(v) {
  const t = s(v);
  if (!t) return null;
  if (/^\d{4}-\d{2}-\d{2}/.test(t)) return t.slice(0, 10);
  const m = t.match(/^(\d{1,2})\/(\d{1,2})\/(\d{2,4})$/);
  if (!m) return null;
  const y = m[3].length === 2 ? 2000 + Number(m[3]) : Number(m[3]);
  return `${y}-${m[1].padStart(2, '0')}-${m[2].padStart(2, '0')}`;
}

async function load(label, table, rows, conflict) {
  let ok = 0;
  const failed = [];
  await chunked(rows, 200, async (batch, offset) => {
    const { error } = await sb.from(table).upsert(batch, { onConflict: conflict });
    if (!error) return void (ok += batch.length);
    // Retry row by row so one bad record doesn't hide the rest.
    for (let i = 0; i < batch.length; i++) {
      const { error: e } = await sb.from(table).upsert(batch[i], { onConflict: conflict });
      if (e) failed.push(`row ${offset + i + 2}: ${e.message}`);
      else ok++;
    }
  });
  console.log(`${label}: ${ok} imported, ${failed.length} failed`);
  failed.slice(0, 20).forEach((f) => console.log('   ', f));
}

const usersFile = arg('users');
const incomingFile = arg('incoming');
const outgoingFile = arg('outgoing');
if (!usersFile && !incomingFile && !outgoingFile) {
  console.error('Pass at least one of --users / --incoming / --outgoing (CSV files).');
  process.exit(1);
}

if (usersFile) {
  const rows = read(usersFile).map((r) => ({
    username: s(r.user_Uname),
    // PHP password_hash() output ($2y$) is accepted as-is: the login code understands it.
    password_hash: s(r.user_Pword),
    level: [1, 2, 3].includes(int(r.user_Level)) ? int(r.user_Level) : 3,
    first_name: s(r.user_Fname),
    middle_name: orNull(r.user_Mname),
    middle_initial: orNull(r.user_MInitial),
    last_name: s(r.user_Lname),
    job_position: orNull(r.user_position),
    designation: orNull(r.user_desig),
    unit: orNull(r.user_unit),
  }));
  await load('users', 'users', rows.filter((r) => r.username && r.password_hash), 'username');
}

if (incomingFile) {
  const rows = read(incomingFile).map((r) => {
    const deadline = date(r.ind_docdod);
    return {
      ctrl_year: int(r.ind_ctrlyear),
      ctrl_series: int(r.ind_ctrlseries),
      ctrl_alpha: orNull(r.ind_docalp),
      ctrl_num: s(r.ind_ctrlnum),
      doc_type: s(r.ind_doctyp),
      subject: s(r.ind_docsub),
      origin: s(r.ind_docfrm),
      source: s(r.ind_docsrc) === 'Personal' ? 'Personal' : 'E-mail',
      received_by: s(r.ind_docrec),
      date_received: date(r.ind_docdte) ?? new Date().toISOString().slice(0, 10),
      addressee: s(r.ind_docadr),
      date_routed: date(r.ind_docsig),
      remarks: orNull(r.ind_docrem),
      action_class: orNull(r.ind_docact),
      // ASSUMPTION: ind_docres holds the "Document Filed" Yes/No answer (see README "Open questions").
      filed: s(r.ind_docfld ?? r.ind_docres).toLowerCase() === 'yes',
      location: orNull(r.ind_docloc),
      has_deadline: !!deadline,
      deadline,
      action_taken: orNull(r.ind_docdla),
    };
  });
  await load('incoming', 'incoming_documents', rows.filter((r) => r.ctrl_num), 'ctrl_num');
}

if (outgoingFile) {
  const rows = read(outgoingFile).map((r) => ({
    ctrl_year: int(r.oud_ctrlyear),
    ctrl_series: int(r.oud_ctrlseries),
    ctrl_alpha: orNull(r.oud_alphaseries),
    ctrl_num: s(r.oud_ctrlnum),
    doc_type: s(r.oud_doctype),
    doc_count: int(r.oud_doccnt) || int(r.oud_docnum) || 0,
    doc_alpha: orNull(r.oud_alphanum),
    doc_number: s(r.oud_docnum),
    subject: s(r.oud_docsub),
    date_document: date(r.oud_docdte) ?? new Date().toISOString().slice(0, 10),
    recipient: s(r.oud_docloc),
    date_sent: date(r.oud_docsnt),
    action_taken: orNull(r.oud_docacttkn),
    filed_location: orNull(r.oud_docfld),
  }));
  await load('outgoing', 'outgoing_documents', rows.filter((r) => r.ctrl_num), 'ctrl_num');
}
