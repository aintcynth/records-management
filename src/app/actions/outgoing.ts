'use server';

import { redirect } from 'next/navigation';
import { requireUser } from '@/lib/auth';
import { cleanDate, formStr, todayManila } from '@/lib/format';
import { insertOutgoing } from '@/lib/outgoing';
import { db } from '@/lib/supabase';

function toId(v: FormDataEntryValue | null): number {
  const n = Number.parseInt(String(v ?? ''), 10);
  if (!Number.isFinite(n) || n <= 0) redirect('/outgoing?error=invalid');
  return n;
}

/** AddOutgoing.php + ODInsert/InsOutgoing.php */
export async function createOutgoingAction(formData: FormData) {
  const user = await requireUser();
  const insertRaw = formStr(formData, 'insert_of');
  const insertOf = insertRaw ? toId(insertRaw) : null;
  const back = insertOf ? `/outgoing/${insertOf}/insert` : '/outgoing/new';

  const values = {
    doc_type: formStr(formData, 'doc_type'),
    subject: formStr(formData, 'subject'),
    date_document: cleanDate(formData.get('date_document')) ?? '',
    recipient: formStr(formData, 'recipient'),
    created_by: user.uid,
  };
  if (!values.doc_type || !values.subject || !values.date_document || !values.recipient) {
    redirect(`${back}?error=emptyfields`);
  }

  try {
    await insertOutgoing(values, insertOf);
  } catch (e) {
    console.error('createOutgoing failed', e);
    redirect(`${back}?error=inserterror`);
  }
  redirect('/outgoing?msg=saved');
}

/** O_Update.php: record the action taken, where it was filed and mark it sent today. */
export async function updateOutgoingAction(formData: FormData) {
  await requireUser();
  const id = toId(formData.get('id'));
  const action_taken = formStr(formData, 'action_taken');
  const filed_location = formStr(formData, 'filed_location');
  if (!action_taken || !filed_location) redirect(`/outgoing/${id}/update?error=emptyfields`);

  const { error } = await db()
    .from('outgoing_documents')
    .update({ action_taken, filed_location, date_sent: cleanDate(formData.get('date_sent')) ?? todayManila() })
    .eq('id', id);
  if (error) {
    console.error('updateOutgoing failed', error.message);
    redirect('/outgoing/queue?error=inserterror');
  }
  redirect('/outgoing/queue?msg=saved');
}
