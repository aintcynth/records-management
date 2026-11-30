import { notFound } from 'next/navigation';
import Flash from '@/components/Flash';
import OutgoingForm from '@/components/OutgoingForm';
import { todayManila } from '@/lib/format';
import { getOutgoing } from '@/lib/outgoing';

export default async function InsertOutgoingPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  const id = Number.parseInt((await params).id, 10);
  const { error } = await searchParams;
  const base = Number.isFinite(id) ? await getOutgoing(id) : null;
  if (!base) notFound();

  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head">
        <div>
          <h3 className="card-title">Insert Document</h3>
          <p className="card-sub">
            Adds a lettered entry after <span className="ctrl">{base.ctrl_num}</span> (document no. {base.doc_number}).
          </p>
        </div>
      </div>
      <div className="card-body">
        <Flash error={error} />
        <OutgoingForm insertOf={id} defaultType={base.doc_type} today={todayManila()} />
      </div>
    </section>
  );
}
