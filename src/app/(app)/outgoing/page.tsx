import Link from 'next/link';
import Flash from '@/components/Flash';
import Pagination from '@/components/Pagination';
import { OUTGOING_TYPES, PAGE_SIZE } from '@/lib/constants';
import { fmtDate, intParam, likeEscape, strParam } from '@/lib/format';
import { buildQuery } from '@/lib/query';
import { db } from '@/lib/supabase';
import type { OutgoingDoc } from '@/lib/types';

type SP = Record<string, string | string[] | undefined>;

export default async function OutgoingPage({ searchParams }: { searchParams: Promise<SP> }) {
  const sp = await searchParams;
  const page = intParam(sp.p);
  const f = {
    q: strParam(sp.q),
    ctrl: strParam(sp.ctrl),
    type: strParam(sp.type),
    to: strParam(sp.to),
    df: strParam(sp.df),
    dt: strParam(sp.dt),
  };
  const advanced = !!(f.ctrl || f.type || f.to || f.df || f.dt);

  let query = db().from('outgoing_documents').select('*', { count: 'exact' });
  if (f.q) query = query.ilike('subject', `%${likeEscape(f.q)}%`);
  if (f.ctrl) query = query.ilike('ctrl_num', `%${likeEscape(f.ctrl)}%`);
  if (f.type) query = query.eq('doc_type', f.type);
  if (f.to) query = query.ilike('recipient', `%${likeEscape(f.to)}%`);
  if (/^\d{4}-\d{2}-\d{2}$/.test(f.df)) query = query.gte('date_document', f.df);
  if (/^\d{4}-\d{2}-\d{2}$/.test(f.dt)) query = query.lte('date_document', f.dt);

  const from = (page - 1) * PAGE_SIZE;
  const { data, count, error } = await query
    .order('ctrl_year', { ascending: false })
    .order('ctrl_series', { ascending: false })
    .order('ctrl_alpha', { ascending: false, nullsFirst: false })
    .range(from, from + PAGE_SIZE - 1);
  if (error) throw error;

  const rows = (data ?? []) as OutgoingDoc[];
  const totalPages = Math.max(1, Math.ceil((count ?? 0) / PAGE_SIZE));
  const qs = buildQuery(f);

  return (
    <>
      <Flash error={sp.error as string | undefined} msg={sp.msg as string | undefined} />
      <section className="card">
        <div className="card-head">
          <div>
            <h3 className="card-title">Outgoing Master Ledger Storage Index</h3>
            <p className="card-sub">Filter, examine records, and process outgoing workflows. {count ?? 0} record(s).</p>
          </div>
          <div className="actions">
            <Link href="/outgoing/new" className="btn btn-primary">+ Register Outgoing Document</Link>
            <a href="/api/export/outgoing" className="btn btn-green">Export Excel</a>
          </div>
        </div>

        <div className="card-body">
          <form action="/outgoing" method="get">
            <div className="search-row">
              <input type="search" name="q" defaultValue={f.q} placeholder="Search by subject keyword…" />
              <button type="submit" className="btn btn-primary">Search</button>
              <Link href="/outgoing" className="btn btn-light">Reset</Link>
            </div>
            <details className="filters" open={advanced}>
              <summary>Advanced filters</summary>
              <div className="grid grid-4" style={{ marginTop: 14 }}>
                <div className="field">
                  <label>Control Number</label>
                  <input type="text" name="ctrl" defaultValue={f.ctrl} placeholder="e.g. 26-0001" />
                </div>
                <div className="field">
                  <label>Document Type</label>
                  <select name="type" defaultValue={f.type}>
                    <option value="">All types</option>
                    {OUTGOING_TYPES.map((t) => <option key={t}>{t}</option>)}
                  </select>
                </div>
                <div className="field">
                  <label>Recipient</label>
                  <input type="text" name="to" defaultValue={f.to} />
                </div>
                <div className="field" />
                <div className="field">
                  <label>Document Date From</label>
                  <input type="date" name="df" defaultValue={f.df} />
                </div>
                <div className="field">
                  <label>Document Date To</label>
                  <input type="date" name="dt" defaultValue={f.dt} />
                </div>
                <div className="field" style={{ alignSelf: 'end' }}>
                  <button type="submit" className="btn btn-green">Apply filters</button>
                </div>
              </div>
            </details>
          </form>

          <div className="table-wrap">
            <table className="tbl" style={{ minWidth: 1300 }}>
              <thead>
                <tr>
                  <th className="center">#</th><th>Control No.</th><th>Type</th><th>Doc Number</th>
                  <th>Subject</th><th>Doc Date</th><th>Recipient</th><th>Date Sent</th>
                  <th>Action Taken</th><th>Location</th><th className="center">Manage</th><th className="center">File</th>
                </tr>
              </thead>
              <tbody>
                {rows.length === 0 && (
                  <tr><td colSpan={12} className="empty">No matching outgoing records found.</td></tr>
                )}
                {rows.map((r, i) => (
                  <tr key={r.id}>
                    <td className="center num">{from + i + 1}</td>
                    <td className="ctrl">{r.ctrl_num}</td>
                    <td><strong>{r.doc_type}</strong></td>
                    <td>{r.doc_number}</td>
                    <td className="wrap">{r.subject}</td>
                    <td>{fmtDate(r.date_document)}</td>
                    <td>{r.recipient}</td>
                    <td>{r.date_sent ? fmtDate(r.date_sent) : <span className="badge badge-pending">Pending</span>}</td>
                    <td><div className="clip" title={r.action_taken ?? ''}>{r.action_taken}</div></td>
                    <td>{r.filed_location && <span className="badge badge-gray">{r.filed_location}</span>}</td>
                    <td className="center">
                      <div className="actions" style={{ justifyContent: 'center' }}>
                        {!r.date_sent && <Link href={`/outgoing/${r.id}/update`} className="btn btn-warn btn-sm">Update</Link>}
                        <Link href={`/outgoing/${r.id}/insert`} className="btn btn-light btn-sm">Insert</Link>
                      </div>
                    </td>
                    <td className="center">
                      {r.file_path ? (
                        <Link href={`/outgoing/${r.id}/view`} className="btn btn-primary btn-sm">View</Link>
                      ) : (
                        <Link href={`/outgoing/${r.id}/upload`} className="btn btn-outline btn-sm">Upload</Link>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          <Pagination base="/outgoing" page={page} totalPages={totalPages} qs={qs} />
        </div>
      </section>
    </>
  );
}
