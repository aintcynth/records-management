import Navbar from '@/components/Navbar';
import { requireUser } from '@/lib/auth';
import { countPendingIncoming } from '@/lib/incoming';
import { countPendingOutgoing } from '@/lib/outgoing';

export const dynamic = 'force-dynamic';

export default async function AppLayout({ children }: { children: React.ReactNode }) {
  const session = await requireUser();
  const [pendingIncoming, pendingOutgoing] = await Promise.all([
    countPendingIncoming().catch(() => 0),
    countPendingOutgoing().catch(() => 0),
  ]);
  return (
    <>
      <Navbar session={session} pendingIncoming={pendingIncoming} pendingOutgoing={pendingOutgoing} />
      <main className="container">{children}</main>
      <footer className="footer">
        © {new Date().getFullYear()} TESDA Cagayan Provincial Office - Region II
      </footer>
    </>
  );
}
