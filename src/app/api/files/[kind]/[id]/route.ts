import { NextResponse } from 'next/server';
import { getSession } from '@/lib/auth';
import { BUCKET } from '@/lib/constants';
import { db } from '@/lib/supabase';

/** Authenticated gateway: look up the stored path, then redirect to a 2-minute signed URL. */
export async function GET(_req: Request, ctx: { params: Promise<{ kind: string; id: string }> }) {
  if (!(await getSession())) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { kind, id } = await ctx.params;
  const table = kind === 'incoming' ? 'incoming_documents' : kind === 'outgoing' ? 'outgoing_documents' : null;
  const docId = Number.parseInt(id, 10);
  if (!table || !Number.isFinite(docId)) return NextResponse.json({ error: 'Bad request' }, { status: 400 });

  const { data } = await db().from(table).select('file_path').eq('id', docId).maybeSingle();
  if (!data?.file_path) return NextResponse.json({ error: 'No file stored for this record' }, { status: 404 });

  const { data: signed, error } = await db().storage.from(BUCKET).createSignedUrl(data.file_path, 120);
  if (error || !signed) return NextResponse.json({ error: 'File unavailable' }, { status: 404 });

  return NextResponse.redirect(signed.signedUrl, 302);
}
