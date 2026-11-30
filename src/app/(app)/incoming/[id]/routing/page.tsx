import Link from 'next/link';
import { notFound } from 'next/navigation';
import { routeIncomingAction } from '@/app/actions/incoming';
import Flash from '@/components/Flash';
import SubmitButton from '@/components/SubmitButton';
import { fmtDate } from '@/lib/format';
import { getIncoming } from '@/lib/incoming';
import { userNames } from '@/lib/users';

export default async function RouteIncomingPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  const id = Number.parseInt((await params).id, 10);
  const { error } = await searchParams;
  const doc = Number.isFinite(id) ? await getIncoming(id) : null;
  if (!doc) notFound();
  const users = await userNames();

  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head"><h3 className="card-title">Route Document</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <div className="grid grid-2 mb">
          <div className="field"><label>Control Number</label><input type="text" value={doc.ctrl_num} readOnly /></div>
          <div className="field"><label>Document Type</label><input type="text" value={doc.doc_type} readOnly /></div>
          <div className="field"><label>Current Addressee</label><input type="text" value={doc.addressee} readOnly /></div>
          <div className="field"><label>Deadline</label><input type="text" value={doc.has_deadline ? fmtDate(doc.deadline) : 'None'} readOnly /></div>
        </div>
        <div className="field mb">
          <label>Subject</label>
          <textarea rows={3} value={doc.subject} readOnly />
        </div>

        <form action={routeIncomingAction}>
          <input type="hidden" name="id" value={doc.id} />
          <div className="form-section">Routing</div>
          <div className="field mb">
            <label>Recipient / Addressee</label>
            <select name="addressee" required defaultValue="">
              <option value="" disabled>Choose…</option>
              {users.map((u) => <option key={u}>{u}</option>)}
            </select>
          </div>
          <div className="field">
            <label>Action Required</label>
            <textarea name="remarks" rows={3} required />
          </div>
          <div className="form-actions">
            <Link href="/incoming/queue" className="btn btn-light">Cancel</Link>
            <SubmitButton>Submit</SubmitButton>
          </div>
        </form>
      </div>
    </section>
  );
}
