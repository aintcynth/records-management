import { cookies } from 'next/headers';
import { redirect } from 'next/navigation';
import { SESSION_COOKIE, SESSION_HOURS, signToken, verifyToken, type Session } from './token';

export type { Session };

export async function createSession(session: Session): Promise<void> {
  const token = await signToken(session);
  (await cookies()).set(SESSION_COOKIE, token, {
    httpOnly: true,
    secure: process.env.NODE_ENV === 'production',
    sameSite: 'lax',
    path: '/',
    maxAge: SESSION_HOURS * 3600,
  });
}

export async function destroySession(): Promise<void> {
  (await cookies()).delete(SESSION_COOKIE);
}

export async function getSession(): Promise<Session | null> {
  const token = (await cookies()).get(SESSION_COOKIE)?.value;
  return token ? verifyToken(token) : null;
}

/** For pages and server actions: send to login if there is no valid session. */
export async function requireUser(): Promise<Session> {
  const s = await getSession();
  if (!s) redirect('/login?error=unauthorized');
  return s;
}

/** Level 1 = Super Administrator (lowest number = most privileged). */
export async function requireLevel(maxLevel: number): Promise<Session> {
  const s = await requireUser();
  if (s.level < 1 || s.level > maxLevel) redirect('/?error=forbidden');
  return s;
}
