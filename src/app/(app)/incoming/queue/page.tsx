import Link from 'next/link';
import Flash from '@/components/Flash';
import { fmtDate } from '@/lib/format';
import { PENDING_INCOMING_FILTER } from '@/lib/incoming';
import { db } from '@/lib/supabase';
import type { IncomingDoc } from '@/lib/types';

export default async function IncomingQueuePage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string; msg?: string }>;
}) {
  const sp = await searchParams;
  const { data, error } = await db()
    .from('incoming_documents')
    .select('*')
    .or(PENDING_INCOMING_FILTER)
    .order('ctrl_year', { ascending: false })
    .order('ctrl_series', { ascending: false })
    .order('ctrl_alpha', { ascending: false, nullsFirst: false });
  if (error) throw error;
  const rows = (data ?? []) as IncomingDoc[];

  return (
    <>
      <Flash error={sp.error} msg={sp.msg} />
      <section className="card">
        <div className="card-head">
          <div>
            <h3 className="card-title">Incoming Queue Router</h3>
            <p className="card-sub">Documents that still need directives or routing.</p>
          </div>
          <span className="badge badge-pending">{rows.length} Pending Actions</span>
        </div>
        <div className="table-wrap">
          <table className="tbl">
            <thead>
              <tr>
                <th>#</th><th>Control Number</th><th>Type of Document</th><th>Subject / Title</th>
                <th>Recipient/Addressee</th><th>Date Received</th><th className="center">Action</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 && (
                <tr><td colSpan={7} className="empty">All incoming documents are settled. No actions pending.</td></tr>
              )}
              {rows.map((r, i) => (
                <tr key={r.id}>
                  <td className="num">{i + 1}</td>
                  <td className="ctrl">{r.ctrl_num}</td>
                  <td>{r.doc_type}</td>
                  <td><div className="clip" style={{ maxWidth: 340 }} title={r.subject}>{r.subject}</div></td>
                  <td>{r.addressee}</td>
                  <td>{fmtDate(r.date_received)}</td>
                  <td className="center"><Link href={`/incoming/${r.id}/routing`} className="btn btn-primary btn-sm">Route Item</Link></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </>
  );
}
