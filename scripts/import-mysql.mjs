// Import the old PHP/MySQL data (a phpMyAdmin .sql dump) into Supabase.
//
//   1. Check first (changes nothing):   npm run import-mysql -- --sql dump.sql --dry-run
//   2a. Import directly:                npm run import-mysql -- --sql dump.sql
//   2b. ...or make SQL files you paste into the Supabase SQL Editor (no keys needed):
//                                        npm run import-mysql -- --sql dump.sql --emit-sql legacy-import
//
// Direct import refuses to run if the document tables already contain rows, so it can't create doubles.
// Users are matched on username (an existing account with the same username gets the old password/profile).
// Uploaded PDFs are NOT in a SQL dump; records are imported without a file and can be re-uploaded in the app.
import fs from 'node:fs';
import path from 'node:path';
import { chunked, client, arg, flag } from './_lib.mjs';
import { convert, emitSql, parseDump, strip } from './_legacy.mjs';

const file = arg('sql');
if (!file || !fs.existsSync(file)) {
  console.error('Usage: npm run import-mysql -- --sql path/to/dump.sql [--dry-run | --emit-sql OUTDIR]');
  process.exit(1);
}

const tables = parseDump(fs.readFileSync(file, 'utf8'));
const { users, incoming, outgoing, report } = convert(tables);
const dupIn = incoming.filter((r) => r.legacy_duplicate).length;
const dupOut = outgoing.filter((r) => r.legacy_duplicate).length;
const withFiles = (rows) => rows.filter((r) => r._legacy_upload).length;

console.log(`Read from dump:  users ${users.length} | incoming ${incoming.length} | outgoing ${outgoing.length}`);
console.log(`Kept as legacy duplicates (control number issued twice by the old system): incoming ${dupIn}, outgoing ${dupOut}`);
console.log(`Records that had an uploaded file on the old host (re-upload needed): incoming ${withFiles(incoming)}, outgoing ${withFiles(outgoing)}`);
console.log(`Dates repaired or defaulted: ${report.length}`);

const reportFile = path.resolve('legacy-import-report.json');
fs.writeFileSync(
  reportFile,
  JSON.stringify(
    {
      date_fixes: report,
      records_with_old_files: {
        incoming: incoming.filter((r) => r._legacy_upload).map((r) => [r.ctrl_num, r._legacy_upload]),
        outgoing: outgoing.filter((r) => r._legacy_upload).map((r) => [r.ctrl_num, r._legacy_upload]),
      },
    },
    null,
    2,
  ),
);
console.log(`Details written to ${reportFile}`);

const clean = { users, incoming: strip(incoming), outgoing: strip(outgoing) };

if (flag('dry-run')) {
  console.log('Dry run: nothing was written.');
  process.exit(0);
}

const outDir = arg('emit-sql');
if (outDir) {
  fs.mkdirSync(outDir, { recursive: true });
  const files = emitSql(clean);
  for (const f of files) fs.writeFileSync(path.join(outDir, f.name), f.sql);
  console.log(`Wrote ${files.length} SQL file(s) to ${path.resolve(outDir)}. Run them in order in the Supabase SQL Editor.`);
  process.exit(0);
}

const sb = client();
for (const t of ['incoming_documents', 'outgoing_documents']) {
  const { count, error } = await sb.from(t).select('id', { count: 'exact', head: true });
  if (error) {
    console.error(`Cannot read ${t}: ${error.message}\nHave you run supabase/schema.sql (and migrations/001_legacy_duplicates.sql)?`);
    process.exit(1);
  }
  if (count) {
    console.error(`${t} already has ${count} row(s). Refusing to import on top of existing data.`);
    process.exit(1);
  }
}

{
  const { error } = await sb.from('users').upsert(clean.users, { onConflict: 'username' });
  if (error) {
    console.error('users:', error.message);
    process.exit(1);
  }
  console.log(`users: ${clean.users.length} imported`);
}
for (const [label, table, rows] of [
  ['incoming', 'incoming_documents', clean.incoming],
  ['outgoing', 'outgoing_documents', clean.outgoing],
]) {
  let done = 0;
  await chunked(rows, 500, async (batch) => {
    const { error } = await sb.from(table).insert(batch);
    if (error) {
      console.error(`${label}: failed after ${done} rows - ${error.message}`);
      console.error('Nothing else was imported. Clear the table (truncate) and re-run to start clean.');
      process.exit(1);
    }
    done += batch.length;
    process.stdout.write(`\r${label}: ${done}/${rows.length}`);
  });
  console.log();
}
console.log('Done.');
