import Link from 'next/link';
import { createIncomingAction } from '@/app/actions/incoming';
import SubmitButton from '@/components/SubmitButton';
import { ACTION_CLASSES, INCOMING_LOCATIONS, INCOMING_TYPES } from '@/lib/constants';

export default function IncomingForm({
  ctrlNum,
  insertOf,
  users,
  today,
}: {
  ctrlNum: string;
  insertOf?: number;
  users: string[];
  today: string;
}) {
  return (
    <form action={createIncomingAction}>
      {insertOf ? <input type="hidden" name="insert_of" value={insertOf} /> : null}

      <div className="form-section">Identity</div>
      <div className="grid grid-2">
        <div className="field">
          <label>Control Number (assigned on save)</label>
          <input type="text" className="ctrl" value={ctrlNum} readOnly />
        </div>
        <div className="field">
          <label>Document Type</label>
          <select name="doc_type" required defaultValue="">
            <option value="" disabled>Choose…</option>
            {INCOMING_TYPES.map((t) => <option key={t}>{t}</option>)}
          </select>
        </div>
      </div>

      <div className="form-section">Subject</div>
      <div className="field">
        <textarea name="subject" rows={3} placeholder="Provide description details…" required />
      </div>
      <div className="grid grid-2" style={{ marginTop: 14 }}>
        <div className="field">
          <label>Originating Entity (From)</label>
          <input type="text" name="origin" required />
        </div>
        <div className="field">
          <label>Source</label>
          <select name="source" required defaultValue="">
            <option value="" disabled>Choose source…</option>
            <option>E-mail</option>
            <option>Personal</option>
          </select>
        </div>
      </div>

      <div className="form-section">Routing Workflow</div>
      <div className="grid grid-2">
        <div className="field">
          <label>Received By</label>
          <select name="received_by" required defaultValue="">
            <option value="" disabled>Choose officer…</option>
            {users.map((u) => <option key={u}>{u}</option>)}
          </select>
        </div>
        <div className="field">
          <label>Date Received</label>
          <input type="date" name="date_received" defaultValue={today} required />
        </div>
        <div className="field">
          <label>Recipient / Target Addressee</label>
          <select name="addressee" required defaultValue="">
            <option value="" disabled>Choose officer…</option>
            {users.map((u) => <option key={u}>{u}</option>)}
          </select>
        </div>
        <div className="field">
          <label>Date Routed</label>
          <input type="date" name="date_routed" defaultValue={today} />
        </div>
        <div className="field">
          <label>Action / Directives (leave blank to keep it in the pending queue)</label>
          <textarea name="remarks" rows={2} placeholder="Add directives…" />
        </div>
        <div className="field">
          <label>Document Assignment Classification</label>
          <select name="action_class" required defaultValue="">
            <option value="" disabled>Choose objective…</option>
            {ACTION_CLASSES.map((t) => <option key={t}>{t}</option>)}
          </select>
        </div>
      </div>

      <div className="form-section">Filing &amp; Deadlines</div>
      <div className="grid grid-2">
        <div className="field">
          <label>Document Filed</label>
          <select name="filed" required defaultValue="">
            <option value="" disabled>Choose…</option>
            <option>Yes</option>
            <option>No</option>
          </select>
        </div>
        <div className="field">
          <label>Location</label>
          <select name="location" required defaultValue="">
            <option value="" disabled>Choose storage slot…</option>
            {INCOMING_LOCATIONS.map((t) => <option key={t}>{t}</option>)}
          </select>
        </div>
        <div className="field">
          <label>Has Critical Processing Deadline?</label>
          <select name="has_deadline" required defaultValue="">
            <option value="" disabled>Choose…</option>
            <option>Yes</option>
            <option>No</option>
          </select>
        </div>
        <div className="field">
          <label>Date of Deadline (required if “Yes”)</label>
          <input type="date" name="deadline" />
        </div>
      </div>

      <label className="check">
        <input type="checkbox" required />
        <span>Please check all inputs before you submit. If the document has a deadline, set the date of deadline.</span>
      </label>

      <div className="form-actions">
        <Link href="/incoming" className="btn btn-light">Cancel</Link>
        <SubmitButton>{insertOf ? 'Insert Document' : 'Submit Entry'}</SubmitButton>
      </div>
    </form>
  );
}
