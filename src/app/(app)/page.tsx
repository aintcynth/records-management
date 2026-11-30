import Link from 'next/link';
import Flash from '@/components/Flash';
import { fmtDate } from '@/lib/format';
import { countPendingIncoming } from '@/lib/incoming';
import { countPendingOutgoing } from '@/lib/outgoing';
import { db } from '@/lib/supabase';
import type { IncomingDoc, OutgoingDoc } from '@/lib/types';

export default async function HomePage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string; msg?: string }>;
}) {
  const sp = await searchParams;
  const sb = db();
  const [pIn, pOut, inc, out] = await Promise.all([
    countPendingIncoming(),
    countPendingOutgoing(),
    sb
      .from('incoming_documents')
      .select('*')
      .order('ctrl_year', { ascending: false })
      .order('ctrl_series', { ascending: false })
      .order('ctrl_alpha', { ascending: false, nullsFirst: false })
      .limit(10),
    sb
      .from('outgoing_documents')
      .select('*')
      .order('ctrl_year', { ascending: false })
      .order('ctrl_series', { ascending: false })
      .order('ctrl_alpha', { ascending: false, nullsFirst: false })
      .limit(10),
  ]);
  const incoming = (inc.data ?? []) as IncomingDoc[];
  const outgoing = (out.data ?? []) as OutgoingDoc[];

  return (
    <>
      <div className="mb">
        <h2 style={{ fontSize: 26 }}>Document Management Overview</h2>
        <p className="muted" style={{ margin: '4px 0 0' }}>
          Track administrative flow, manage communication queues, and view active files.
        </p>
      </div>
      <Flash error={sp.error} msg={sp.msg} />

      <div className="stats mb">
        <Link href="/incoming/queue" className="stat">
          <div className="stat-icon" style={{ background: '#2f5ae9' }}>↙</div>
          <div>
            <div className="stat-num">{pIn}</div>
            <div className="stat-label">Incoming Pending Actions</div>
          </div>
        </Link>
        <Link href="/outgoing/queue" className="stat">
          <div className="stat-icon" style={{ background: '#f8704d' }}>↗</div>
          <div>
            <div className="stat-num">{pOut}</div>
            <div className="stat-label">Outgoing Pending Actions</div>
          </div>
        </Link>
      </div>

      <section className="card">
        <div className="card-head"><h3 className="card-title">Recently Recorded Incoming Documents</h3></div>
        <div className="table-wrap">
          <table className="tbl">
            <thead>
              <tr>
                <th className="center">#</th><th>Control Number</th><th>Type of Document</th>
                <th>Subject</th><th>Recipient/Addressee</th><th>Date Routed</th>
              </tr>
            </thead>
            <tbody>
              {incoming.length === 0 && (
                <tr><td colSpan={6} className="empty">No incoming documents recorded yet.</td></tr>
              )}
              {incoming.map((r, i) => (
                <tr key={r.id}>
                  <td className="center num">{i + 1}</td>
                  <td className="ctrl">{r.ctrl_num}</td>
                  <td><strong>{r.doc_type}</strong></td>
                  <td><div className="clip" style={{ maxWidth: 420 }} title={r.subject}>{r.subject}</div></td>
                  <td><span className="badge badge-gray">{r.addressee}</span></td>
                  <td>{fmtDate(r.date_routed)}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>

      <section className="card">
        <div className="card-head"><h3 className="card-title">Recently Recorded Outgoing Documents</h3></div>
        <div className="table-wrap">
          <table className="tbl">
            <thead>
              <tr>
                <th className="center">#</th><th>Control Number</th><th>Type of Document</th>
                <th>Document Number</th><th>Subject</th><th>Date of Document</th><th>Recipient</th>
              </tr>
            </thead>
            <tbody>
              {outgoing.length === 0 && (
                <tr><td colSpan={7} className="empty">No outgoing documents recorded yet.</td></tr>
              )}
              {outgoing.map((r, i) => (
                <tr key={r.id}>
                  <td className="center num">{i + 1}</td>
                  <td className="ctrl">{r.ctrl_num}</td>
                  <td><strong>{r.doc_type}</strong></td>
                  <td>{r.doc_number}</td>
                  <td><div className="clip" style={{ maxWidth: 380 }} title={r.subject}>{r.subject}</div></td>
                  <td>{fmtDate(r.date_document)}</td>
                  <td><span className="badge badge-gray">{r.recipient}</span></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </>
  );
}
