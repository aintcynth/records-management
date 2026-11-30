import Link from 'next/link';
import type { DocKind } from '@/lib/types';

/** Shows the stored scan. The src is our own authenticated route that redirects to a short-lived signed URL. */
export default function FileViewer({
  kind,
  id,
  ctrlNum,
  filePath,
  backHref,
}: {
  kind: DocKind;
  id: number;
  ctrlNum: string;
  filePath: string;
  backHref: string;
}) {
  const src = `/api/files/${kind}/${id}`;
  const isImage = /\.(png|jpe?g|webp)$/i.test(filePath);
  return (
    <section className="card">
      <div className="card-head">
        <h3 className="card-title">Stored File — <span className="ctrl">{ctrlNum}</span></h3>
        <div className="actions">
          <a href={src} target="_blank" rel="noreferrer" className="btn btn-primary btn-sm">Open in new tab</a>
          <Link href={backHref} className="btn btn-light btn-sm">Back</Link>
        </div>
      </div>
      <div className="card-body">
        {isImage ? (
          // eslint-disable-next-line @next/next/no-img-element
          <img src={src} alt={`Scan of ${ctrlNum}`} className="viewer-img" />
        ) : (
          <iframe src={src} title={`Scan of ${ctrlNum}`} className="viewer" />
        )}
      </div>
    </section>
  );
}
