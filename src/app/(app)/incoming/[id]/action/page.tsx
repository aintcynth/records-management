import Link from 'next/link';
import { notFound } from 'next/navigation';
import { actionTakenAction } from '@/app/actions/incoming';
import Flash from '@/components/Flash';
import SubmitButton from '@/components/SubmitButton';
import { getIncoming } from '@/lib/incoming';

export default async function ActionTakenPage({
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

  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head">
        <div>
          <h3 className="card-title">Action Taken</h3>
          <p className="card-sub"><span className="ctrl">{doc.ctrl_num}</span> — {doc.subject.slice(0, 120)}</p>
        </div>
      </div>
      <div className="card-body">
        <Flash error={error} />
        <form action={actionTakenAction}>
          <input type="hidden" name="id" value={doc.id} />
          <div className="field">
            <label>Action Taken</label>
            <textarea name="action_taken" rows={4} defaultValue={doc.action_taken ?? ''} required />
          </div>
          <div className="form-actions">
            <Link href="/incoming" className="btn btn-light">Cancel</Link>
            <SubmitButton>Submit</SubmitButton>
          </div>
        </form>
      </div>
    </section>
  );
}
