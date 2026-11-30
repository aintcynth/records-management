import Link from 'next/link';
import { notFound } from 'next/navigation';
import { updateOutgoingAction } from '@/app/actions/outgoing';
import Flash from '@/components/Flash';
import SubmitButton from '@/components/SubmitButton';
import { OUTGOING_LOCATIONS } from '@/lib/constants';
import { fmtDate, todayManila } from '@/lib/format';
import { getOutgoing } from '@/lib/outgoing';

export default async function UpdateOutgoingPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  const id = Number.parseInt((await params).id, 10);
  const { error } = await searchParams;
  const doc = Number.isFinite(id) ? await getOutgoing(id) : null;
  if (!doc) notFound();

  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head"><h3 className="card-title">Update Outgoing Document</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <div className="grid grid-2 mb">
          <div className="field"><label>Control Number</label><input type="text" value={doc.ctrl_num} readOnly /></div>
          <div className="field"><label>Document Type</label><input type="text" value={doc.doc_type} readOnly /></div>
          <div className="field"><label>Document Number</label><input type="text" value={doc.doc_number} readOnly /></div>
          <div className="field"><label>Date of Document</label><input type="text" value={fmtDate(doc.date_document)} readOnly /></div>
          <div className="field"><label>Recipient</label><input type="text" value={doc.recipient} readOnly /></div>
        </div>
        <div className="field mb">
          <label>Subject</label>
          <textarea rows={3} value={doc.subject} readOnly />
        </div>

        <form action={updateOutgoingAction}>
          <input type="hidden" name="id" value={doc.id} />
          <div className="form-section">Dispatch</div>
          <div className="grid grid-2">
            <div className="field">
              <label>Action Taken</label>
              <input type="text" name="action_taken" required />
            </div>
            <div className="field">
              <label>Date Sent</label>
              <input type="date" name="date_sent" defaultValue={todayManila()} required />
            </div>
            <div className="field">
              <label>Document Filed</label>
              <select name="filed_location" required defaultValue="">
                <option value="" disabled>Location…</option>
                {OUTGOING_LOCATIONS.map((t) => <option key={t}>{t}</option>)}
              </select>
            </div>
          </div>
          <div className="form-actions">
            <Link href="/outgoing/queue" className="btn btn-light">Cancel</Link>
            <SubmitButton>Submit</SubmitButton>
          </div>
        </form>
      </div>
    </section>
  );
}
