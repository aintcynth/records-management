import Flash from '@/components/Flash';
import IncomingForm from '@/components/IncomingForm';
import { todayManila } from '@/lib/format';
import { allocateIncomingControl } from '@/lib/incoming';
import { userNames } from '@/lib/users';

export default async function NewIncomingPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const { error } = await searchParams;
  const [ctrl, users] = await Promise.all([allocateIncomingControl(), userNames()]);
  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head"><h3 className="card-title">Register Incoming Document</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <IncomingForm ctrlNum={ctrl.ctrl_num} users={users} today={todayManila()} />
      </div>
    </section>
  );
}
