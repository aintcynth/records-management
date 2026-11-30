import Link from 'next/link';

export default function Pagination({
  base,
  page,
  totalPages,
  qs,
}: {
  base: string;
  page: number;
  totalPages: number;
  qs: string;
}) {
  if (totalPages <= 1) return null;
  const adj = 2;
  const start = Math.max(1, page - adj);
  const end = Math.min(totalPages, page + adj);
  const href = (p: number) => `${base}?p=${p}${qs}`;
  const pages: number[] = [];
  for (let i = start; i <= end; i++) pages.push(i);

  return (
    <nav className="pager" aria-label="Pagination">
      {page > 1 ? <Link href={href(page - 1)}>« Prev</Link> : <span className="off">« Prev</span>}
      {start > 1 && <Link href={href(1)}>1</Link>}
      {start > 2 && <span className="off">…</span>}
      {pages.map((i) =>
        i === page ? (
          <span key={i} className="cur">{i}</span>
        ) : (
          <Link key={i} href={href(i)}>{i}</Link>
        ),
      )}
      {end < totalPages - 1 && <span className="off">…</span>}
      {end < totalPages && <Link href={href(totalPages)}>{totalPages}</Link>}
      {page < totalPages ? <Link href={href(page + 1)}>Next »</Link> : <span className="off">Next »</span>}
    </nav>
  );
}
