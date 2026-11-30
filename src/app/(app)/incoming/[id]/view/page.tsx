import { notFound, redirect } from 'next/navigation';
import FileViewer from '@/components/FileViewer';
import { getIncoming } from '@/lib/incoming';

export default async function ViewIncomingPage({ params }: { params: Promise<{ id: string }> }) {
  const id = Number.parseInt((await params).id, 10);
  const doc = Number.isFinite(id) ? await getIncoming(id) : null;
  if (!doc) notFound();
  if (!doc.file_path) redirect(`/incoming/${id}/upload`);
  return <FileViewer kind="incoming" id={id} ctrlNum={doc.ctrl_num} filePath={doc.file_path} backHref="/incoming" />;
}
