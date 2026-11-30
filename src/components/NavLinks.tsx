'use client';

import Link from 'next/link';
import { usePathname } from 'next/navigation';

export default function NavLinks({ showUsers }: { showUsers: boolean }) {
  const path = usePathname();
  const items = [
    { href: '/', label: 'Home' },
    { href: '/incoming', label: 'Incoming Documents' },
    { href: '/outgoing', label: 'Outgoing Documents' },
    ...(showUsers ? [{ href: '/users', label: 'Users' }] : []),
  ];
  return (
    <div className="nav-links">
      {items.map((i) => {
        const active = i.href === '/' ? path === '/' : path.startsWith(i.href);
        return (
          <Link key={i.href} href={i.href} className={active ? 'active' : ''}>
            {i.label}
          </Link>
        );
      })}
    </div>
  );
}
