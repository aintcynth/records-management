import { notFound, redirect } from 'next/navigation';
import UploadForm from '@/components/UploadForm';
import { getOutgoing } from '@/lib/outgoing';

export default async function UploadOutgoingPage({ params }: { params: Promise<{ id: string }> }) {
  const id = Number.parseInt((await params).id, 10);
  const doc = Number.isFinite(id) ? await getOutgoing(id) : null;
  if (!doc) notFound();
  if (doc.file_path) redirect(`/outgoing/${id}/view`);

  return (
    <section className="card narrow" style={{ margin: '40px auto 24px', maxWidth: 560 }}>
      <div className="card-body">
        <h3 style={{ textAlign: 'center', color: 'var(--indigo)', fontSize: 22 }}>Upload Document</h3>
        <p className="muted" style={{ textAlign: 'center', fontSize: 12, textTransform: 'uppercase', fontWeight: 700, margin: '10px 0 4px' }}>
          Control Number
        </p>
        <p style={{ textAlign: 'center', margin: '0 0 20px' }}><span className="badge ctrl" style={{ fontSize: 16 }}>{doc.ctrl_num}</span></p>
        <UploadForm kind="outgoing" id={id} backHref="/outgoing" />
      </div>
    </section>
  );
}
