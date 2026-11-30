import Link from 'next/link';
import { createUserAction, updateUserAction } from '@/app/actions/users';
import SubmitButton from '@/components/SubmitButton';
import { LEVELS } from '@/lib/constants';
import type { AppUser } from '@/lib/types';

export default function UserForm({ user }: { user?: AppUser }) {
  const editing = !!user;
  return (
    <form action={editing ? updateUserAction : createUserAction}>
      {editing && <input type="hidden" name="id" value={user.id} />}

      <div className="form-section">Security &amp; Access</div>
      <div className="grid grid-2">
        <div className="field">
          <label>System Username</label>
          <input type="text" name="username" defaultValue={user?.username} readOnly={editing} required autoComplete="off" />
        </div>
        <div className="field">
          <label>Clearance Level</label>
          <select name="level" defaultValue={user?.level ?? 3} required>
            {Object.entries(LEVELS).map(([v, l]) => <option key={v} value={v}>{l}</option>)}
          </select>
        </div>
        <div className="field">
          <label>{editing ? 'New Password (leave blank to keep)' : 'Password (min. 8 characters)'}</label>
          <input type="password" name="password" autoComplete="new-password" required={!editing} minLength={8} />
        </div>
        <div className="field">
          <label>Confirm Password</label>
          <input type="password" name="password2" autoComplete="new-password" required={!editing} minLength={8} />
        </div>
      </div>

      <div className="form-section">Personal Identity</div>
      <div className="grid grid-4">
        <div className="field"><label>First Name</label><input type="text" name="first_name" defaultValue={user?.first_name} required /></div>
        <div className="field"><label>Middle Name</label><input type="text" name="middle_name" defaultValue={user?.middle_name ?? ''} /></div>
        <div className="field"><label>M.I.</label><input type="text" name="middle_initial" defaultValue={user?.middle_initial ?? ''} maxLength={2} /></div>
        <div className="field"><label>Last Name</label><input type="text" name="last_name" defaultValue={user?.last_name} required /></div>
      </div>

      <div className="form-section">Deployment &amp; Structure</div>
      <div className="grid grid-2">
        <div className="field"><label>Position / Rank</label><input type="text" name="job_position" defaultValue={user?.job_position ?? ''} placeholder="e.g. TESD Specialist II" /></div>
        <div className="field"><label>Office Designation</label><input type="text" name="designation" defaultValue={user?.designation ?? ''} placeholder="e.g. Technical" /></div>
        <div className="field"><label>Assigned Unit</label><input type="text" name="unit" defaultValue={user?.unit ?? ''} placeholder="e.g. FASU / PMU" /></div>
      </div>

      <div className="form-actions">
        <Link href="/users" className="btn btn-light">Cancel</Link>
        <SubmitButton>{editing ? 'Save Changes' : 'Register User Account'}</SubmitButton>
      </div>
    </form>
  );
}
