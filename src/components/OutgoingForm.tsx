import Link from 'next/link';
import { createOutgoingAction } from '@/app/actions/outgoing';
import SubmitButton from '@/components/SubmitButton';
import { OUTGOING_TYPES } from '@/lib/constants';

export default function OutgoingForm({
  insertOf,
  defaultType,
  today,
}: {
  insertOf?: number;
  defaultType?: string;
  today: string;
}) {
  return (
    <form action={createOutgoingAction}>
      {insertOf ? <input type="hidden" name="insert_of" value={insertOf} /> : null}

      <div className="form-section">Identity</div>
      <div className="grid grid-2">
        <div className="field">
          <label>Document Type</label>
          <select name="doc_type" required defaultValue={defaultType ?? ''}>
            <option value="" disabled>Choose type…</option>
            {OUTGOING_TYPES.map((t) => <option key={t}>{t}</option>)}
          </select>
        </div>
        <div className="field">
          <label>Control &amp; Document Number</label>
          <input type="text" value="Assigned automatically when saved" readOnly />
        </div>
      </div>

      <div className="form-section">Subject</div>
      <div className="field">
        <label>Document Subject / Description</label>
        <textarea name="subject" rows={3} placeholder="Provide detailed subject overview…" required />
      </div>

      <div className="form-section">Timeline &amp; Dispatch</div>
      <div className="grid grid-2">
        <div className="field">
          <label>Date of Document</label>
          <input type="date" name="date_document" defaultValue={today} required />
        </div>
        <div className="field">
          <label>Recipient / Delivery Location</label>
          <input type="text" name="recipient" placeholder="Enter full recipient entity…" required />
        </div>
      </div>

      <label className="check">
        <input type="checkbox" required />
        <span>Please check all inputs before you submit.</span>
      </label>

      <div className="form-actions">
        <Link href="/outgoing" className="btn btn-light">Cancel</Link>
        <SubmitButton>{insertOf ? 'Insert Document' : 'Submit Outgoing Record'}</SubmitButton>
      </div>
    </form>
  );
}
