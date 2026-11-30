import { notFound } from 'next/navigation';
import Flash from '@/components/Flash';
import IncomingForm from '@/components/IncomingForm';
import { todayManila } from '@/lib/format';
import { allocateIncomingControl, getIncoming } from '@/lib/incoming';
import { userNames } from '@/lib/users';

export default async function InsertIncomingPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  const id = Number.parseInt((await params).id, 10);
  const { error } = await searchParams;
  const base = Number.isFinite(id) ? await getIncoming(id) : null;
  if (!base) notFound();

  const [ctrl, users] = await Promise.all([allocateIncomingControl(id), userNames()]);
  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head">
        <div>
          <h3 className="card-title">Insert Document</h3>
          <p className="card-sub">Adds a lettered entry after <span className="ctrl">{base.ctrl_num}</span>.</p>
        </div>
      </div>
      <div className="card-body">
        <Flash error={error} />
        <IncomingForm ctrlNum={ctrl.ctrl_num} insertOf={id} users={users} today={todayManila()} />
      </div>
    </section>
  );
}
