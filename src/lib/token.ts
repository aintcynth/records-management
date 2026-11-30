// Edge-safe (used by middleware): only depends on `jose`.
import { SignJWT, jwtVerify } from 'jose';

export const SESSION_COOKIE = 'dts_session';
export const SESSION_HOURS = 8;

export interface Session {
  uid: number;
  username: string;
  level: number;
  name: string;
}

function secret(): Uint8Array {
  const s = process.env.SESSION_SECRET;
  if (!s || s.length < 32) {
    throw new Error('SESSION_SECRET must be set to at least 32 characters.');
  }
  return new TextEncoder().encode(s);
}

export async function signToken(session: Session): Promise<string> {
  return new SignJWT({ ...session })
    .setProtectedHeader({ alg: 'HS256' })
    .setIssuedAt()
    .setExpirationTime(`${SESSION_HOURS}h`)
    .sign(secret());
}

export async function verifyToken(token: string): Promise<Session | null> {
  try {
    const { payload } = await jwtVerify(token, secret(), { algorithms: ['HS256'] });
    if (typeof payload.uid !== 'number') return null;
    return {
      uid: payload.uid,
      username: String(payload.username ?? ''),
      level: Number(payload.level ?? 0),
      name: String(payload.name ?? ''),
    };
  } catch {
    return null;
  }
}
