import type { Metadata } from 'next';
import './globals.css';

export const metadata: Metadata = {
  title: 'Documents Tracking System',
  description: 'TESDA Cagayan Provincial Office - Region II records management',
  robots: { index: false, follow: false },
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
