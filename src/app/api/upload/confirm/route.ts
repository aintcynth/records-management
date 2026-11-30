import { NextResponse } from 'next/server';
import { getSession } from '@/lib/auth';
import { BUCKET } from '@/lib/constants';
import { db } from '@/lib/supabase';

/** Step 2: after the browser finished uploading, attach the stored object to the record. */
export async function POST(req: Request) {
  if (!(await getSession())) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const body = await req.json().catch(() => null);
  const kind = body?.kind as string;
  const id = Number(body?.id);
  const path = String(body?.path ?? '');

  const table = kind === 'incoming' ? 'incoming_documents' : kind === 'outgoing' ? 'outgoing_documents' : null;
  // The path must belong to this exact record - stops attaching someone else's file.
  if (!table || !Number.isInteger(id) || id <= 0 || !path.startsWith(`${kind}/${id}/`) || path.includes('..')) {
    return NextResponse.json({ error: 'Bad request' }, { status: 400 });
  }

  const { error: existsErr } = await db().storage.from(BUCKET).createSignedUrl(path, 10);
  if (existsErr) return NextResponse.json({ error: 'Uploaded file was not found.' }, { status: 400 });

  const { data, error } = await db()
    .from(table)
    .update({ file_path: path })
    .eq('id', id)
    .is('file_path', null)
    .select('id');
  if (error) return NextResponse.json({ error: 'Could not save the upload.' }, { status: 500 });
  if (!data?.length) return NextResponse.json({ error: 'This record already has an uploaded file.' }, { status: 409 });

  return NextResponse.json({ ok: true });
}
