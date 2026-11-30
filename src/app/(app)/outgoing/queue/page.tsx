import Link from 'next/link';
import Flash from '@/components/Flash';
import { fmtDate } from '@/lib/format';
import { db } from '@/lib/supabase';
import type { OutgoingDoc } from '@/lib/types';

export default async function OutgoingQueuePage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string; msg?: string }>;
}) {
  const sp = await searchParams;
  const { data, error } = await db()
    .from('outgoing_documents')
    .select('*')
    .is('date_sent', null)
    .order('ctrl_year', { ascending: false })
    .order('ctrl_series', { ascending: false })
    .order('ctrl_alpha', { ascending: false, nullsFirst: false });
  if (error) throw error;
  const rows = (data ?? []) as OutgoingDoc[];

  return (
    <>
      <Flash error={sp.error} msg={sp.msg} />
      <section className="card">
        <div className="card-head">
          <div>
            <h3 className="card-title">Outgoing Pending Updates</h3>
            <p className="card-sub">Registered documents that have not been marked as sent yet.</p>
          </div>
          <span className="badge badge-pending">{rows.length} Pending Updates</span>
        </div>
        <div className="table-wrap">
          <table className="tbl">
            <thead>
              <tr>
                <th>#</th><th>Control Number</th><th>Type of Document</th><th>Document Number</th>
                <th>Subject</th><th>Date of Document</th><th>Recipient</th><th className="center">Update</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 && (
                <tr><td colSpan={8} className="empty">All outgoing documents are settled. No updates pending.</td></tr>
              )}
              {rows.map((r, i) => (
                <tr key={r.id}>
                  <td className="num">{i + 1}</td>
                  <td className="ctrl">{r.ctrl_num}</td>
                  <td>{r.doc_type}</td>
                  <td>{r.doc_number}</td>
                  <td><div className="clip" style={{ maxWidth: 320 }} title={r.subject}>{r.subject}</div></td>
                  <td>{fmtDate(r.date_document)}</td>
                  <td>{r.recipient}</td>
                  <td className="center"><Link href={`/outgoing/${r.id}/update`} className="btn btn-primary btn-sm">Update</Link></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </>
  );
}
