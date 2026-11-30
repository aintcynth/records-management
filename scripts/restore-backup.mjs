// Restore a JSON backup downloaded from /api/backup (Super Administrator only).
//   npm run restore-backup -- path/to/records-backup-....json
// Rows are upserted by id, so this overwrites changed rows and re-creates deleted ones.
// It never deletes rows that were created after the backup.
import fs from 'node:fs';
import { chunked, client } from './_lib.mjs';

const file = process.argv.slice(2).find((a) => !a.startsWith('--'));
if (!file) {
  console.error('Usage: npm run restore-backup -- path/to/backup.json');
  process.exit(1);
}

const backup = JSON.parse(fs.readFileSync(file, 'utf8'));
if (backup.format !== 'records-management-backup@1') {
  console.error('Unrecognised backup format.');
  process.exit(1);
}

const sb = client();
for (const table of ['users', 'incoming_documents', 'outgoing_documents']) {
  const rows = backup.tables?.[table] ?? [];
  let n = 0;
  await chunked(rows, 200, async (batch) => {
    const { error } = await sb.from(table).upsert(batch, { onConflict: 'id' });
    if (error) {
      console.error(`${table}: ${error.message}`);
      process.exit(1);
    }
    n += batch.length;
  });
  console.log(`${table}: restored ${n} row(s)`);
}
console.log('Done. (Uploaded files in Storage are untouched by backup/restore.)');
