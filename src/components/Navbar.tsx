import Link from 'next/link';
import { logoutAction } from '@/app/actions/auth';
import type { Session } from '@/lib/token';
import NavLinks from './NavLinks';

export default function Navbar({
  session,
  pendingIncoming,
  pendingOutgoing,
}: {
  session: Session;
  pendingIncoming: number;
  pendingOutgoing: number;
}) {
  return (
    <nav className="nav">
      <div className="nav-inner">
        <Link href="/" className="brand">Documents Tracking System</Link>
        <NavLinks showUsers={session.level === 1} />
        <div className="nav-right">
          <Link href="/outgoing/queue" className="bell" title="Outgoing pending actions">
            ↗ Outgoing{pendingOutgoing > 0 && <span className="count">{pendingOutgoing}</span>}
          </Link>
          <Link href="/incoming/queue" className="bell" title="Incoming pending actions">
            ↙ Incoming{pendingIncoming > 0 && <span className="count">{pendingIncoming}</span>}
          </Link>
          <span className="user-tag"><span className="muted">User:</span> {session.name}</span>
          <form action={logoutAction}>
            <button type="submit" className="link-btn">Logout</button>
          </form>
        </div>
      </div>
    </nav>
  );
}
