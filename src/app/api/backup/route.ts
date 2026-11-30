import { NextResponse } from 'next/server';
import { getSession } from '@/lib/auth';
import { fetchAll } from '@/lib/query';
import { db } from '@/lib/supabase';

export const dynamic = 'force-dynamic';

/**
 * Secure replacement for the old backup-db.php (which used a token in the URL and
 * hard-coded database credentials). Only a signed-in Super Administrator can download it.
 * The file contains password hashes - store it somewhere private.
 * Restore with: npm run restore-backup -- path/to/backup.json
 */
export async function GET() {
  const session = await getSession();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
  if (session.level !== 1) return NextResponse.json({ error: 'Forbidden' }, { status: 403 });

  const idOrder = [{ column: 'id', ascending: true }];
  const [users, incoming, outgoing] = await Promise.all([
    fetchAll(db(), 'users', idOrder),
    fetchAll(db(), 'incoming_documents', idOrder),
    fetchAll(db(), 'outgoing_documents', idOrder),
  ]);

  const payload = {
    format: 'records-management-backup@1',
    created_at: new Date().toISOString(),
    created_by: session.username,
    tables: { users, incoming_documents: incoming, outgoing_documents: outgoing },
  };
  const stamp = new Date().toISOString().replace(/[:.]/g, '-');
  return new NextResponse(JSON.stringify(payload, null, 2), {
    headers: {
      'Content-Type': 'application/json',
      'Content-Disposition': `attachment; filename="records-backup-${stamp}.json"`,
      'Cache-Control': 'no-store',
    },
  });
}
