// Reads the old system's phpMyAdmin/MariaDB dump and converts it to rows for the new Postgres tables.
// Pure functions only (no network) so the whole conversion can be tested offline.

const ESC = { n: '\n', r: '\r', t: '\t', 0: '\0', b: '\b', Z: '\x1a' };

/** Parse every `INSERT INTO `t` (cols) VALUES (...),(...);` statement -> { table: [ {col: value} ] }. */
export function parseDump(sql) {
  const tables = {};
  const head = /INSERT INTO `(\w+)` \(([^)]*)\) VALUES/g;
  let m;
  while ((m = head.exec(sql))) {
    const table = m[1];
    const cols = m[2].split(',').map((c) => c.trim().replace(/`/g, ''));
    let i = head.lastIndex;
    const out = (tables[table] ??= []);
    for (;;) {
      while (' \r\n\t,'.includes(sql[i])) i++;
      if (sql[i] === ';') break;
      if (sql[i] !== '(') throw new Error(`Unexpected "${sql.slice(i, i + 30)}" in ${table}`);
      i++;
      const row = [];
      for (;;) {
        while (' \r\n\t'.includes(sql[i])) i++;
        if (sql[i] === "'") {
          i++;
          let s = '';
          for (;;) {
            const c = sql[i];
            if (c === '\\') {
              const n = sql[i + 1];
              s += ESC[n] ?? n;
              i += 2;
            } else if (c === "'") {
              if (sql[i + 1] === "'") {
                s += "'";
                i += 2;
              } else {
                i++;
                break;
              }
            } else {
              s += c;
              i++;
            }
          }
          row.push(s);
        } else {
          let j = i;
          while (sql[j] !== ',' && sql[j] !== ')') j++;
          const tok = sql.slice(i, j).trim();
          row.push(tok.toUpperCase() === 'NULL' ? null : tok);
          i = j;
        }
        while (' \r\n\t'.includes(sql[i])) i++;
        if (sql[i] === ',') {
          i++;
          continue;
        }
        if (sql[i] !== ')') throw new Error(`Bad row end in ${table}`);
        i++;
        break;
      }
      if (row.length !== cols.length) throw new Error(`${table}: ${row.length} values for ${cols.length} columns`);
      out.push(Object.fromEntries(cols.map((c, k) => [c, row[k]])));
    }
    head.lastIndex = i;
  }
  return tables;
}

const s = (v) => (v == null ? '' : String(v).replace(/\u0000/g, '').trim());
const orNull = (v) => (s(v) === '' ? null : s(v));
const iso = (y, m, d) => `${y}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
const dim = (y, m) => new Date(Date.UTC(y, m, 0)).getUTCDate();

/**
 * Old dates are free text: "11/29/26", "11/29/2026", "02/ 02/26", "0219/25", "05/0/24" ...
 * Returns { value, note } where note is set whenever the text had to be repaired or could not be read.
 */
export function normDate(raw) {
  const t = s(raw).replace(/\s+/g, '');
  if (!t) return { value: null };
  if (/^\d{4}-\d{2}-\d{2}/.test(t)) return { value: t.slice(0, 10) };
  let mo, d, y, repaired = false;
  let m = t.match(/^(\d{1,2})\/(\d{1,2})\/(\d{2}|\d{4})$/);
  if (m) [, mo, d, y] = m;
  else if ((m = t.match(/^(\d{2})(\d{2})\/(\d{2}|\d{4})$/))) ([, mo, d, y] = m), (repaired = true); // "0219/25"
  else return { value: null, note: 'unreadable date' };
  mo = +mo; d = +d; y = +y; y = y < 100 ? 2000 + y : y;
  if (mo < 1 || mo > 12) return { value: null, note: 'invalid month' };
  if (d === 0) return { value: iso(y, mo, 1), note: 'day was 0; used the 1st of the month' };
  if (d > dim(y, mo)) return { value: null, note: 'invalid day' };
  return { value: iso(y, mo, d), ...(repaired || /\s/.test(String(raw)) ? { note: 'repaired formatting' } : {}) };
}

/** "26-0123-B" -> {year:26, series:123, alpha:"B"}; falls back to the stored columns. */
function ctrlParts(num, yr, series, alpha) {
  const m = s(num).match(/^(\d{1,2})-(\d{1,6})(?:-([A-Za-z]+))?$/);
  if (m) return { year: +m[1], series: +m[2], alpha: m[3]?.toUpperCase() ?? null };
  return { year: Number.parseInt(s(yr), 10) % 100, series: Number.parseInt(s(series), 10), alpha: orNull(alpha)?.toUpperCase() ?? null };
}

export function convert(tables) {
  const report = [];
  const note = (table, ctrl, field, original, used, reason) => report.push({ table, ctrl, field, original, used, reason });

  // ---------------- users ----------------
  const users = (tables.tbl_users ?? []).map((r) => ({
    username: s(r.user_Uname),
    password_hash: s(r.user_Pword), // PHP "$2y$" bcrypt hashes are accepted as-is by the new login
    level: [1, 2, 3].includes(Number(r.user_Level)) ? Number(r.user_Level) : 3,
    first_name: s(r.user_Fname),
    middle_name: orNull(r.user_Mname),
    middle_initial: orNull(r.user_MInitial),
    last_name: s(r.user_Lname),
    job_position: orNull(r.user_position),
    designation: orNull(r.user_desig),
    unit: orNull(r.user_unit),
  }));

  const seen = { incoming: new Set(), outgoing: new Set() };

  // ---------------- incoming ----------------
  const incoming = [...(tables.tbl_incoming ?? [])]
    .sort((a, b) => Number(a.ind_id) - Number(b.ind_id))
    .map((r) => {
      const c = ctrlParts(r.ind_ctrlnum, r.ind_ctrlyear, r.ind_ctrlseries, r.ind_docalp);
      const ctrl_num = s(r.ind_ctrlnum);
      const fix = (field, raw) => {
        const d = normDate(raw);
        if (d.note) note('incoming', ctrl_num, field, s(raw), d.value, d.note);
        return d.value;
      };
      const routed = fix('date_routed', r.ind_docsig);
      let received = fix('date_received', r.ind_docdte);
      if (!received) {
        received = routed ?? iso(2000 + c.year, 1, 1);
        note('incoming', ctrl_num, 'date_received', s(r.ind_docdte), received, 'missing; used date routed / start of control-number year');
      }
      const hasDeadline = s(r.ind_docded) === 'Yes';
      const deadline = hasDeadline ? fix('deadline', r.ind_docdod) : null;
      const dup = seen.incoming.has(ctrl_num);
      seen.incoming.add(ctrl_num);
      return {
        ctrl_year: c.year, ctrl_series: c.series, ctrl_alpha: c.alpha, ctrl_num, legacy_duplicate: dup,
        doc_type: s(r.ind_doctyp), subject: s(r.ind_docsub), origin: s(r.ind_docfrm),
        source: s(r.ind_docsrc) === 'Personal' ? 'Personal' : 'E-mail',
        received_by: s(r.ind_docrec), date_received: received, addressee: s(r.ind_docadr),
        date_routed: routed, remarks: orNull(r.ind_docrem), action_class: orNull(r.ind_docact),
        filed: s(r.ind_docfld) === 'Yes', location: orNull(r.ind_docloc),
        has_deadline: hasDeadline && !!deadline, deadline, action_taken: orNull(r.ind_docdla),
        file_path: null, // PDFs live on the old host; re-upload through the app
        _legacy_upload: orNull(r.ind_upload),
      };
    });

  // ---------------- outgoing ----------------
  const outgoing = [...(tables.tbl_outgoing ?? [])]
    .sort((a, b) => Number(a.oud_id) - Number(b.oud_id))
    .map((r) => {
      const c = ctrlParts(r.oud_ctrlnum, r.oud_ctrlyear, r.oud_ctrlseries, r.oud_alphaseries);
      const ctrl_num = s(r.oud_ctrlnum);
      const fix = (field, raw) => {
        const d = normDate(raw);
        if (d.note) note('outgoing', ctrl_num, field, s(raw), d.value, d.note);
        return d.value;
      };
      let docDate = fix('date_document', r.oud_docdte);
      if (!docDate) {
        docDate = iso(2000 + c.year, 1, 1);
        note('outgoing', ctrl_num, 'date_document', s(r.oud_docdte), docDate, 'missing; used start of control-number year');
      }
      // oud_docnum is the number the old app displayed and incremented (oud_doccnt is unreliable).
      const docCount = Number.parseInt(s(r.oud_docnum), 10) || Number.parseInt(s(r.oud_doccnt), 10) || 0;
      const docAlpha = orNull(r.oud_alphanum)?.toUpperCase() ?? null;
      const dup = seen.outgoing.has(ctrl_num);
      seen.outgoing.add(ctrl_num);
      return {
        ctrl_year: c.year, ctrl_series: c.series, ctrl_alpha: c.alpha, ctrl_num, legacy_duplicate: dup,
        doc_type: s(r.oud_doctype), doc_count: docCount, doc_alpha: docAlpha,
        doc_number: docAlpha ? `${docCount} - ${docAlpha}` : String(docCount),
        subject: s(r.oud_docsub), date_document: docDate, recipient: s(r.oud_docloc),
        date_sent: fix('date_sent', r.oud_docsnt), action_taken: orNull(r.oud_docacttkn),
        filed_location: orNull(r.oud_docfld), file_path: null,
        _legacy_upload: orNull(r.oud_upload),
      };
    });

  return { users, incoming, outgoing, report };
}

/** Columns that exist in the database (drops helper fields such as _legacy_upload). */
export const strip = (rows) => rows.map(({ _legacy_upload, ...r }) => r);

// ---------------- SQL output (for pasting into the Supabase SQL Editor) ----------------
const lit = (v) => {
  if (v === null || v === undefined) return 'null';
  if (typeof v === 'boolean') return v ? 'true' : 'false';
  if (typeof v === 'number') return String(v);
  return `'${String(v).replace(/\u0000/g, '').replace(/'/g, "''")}'`;
};

/** Returns [{name, sql}] files, each at most ~maxBytes, each a set of plain INSERT statements. */
export function emitSql({ users, incoming, outgoing }, maxBytes = 1_200_000) {
  const files = [];
  const make = (prefix, table, rows, tail = '') => {
    if (!rows.length) return;
    const cols = Object.keys(rows[0]);
    let part = 1, buf = '', n = 0;
    const flush = () => {
      if (!buf) return;
      files.push({ name: `${prefix}_${String(part++).padStart(2, '0')}.sql`, sql: buf });
      buf = '';
    };
    for (let i = 0; i < rows.length; i += 100) {
      const stmt = `insert into public.${table} (${cols.join(', ')}) values\n` +
        rows.slice(i, i + 100).map((r) => `(${cols.map((c) => lit(r[c])).join(', ')})`).join(',\n') + `${tail};\n`;
      if (buf && buf.length + stmt.length > maxBytes) flush();
      buf += stmt;
      n++;
    }
    flush();
  };
  const upsertUsers = `\non conflict (username) do update set password_hash = excluded.password_hash, level = excluded.level, first_name = excluded.first_name, middle_name = excluded.middle_name, middle_initial = excluded.middle_initial, last_name = excluded.last_name, job_position = excluded.job_position, designation = excluded.designation, unit = excluded.unit`;
  make('1_users', 'users', users, upsertUsers);
  make('2_incoming', 'incoming_documents', incoming);
  make('3_outgoing', 'outgoing_documents', outgoing);
  return files;
}
