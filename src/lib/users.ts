import { db } from './supabase';
import { fullName, type AppUser } from './types';

export async function listUsers(): Promise<AppUser[]> {
  const { data, error } = await db()
    .from('users')
    .select('*')
    .order('last_name', { ascending: true })
    .order('first_name', { ascending: true });
  if (error) throw error;
  return (data ?? []) as AppUser[];
}

/** Display names for the "Received by" / "Addressee" dropdowns. */
export async function userNames(): Promise<string[]> {
  return (await listUsers()).map(fullName);
}

export async function getUser(id: number): Promise<AppUser | null> {
  const { data, error } = await db().from('users').select('*').eq('id', id).maybeSingle();
  if (error) throw error;
  return (data as AppUser) ?? null;
}
