import Link from 'next/link';
import Flash from '@/components/Flash';
import Pagination from '@/components/Pagination';
import { INCOMING_LOCATIONS, INCOMING_TYPES, PAGE_SIZE } from '@/lib/constants';
import { fmtDate, intParam, likeEscape, strParam } from '@/lib/format';
import { buildQuery } from '@/lib/query';
import { db } from '@/lib/supabase';
import type { IncomingDoc } from '@/lib/types';
import { userNames } from '@/lib/users';

type SP = Record<string, string | string[] | undefined>;

export default async function IncomingPage({ searchParams }: { searchParams: Promise<SP> }) {
  const sp = await searchParams;
  const page = intParam(sp.p);
  const f = {
    q: strParam(sp.q),
    ctrl: strParam(sp.ctrl),
    type: strParam(sp.type),
    from: strParam(sp.from),
    loc: strParam(sp.loc),
    to: strParam(sp.to),
    df: strParam(sp.df),
    dt: strParam(sp.dt),
  };
  const advanced = !!(f.ctrl || f.type || f.from || f.loc || f.to || f.df || f.dt);

  let query = db().from('incoming_documents').select('*', { count: 'exact' });
  if (f.q) query = query.ilike('subject', `%${likeEscape(f.q)}%`);
  if (f.ctrl) query = query.ilike('ctrl_num', `%${likeEscape(f.ctrl)}%`);
  if (f.type) query = query.eq('doc_type', f.type);
  if (f.from) query = query.ilike('origin', `%${likeEscape(f.from)}%`);
  if (f.loc) query = query.eq('location', f.loc);
  if (f.to) query = query.ilike('addressee', `%${likeEscape(f.to)}%`);
  if (/^\d{4}-\d{2}-\d{2}$/.test(f.df)) query = query.gte('date_received', f.df);
  if (/^\d{4}-\d{2}-\d{2}$/.test(f.dt)) query = query.lte('date_received', f.dt);

  const from = (page - 1) * PAGE_SIZE;
  const { data, count, error } = await query
    .order('ctrl_year', { ascending: false })
    .order('ctrl_series', { ascending: false })
    .order('ctrl_alpha', { ascending: false, nullsFirst: false })
    .range(from, from + PAGE_SIZE - 1);
  if (error) throw error;

  const rows = (data ?? []) as IncomingDoc[];
  const totalPages = Math.max(1, Math.ceil((count ?? 0) / PAGE_SIZE));
  const names = await userNames();
  const qs = buildQuery(f);

  return (
    <>
      <Flash error={sp.error as string | undefined} msg={sp.msg as string | undefined} />
      <section className="card">
        <div className="card-head">
          <div>
            <h3 className="card-title">Incoming Master Storage Index</h3>
            <p className="card-sub">Filter, extract, and monitor routing histories. {count ?? 0} record(s).</p>
          </div>
          <div className="actions">
            <Link href="/incoming/new" className="btn btn-primary">+ Register Incoming Document</Link>
            <a href="/api/export/incoming" className="btn btn-green">Export Excel</a>
          </div>
        </div>

        <div className="card-body">
          <form action="/incoming" method="get">
            <div className="search-row">
              <input type="search" name="q" defaultValue={f.q} placeholder="Search by subject keyword…" />
              <button type="submit" className="btn btn-primary">Search</button>
              <Link href="/incoming" className="btn btn-light">Reset</Link>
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
                    {INCOMING_TYPES.map((t) => <option key={t}>{t}</option>)}
                  </select>
                </div>
                <div className="field">
                  <label>Origin (From)</label>
                  <input type="text" name="from" defaultValue={f.from} />
                </div>
                <div className="field">
                  <label>Document Location</label>
                  <select name="loc" defaultValue={f.loc}>
                    <option value="">All locations</option>
                    {INCOMING_LOCATIONS.map((t) => <option key={t}>{t}</option>)}
                  </select>
                </div>
                <div className="field">
                  <label>Target Recipient</label>
                  <select name="to" defaultValue={f.to}>
                    <option value="">All recipients</option>
                    {names.map((n) => <option key={n}>{n}</option>)}
                  </select>
                </div>
                <div className="field">
                  <label>Date Received From</label>
                  <input type="date" name="df" defaultValue={f.df} />
                </div>
                <div className="field">
                  <label>Date Received To</label>
                  <input type="date" name="dt" defaultValue={f.dt} />
                </div>
                <div className="field" style={{ alignSelf: 'end' }}>
                  <button type="submit" className="btn btn-green">Apply filters</button>
                </div>
              </div>
            </details>
          </form>

          <div className="table-wrap">
            <table className="tbl" style={{ minWidth: 1400 }}>
              <thead>
                <tr>
                  <th className="center">#</th><th>Control No.</th><th>Type</th><th>Subject</th>
                  <th>Origin</th><th>Source</th><th>Receiver</th><th>Date Rec.</th>
                  <th>Target Recipient</th><th>Date Routed</th><th>Directives</th>
                  <th>Action Taken</th><th className="center">Manage</th>
                  <th className="center">File</th><th className="center">Trail Sheet</th>
                </tr>
              </thead>
              <tbody>
                {rows.length === 0 && (
                  <tr><td colSpan={15} className="empty">No matching incoming records found.</td></tr>
                )}
                {rows.map((r, i) => (
                  <tr key={r.id}>
                    <td className="center num">{from + i + 1}</td>
                    <td className="ctrl">{r.ctrl_num}</td>
                    <td><strong>{r.doc_type}</strong></td>
                    <td className="wrap">{r.subject}</td>
                    <td>{r.origin}</td>
                    <td><span className="badge badge-gray">{r.source}</span></td>
                    <td className="num">{r.received_by}</td>
                    <td>{fmtDate(r.date_received)}</td>
                    <td><span className="badge">{r.addressee}</span></td>
                    <td>{fmtDate(r.date_routed)}</td>
                    <td><div className="clip" title={r.remarks ?? ''}>{r.remarks}</div></td>
                    <td>
                      {r.action_taken ? (
                        <span className="ok" title={r.action_taken}>✔ {r.action_taken.slice(0, 40)}</span>
                      ) : (
                        <Link href={`/incoming/${r.id}/action`} className="btn btn-outline btn-sm">Add Action</Link>
                      )}
                    </td>
                    <td className="center">
                      <div className="actions" style={{ justifyContent: 'center' }}>
                        <Link href={`/incoming/${r.id}/edit`} className="btn btn-warn btn-sm">Edit</Link>
                        <Link href={`/incoming/${r.id}/insert`} className="btn btn-light btn-sm">Insert</Link>
                      </div>
                    </td>
                    <td className="center">
                      {r.file_path ? (
                        <Link href={`/incoming/${r.id}/view`} className="btn btn-primary btn-sm">View</Link>
                      ) : (
                        <Link href={`/incoming/${r.id}/upload`} className="btn btn-outline btn-sm">Upload</Link>
                      )}
                    </td>
                    <td className="center">
                      <Link href={`/trailsheet/incoming/${r.id}`} target="_blank" className="btn btn-green btn-sm">Trail Sheet</Link>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          <Pagination base="/incoming" page={page} totalPages={totalPages} qs={qs} />
        </div>
      </section>
    </>
  );
}
