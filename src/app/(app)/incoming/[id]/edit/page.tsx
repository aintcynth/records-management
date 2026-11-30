import Link from 'next/link';
import { notFound } from 'next/navigation';
import { updateSubjectAction } from '@/app/actions/incoming';
import Flash from '@/components/Flash';
import SubmitButton from '@/components/SubmitButton';
import { getIncoming } from '@/lib/incoming';

export default async function EditIncomingPage({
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
      <div className="card-head"><h3 className="card-title">Edit Document Subject</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <form action={updateSubjectAction}>
          <input type="hidden" name="id" value={doc.id} />
          <div className="grid grid-2 mb">
            <div className="field"><label>Control Number</label><input type="text" value={doc.ctrl_num} readOnly /></div>
            <div className="field"><label>Document Type</label><input type="text" value={doc.doc_type} readOnly /></div>
          </div>
          <div className="field">
            <label>Subject</label>
            <textarea name="subject" rows={4} defaultValue={doc.subject} required />
          </div>
          <div className="form-actions">
            <Link href="/incoming" className="btn btn-light">Cancel</Link>
            <SubmitButton>Save Subject Change</SubmitButton>
          </div>
        </form>
      </div>
    </section>
  );
}
