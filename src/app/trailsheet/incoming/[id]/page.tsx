import { notFound } from 'next/navigation';
import PrintButton from '@/components/PrintButton';
import { requireUser } from '@/lib/auth';
import { getIncoming } from '@/lib/incoming';
import { TRAIL_COLUMNS, type TrailPerson } from '@/lib/trail';
import { fmtDate } from '@/lib/format';

export const dynamic = 'force-dynamic';

const CSS = `
@page { size: A4 portrait; margin: 0; }
.ts-page { background:#e5e7eb; min-height:100vh; padding:16px 0; font-family:'Times New Roman',Arial,serif; }
.ts-bar { width:210mm; margin:0 auto 12px; display:flex; gap:8px; }
.ts-sheet { width:210mm; height:290mm; padding:18mm; background:#fff; margin:0 auto; color:#000; }
.ts-sheet * { box-sizing:border-box; }
.ts-form { width:100%; height:100%; border:1.5px solid #000; position:relative; }
.ts-header { height:95px; border-bottom:2px solid #000; position:relative; }
.ts-tl { position:absolute; left:8px; top:5px; font-size:10px; line-height:15px; }
.ts-tr { position:absolute; right:10px; top:5px; text-align:right; font-size:10px; }
.ts-office { position:absolute; left:8px; top:48px; font-size:10px; max-width:55%; }
.ts-office strong, .ts-control strong { font-size:14px; }
.ts-control { position:absolute; right:6px; top:50px; font-size:10px; text-align:right; }
.ts-to { height:310px; border-bottom:1px solid #000; position:relative; }
.ts-tolabel { position:absolute; left:64px; top:3px; font-size:12px; font-weight:bold; }
.ts-vert { position:absolute; left:0; top:0; width:58px; height:100%; border-right:1px solid #000; font-family:Arial,sans-serif; }
.ts-vt { writing-mode:vertical-rl; transform:rotate(180deg); position:absolute; left:12px; top:30px; font-size:22px; font-weight:bold; letter-spacing:8px; }
.ts-vs { writing-mode:vertical-rl; transform:rotate(180deg); position:absolute; right:4px; top:45px; font-size:10px; }
.ts-recip { margin-left:60px; padding:35px 15px 0; display:flex; justify-content:space-between; }
.ts-col { width:31%; }
.ts-coltitle { font-size:12px; display:flex; align-items:center; font-weight:bold; margin-bottom:18px; min-height:35px; }
.ts-person { display:flex; align-items:flex-start; margin-bottom:14px; }
.ts-box { width:25px; height:25px; border:1px solid #000; margin-right:8px; margin-top:2px; flex-shrink:0; }
.ts-boxbig { width:35px; height:35px; border:1px solid #000; margin-right:8px; flex-shrink:0; }
.ts-name { font-size:12px; font-weight:bold; line-height:1.2; }
.ts-pos { font-size:10px; font-style:italic; color:#444; margin-top:2px; line-height:1.1; }
.ts-subject { height:220px; border-bottom:1px solid #000; position:relative; font-family:Arial,sans-serif; }
.ts-sublabel { position:absolute; left:3px; top:2px; font-size:12px; font-weight:bold; }
.ts-subcontent { height:100%; display:flex; flex-direction:column; justify-content:space-between; align-items:center; padding:60px 15px 20px; }
.ts-subcontent h3 { font-size:14px; margin:0; width:95%; text-align:center; line-height:1.3; overflow-wrap:break-word; }
.ts-subline { width:75%; border-bottom:2px solid #000; margin:8px auto; }
.ts-actions { display:flex; justify-content:center; gap:80px; margin-top:auto; font-size:12px; }
.ts-action { display:flex; align-items:center; gap:10px; }
.ts-remarks { height:130px; border-bottom:1px solid #000; position:relative; font-family:Arial,sans-serif; }
.ts-rtitle { position:relative; left:5px; font-weight:bold; font-size:12px; }
.ts-rline { width:70%; border-bottom:1px solid #999; margin:16px auto 0; }
.ts-signatory { text-align:center; margin-top:30px; font-size:16px; font-weight:bold; text-decoration:underline; }
.ts-date { position:absolute; right:10px; bottom:8px; font-size:12px; }
.ts-log table { width:100%; border-collapse:collapse; }
.ts-log td { border:1px solid #000; height:40px; font-size:8px; vertical-align:top; padding:3px; }
.ts-footer { height:160px; position:relative; }
.ts-fline { width:76%; border-bottom:1px solid #999; margin:22px auto; }
.ts-slogan { position:absolute; bottom:50px; width:100%; text-align:center; font-size:28px; font-weight:900; color:#0d24ff; font-family:Arial,sans-serif; }
@media print { .ts-page { background:#fff; padding:0; } .ts-bar { display:none; } .ts-sheet { margin:0; } }
`;

function Column({ title, people }: { title?: React.ReactNode; people: TrailPerson[] }) {
  return (
    <div className="ts-col">
      <div className="ts-coltitle">
        {title ? (
          <>
            <div className="ts-boxbig" />
            <span>{title}</span>
          </>
        ) : null}
      </div>
      {people.map((p, i) => (
        <div className="ts-person" key={`${p.name}-${i}`}>
          <div className="ts-box" />
          <div>
            <div className="ts-name">{p.name}</div>
            {p.position && <div className="ts-pos">{p.position}</div>}
          </div>
        </div>
      ))}
    </div>
  );
}

export default async function IncomingTrailSheet({ params }: { params: Promise<{ id: string }> }) {
  await requireUser();
  const id = Number.parseInt((await params).id, 10);
  const doc = Number.isFinite(id) ? await getIncoming(id) : null;
  if (!doc) notFound();

  const cols = TRAIL_COLUMNS;
  const signatory = process.env.SIGNATORY_NAME ?? 'GENARO RONALD C. IBAY';

  return (
    <div className="ts-page">
      <style>{CSS}</style>
      <div className="ts-bar">
        <PrintButton />
        <a className="btn btn-light" href="/incoming">← Back to Incoming</a>
      </div>

      <div className="ts-sheet">
        <div className="ts-form">
          <div className="ts-header">
            <div className="ts-tl">DO NOT DETACH<br />Always place on top of documents</div>
            <div className="ts-tr">TESDA-QP-02-F02<br />Rev. No. 00 - 01/15/2021</div>
            <div className="ts-office">Originating Office: <strong>{doc.origin}</strong></div>
            <div className="ts-control">
              Control No.: <strong>{doc.ctrl_num}</strong><br />
              Date and Time Received: <strong>{fmtDate(doc.date_received)}</strong>
            </div>
          </div>

          <div className="ts-to">
            <div className="ts-tolabel">TO:</div>
            <div className="ts-vert">
              <div className="ts-vt">TRAIL SHEET</div>
              <div className="ts-vs">Track, Route, Act Immediately and Look-Up</div>
            </div>
            <div className="ts-recip">
              <Column title="Technical Unit" people={cols.technical} />
              <Column title={<>Finance &amp; Admin.<br />Services Unit</>} people={cols.finance} />
              <Column people={cols.management} />
            </div>
          </div>

          <div className="ts-subject">
            <div className="ts-sublabel">SUBJECT:</div>
            <div className="ts-subcontent">
              <h3>{doc.subject}</h3>
              <div className="ts-subline" />
              <div className="ts-actions">
                <div className="ts-action"><div className="ts-boxbig" />For Information / Guidance</div>
                <div className="ts-action"><div className="ts-boxbig" />For Appropriate Action</div>
              </div>
            </div>
          </div>

          <div className="ts-remarks">
            <div className="ts-rtitle">REMARKS:</div>
            <div className="ts-rline" />
            <div className="ts-rline" />
            <div className="ts-signatory">{signatory}</div>
            <div className="ts-date">Date: ___________</div>
          </div>

          <div className="ts-log">
            <table>
              <tbody>
                <tr>
                  <td style={{ width: '6%' }}>Date &amp;<br />Time<br />Received</td>
                  <td style={{ width: '16%' }}>Received By:</td>
                  <td style={{ width: '56%' }}>Action Needed</td>
                  <td style={{ width: '22%' }}>Remarks:</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div className="ts-footer">
            <div className="ts-fline" /><div className="ts-fline" /><div className="ts-fline" /><div className="ts-fline" />
            <div className="ts-slogan">Cagayan, Kaya Natin Yan!</div>
          </div>
        </div>
      </div>
    </div>
  );
}
