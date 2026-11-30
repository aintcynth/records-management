'use server';

import bcrypt from 'bcryptjs';
import { redirect } from 'next/navigation';
import { requireLevel } from '@/lib/auth';
import { formStr } from '@/lib/format';
import { db } from '@/lib/supabase';

function profile(fd: FormData) {
  const level = Number.parseInt(formStr(fd, 'level'), 10);
  return {
    level: [1, 2, 3].includes(level) ? level : 3,
    first_name: formStr(fd, 'first_name'),
    middle_name: formStr(fd, 'middle_name') || null,
    middle_initial: formStr(fd, 'middle_initial') || null,
    last_name: formStr(fd, 'last_name'),
    job_position: formStr(fd, 'job_position') || null,
    designation: formStr(fd, 'designation') || null,
    unit: formStr(fd, 'unit') || null,
  };
}

export async function createUserAction(formData: FormData) {
  await requireLevel(1);
  const username = formStr(formData, 'username');
  const password = String(formData.get('password') ?? '');
  const confirm = String(formData.get('password2') ?? '');
  const p = profile(formData);

  if (!username || !password || !p.first_name || !p.last_name) redirect('/users/new?error=emptyfields');
  if (password.length < 8) redirect('/users/new?error=shortpassword');
  if (password !== confirm) redirect('/users/new?error=pwdmismatch');

  const { error } = await db()
    .from('users')
    .insert({ username, password_hash: await bcrypt.hash(password, 10), ...p });
  if (error) {
    if (error.code === '23505') redirect('/users/new?error=usertaken');
    console.error('createUser failed', error.message);
    redirect('/users/new?error=server');
  }
  redirect('/users?msg=created');
}

export async function updateUserAction(formData: FormData) {
  const me = await requireLevel(1);
  const id = Number.parseInt(formStr(formData, 'id'), 10);
  if (!Number.isFinite(id)) redirect('/users?error=invalid');
  const p = profile(formData);
  if (!p.first_name || !p.last_name) redirect(`/users/${id}?error=emptyfields`);
  // Stop the last super admin from locking themselves out by demoting their own account.
  if (id === me.uid && p.level !== 1) redirect(`/users/${id}?error=selfdemote`);

  const update: Record<string, unknown> = { ...p };
  const newPwd = String(formData.get('password') ?? '');
  if (newPwd) {
    if (newPwd.length < 8) redirect(`/users/${id}?error=shortpassword`);
    if (newPwd !== String(formData.get('password2') ?? '')) redirect(`/users/${id}?error=pwdmismatch`);
    update.password_hash = await bcrypt.hash(newPwd, 10);
  }

  const { error } = await db().from('users').update(update).eq('id', id);
  if (error) {
    console.error('updateUser failed', error.message);
    redirect(`/users/${id}?error=server`);
  }
  redirect('/users?msg=updated');
}

export async function deleteUserAction(formData: FormData) {
  const me = await requireLevel(1);
  const id = Number.parseInt(formStr(formData, 'id'), 10);
  if (!Number.isFinite(id)) redirect('/users?error=invalid');
  if (id === me.uid) redirect('/users?error=selfdelete');

  const { error } = await db().from('users').delete().eq('id', id);
  if (error) {
    console.error('deleteUser failed', error.message);
    redirect('/users?error=server');
  }
  redirect('/users?msg=deleted');
}
