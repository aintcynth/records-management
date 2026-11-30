'use server';

import bcrypt from 'bcryptjs';
import { redirect } from 'next/navigation';
import { createSession, destroySession } from '@/lib/auth';
import { db } from '@/lib/supabase';
import { fullName, type AppUser } from '@/lib/types';

// Compared against when the username does not exist, so response time doesn't reveal valid usernames.
let dummyHash: string | null = null;

export async function loginAction(formData: FormData) {
  const username = String(formData.get('username') ?? '').trim();
  const password = String(formData.get('password') ?? '');
  if (!username || !password) redirect('/login?error=emptyfields');

  const { data, error } = await db().from('users').select('*').eq('username', username).maybeSingle();
  if (error) {
    console.error('login lookup failed', error.message);
    redirect('/login?error=server');
  }
  const user = data as AppUser | null;

  dummyHash ??= bcrypt.hashSync('not-a-real-password', 10);
  // PHP's password_hash() writes "$2y$"; bcryptjs understands "$2b$" - same algorithm.
  const hash = (user?.password_hash ?? dummyHash).replace(/^\$2y\$/, '$2b$');
  const ok = await bcrypt.compare(password, hash);
  if (!user || !ok) redirect('/login?error=invalidlogin');

  await createSession({ uid: user.id, username: user.username, level: user.level, name: fullName(user) });
  redirect('/');
}

export async function logoutAction() {
  await destroySession();
  redirect('/login');
}
