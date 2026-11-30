'use client';

import { useRef, useState } from 'react';
import { useRouter } from 'next/navigation';
import { createClient } from '@supabase/supabase-js';

const MAX = 10 * 1024 * 1024;
const TYPES = ['application/pdf', 'image/png', 'image/jpeg', 'image/webp'];

/**
 * Uploads straight from the browser to Supabase Storage using a one-time signed token
 * (so large scans never pass through a Vercel function and its 4.5 MB body limit).
 */
export default function UploadForm({
  kind,
  id,
  backHref,
}: {
  kind: 'incoming' | 'outgoing';
  id: number;
  backHref: string;
}) {
  const router = useRouter();
  const input = useRef<HTMLInputElement>(null);
  const [label, setLabel] = useState('Click or drag a PDF / image here');
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setError('');
    const file = input.current?.files?.[0];
    if (!file) return setError('Please choose a file.');
    if (!TYPES.includes(file.type)) return setError('Only PDF, PNG, JPG or WEBP files are allowed.');
    if (file.size > MAX) return setError('File is larger than 10 MB.');

    setBusy(true);
    try {
      const signRes = await fetch('/api/upload/sign', {
        method: 'POST',
        headers: { 'content-type': 'application/json' },
        body: JSON.stringify({ kind, id, filename: file.name, contentType: file.type }),
      });
      const sign = await signRes.json();
      if (!signRes.ok) throw new Error(sign.error ?? 'Could not start upload.');

      const sb = createClient(
        process.env.NEXT_PUBLIC_SUPABASE_URL!,
        process.env.NEXT_PUBLIC_SUPABASE_ANON_KEY!,
        { auth: { persistSession: false } },
      );
      const { error: upErr } = await sb.storage
        .from('documents')
        .uploadToSignedUrl(sign.path, sign.token, file, { contentType: file.type });
      if (upErr) throw new Error(upErr.message);

      const doneRes = await fetch('/api/upload/confirm', {
        method: 'POST',
        headers: { 'content-type': 'application/json' },
        body: JSON.stringify({ kind, id, path: sign.path }),
      });
      const done = await doneRes.json();
      if (!doneRes.ok) throw new Error(done.error ?? 'Could not save the upload.');

      router.push(`${backHref}?msg=uploaded`);
      router.refresh();
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Upload failed.');
      setBusy(false);
    }
  }

  return (
    <form onSubmit={onSubmit}>
      {error && <div className="alert alert-err">⚠ {error}</div>}
      <label
        style={{
          display: 'block',
          border: '2px dashed #cbd5e1',
          borderRadius: 10,
          padding: '34px 16px',
          textAlign: 'center',
          cursor: 'pointer',
          background: '#fdfdfd',
        }}
      >
        <div style={{ fontSize: 34 }}>☁</div>
        <strong style={{ color: label.startsWith('Click') ? '#0f172a' : '#16a34a' }}>{label}</strong>
        <div className="muted" style={{ fontSize: 12, marginTop: 4 }}>PDF, PNG, JPG or WEBP · max 10 MB</div>
        <input
          ref={input}
          type="file"
          accept="application/pdf,image/png,image/jpeg,image/webp"
          required
          style={{ display: 'none' }}
          onChange={(e) => setLabel(e.target.files?.[0]?.name ?? 'Click or drag a PDF / image here')}
        />
      </label>
      <div className="form-actions">
        <button type="button" className="btn btn-light" onClick={() => router.push(backHref)}>Cancel</button>
        <button type="submit" className="btn btn-primary" disabled={busy}>
          {busy ? 'Uploading…' : 'Upload'}
        </button>
      </div>
    </form>
  );
}
