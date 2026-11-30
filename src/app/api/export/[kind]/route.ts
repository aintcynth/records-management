import * as XLSX from 'xlsx';
import { NextResponse } from 'next/server';
import { getSession } from '@/lib/auth';
import { fmtDate } from '@/lib/format';
import { fetchAll } from '@/lib/query';
import { db } from '@/lib/supabase';
import type { IncomingDoc, OutgoingDoc } from '@/lib/types';

export const dynamic = 'force-dynamic';

const ORDER = [
  { column: 'ctrl_year', ascending: true },
  { column: 'ctrl_series', ascending: true },
  { column: 'ctrl_alpha', ascending: true },
];

export async function GET(_req: Request, ctx: { params: Promise<{ kind: string }> }) {
  if (!(await getSession())) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
  const { kind } = await ctx.params;

  let rows: Record<string, unknown>[];
  if (kind === 'incoming') {
    const all = await fetchAll<IncomingDoc>(db(), 'incoming_documents', ORDER);
    rows = all.map((r) => ({
      'Control Number': r.ctrl_num,
      'Type of Document': r.doc_type,
      Subject: r.subject,
      From: r.origin,
      Source: r.source,
      'Received By': r.received_by,
      'Date Received': fmtDate(r.date_received),
      'Recipient/Addressee': r.addressee,
      'Date Routed': fmtDate(r.date_routed),
      Remarks: r.remarks ?? '',
      'Action Classification': r.action_class ?? '',
      Filed: r.filed ? 'Yes' : 'No',
      Location: r.location ?? '',
      'Has Deadline': r.has_deadline ? 'Yes' : 'No',
      Deadline: fmtDate(r.deadline),
      'Action Taken': r.action_taken ?? '',
    }));
  } else if (kind === 'outgoing') {
    const all = await fetchAll<OutgoingDoc>(db(), 'outgoing_documents', ORDER);
    rows = all.map((r) => ({
      'Control Number': r.ctrl_num,
      'Type of Document': r.doc_type,
      'Document Number': r.doc_number,
      Subject: r.subject,
      'Date of Document': fmtDate(r.date_document),
      Recipient: r.recipient,
      'Date Sent': fmtDate(r.date_sent),
      'Action Taken': r.action_taken ?? '',
      'Filed Location': r.filed_location ?? '',
    }));
  } else {
    return NextResponse.json({ error: 'Unknown export' }, { status: 404 });
  }

  const ws = XLSX.utils.json_to_sheet(rows);
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, kind === 'incoming' ? 'Incoming' : 'Outgoing');
  const buf = XLSX.write(wb, { type: 'buffer', bookType: 'xlsx' }) as Buffer;
  const stamp = new Date().toISOString().slice(0, 10);

  return new NextResponse(new Uint8Array(buf), {
    headers: {
      'Content-Type': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      'Content-Disposition': `attachment; filename="${kind}-documents-${stamp}.xlsx"`,
      'Cache-Control': 'no-store',
    },
  });
}
