import Flash from '@/components/Flash';
import OutgoingForm from '@/components/OutgoingForm';
import { todayManila } from '@/lib/format';

export default async function NewOutgoingPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const { error } = await searchParams;
  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head"><h3 className="card-title">Add Outgoing Document</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <OutgoingForm today={todayManila()} />
      </div>
    </section>
  );
}
