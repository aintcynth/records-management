import Flash from '@/components/Flash';
import UserForm from '@/components/UserForm';
import { requireLevel } from '@/lib/auth';

export default async function NewUserPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  await requireLevel(1);
  const { error } = await searchParams;
  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head"><h3 className="card-title">Register System Access Profile</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <UserForm />
      </div>
    </section>
  );
}
