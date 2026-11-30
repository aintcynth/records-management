import Link from 'next/link';
import { deleteUserAction } from '@/app/actions/users';
import ConfirmButton from '@/components/ConfirmButton';
import Flash from '@/components/Flash';
import { requireLevel } from '@/lib/auth';
import { LEVELS } from '@/lib/constants';
import { fullName } from '@/lib/types';
import { listUsers } from '@/lib/users';

export default async function UsersPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string; msg?: string }>;
}) {
  const me = await requireLevel(1);
  const sp = await searchParams;
  const users = await listUsers();

  return (
    <>
      <Flash error={sp.error} msg={sp.msg} />
      <section className="card">
        <div className="card-head">
          <div>
            <h3 className="card-title">Authorized Operations Personnel</h3>
            <p className="card-sub">Manage accounts, positions, units and access levels.</p>
          </div>
          <Link href="/users/new" className="btn btn-primary">+ Add New Account</Link>
        </div>
        <div className="table-wrap">
          <table className="tbl">
            <thead>
              <tr>
                <th className="center">Profile</th><th>Username</th><th>Full Name</th><th>Position</th>
                <th>Designation / Unit</th><th>Access</th><th className="center">Actions</th>
              </tr>
            </thead>
            <tbody>
              {users.length === 0 && <tr><td colSpan={7} className="empty">No users yet.</td></tr>}
              {users.map((u) => (
                <tr key={u.id}>
                  <td className="center"><span className="avatar">{u.first_name[0]}{u.last_name[0]}</span></td>
                  <td><strong>{u.username}</strong></td>
                  <td>{fullName(u)}</td>
                  <td>{u.job_position}</td>
                  <td>
                    <span className="badge badge-gray">
                      {[u.designation, u.unit ? `(${u.unit})` : ''].filter(Boolean).join(' ') || '—'}
                    </span>
                  </td>
                  <td>{LEVELS[u.level]}</td>
                  <td className="center">
                    <div className="actions" style={{ justifyContent: 'center' }}>
                      <Link href={`/users/${u.id}`} className="btn btn-light btn-sm">Edit</Link>
                      {u.id !== me.uid && (
                        <form action={deleteUserAction}>
                          <input type="hidden" name="id" value={u.id} />
                          <ConfirmButton message={`Delete the account “${u.username}”? This cannot be undone.`}>
                            Delete
                          </ConfirmButton>
                        </form>
                      )}
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </>
  );
}
