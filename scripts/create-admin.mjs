// Create (or reset) a Super Administrator.
//   npm run create-admin -- --username admin --password "a-long-password" --first Juan --last Cruz
import bcrypt from 'bcryptjs';
import { arg, client } from './_lib.mjs';

const username = arg('username');
const password = arg('password');
const first = arg('first') ?? 'System';
const last = arg('last') ?? 'Administrator';

if (!username || !password || password.length < 8) {
  console.error('Usage: npm run create-admin -- --username NAME --password "min 8 chars" [--first X --last Y]');
  process.exit(1);
}

const sb = client();
const { error } = await sb.from('users').upsert(
  {
    username,
    password_hash: await bcrypt.hash(password, 10),
    level: 1,
    first_name: first,
    last_name: last,
  },
  { onConflict: 'username' },
);
if (error) {
  console.error('Failed:', error.message);
  process.exit(1);
}
console.log(`Super Administrator "${username}" is ready. You can log in now.`);
