import { notFound } from 'next/navigation';
import Flash from '@/components/Flash';
import UserForm from '@/components/UserForm';
import { requireLevel } from '@/lib/auth';
import { getUser } from '@/lib/users';

export default async function EditUserPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  await requireLevel(1);
  const id = Number.parseInt((await params).id, 10);
  const { error } = await searchParams;
  const user = Number.isFinite(id) ? await getUser(id) : null;
  if (!user) notFound();

  return (
    <section className="card narrow" style={{ margin: '0 auto 24px' }}>
      <div className="card-head"><h3 className="card-title">Modify Profile — {user.username}</h3></div>
      <div className="card-body">
        <Flash error={error} />
        <UserForm user={user} />
      </div>
    </section>
  );
}
