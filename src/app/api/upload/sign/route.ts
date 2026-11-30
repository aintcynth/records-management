import { NextResponse } from 'next/server';
import { getSession } from '@/lib/auth';
import { ALLOWED_UPLOAD_TYPES, BUCKET } from '@/lib/constants';
import { db } from '@/lib/supabase';

/** Step 1 of an upload: validate, then hand the browser a one-time signed upload token. */
export async function POST(req: Request) {
  if (!(await getSession())) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const body = await req.json().catch(() => null);
  const kind = body?.kind as string;
  const id = Number(body?.id);
  const filename = String(body?.filename ?? '');
  const contentType = String(body?.contentType ?? '');

  const table = kind === 'incoming' ? 'incoming_documents' : kind === 'outgoing' ? 'outgoing_documents' : null;
  if (!table || !Number.isInteger(id) || id <= 0) {
    return NextResponse.json({ error: 'Bad request' }, { status: 400 });
  }

  const ext = filename.split('.').pop()?.toLowerCase() ?? '';
  if (!ALLOWED_UPLOAD_TYPES[contentType]?.includes(ext)) {
    return NextResponse.json({ error: 'Only PDF, PNG, JPG or WEBP files are allowed.' }, { status: 400 });
  }

  const { data: row } = await db().from(table).select('id, file_path').eq('id', id).maybeSingle();
  if (!row) return NextResponse.json({ error: 'Record not found' }, { status: 404 });
  if (row.file_path) {
    return NextResponse.json({ error: 'This record already has an uploaded file.' }, { status: 409 });
  }

  const safe = filename.replace(/[^a-zA-Z0-9._-]/g, '_').slice(-80);
  const path = `${kind}/${id}/${Date.now()}-${safe}`;
  const { data, error } = await db().storage.from(BUCKET).createSignedUploadUrl(path);
  if (error || !data) {
    console.error('createSignedUploadUrl failed', error?.message);
    return NextResponse.json({ error: 'Could not start upload.' }, { status: 500 });
  }
  return NextResponse.json({ path: data.path, token: data.token });
}
