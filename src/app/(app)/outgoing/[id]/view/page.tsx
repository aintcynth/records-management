import { notFound, redirect } from 'next/navigation';
import FileViewer from '@/components/FileViewer';
import { getOutgoing } from '@/lib/outgoing';

export default async function ViewOutgoingPage({ params }: { params: Promise<{ id: string }> }) {
  const id = Number.parseInt((await params).id, 10);
  const doc = Number.isFinite(id) ? await getOutgoing(id) : null;
  if (!doc) notFound();
  if (!doc.file_path) redirect(`/outgoing/${id}/upload`);
  return <FileViewer kind="outgoing" id={id} ctrlNum={doc.ctrl_num} filePath={doc.file_path} backHref="/outgoing" />;
}
