'use server';

import { redirect } from 'next/navigation';
import { requireUser } from '@/lib/auth';
import { cleanDate, formStr, todayManila } from '@/lib/format';
import { insertIncoming, type IncomingInput } from '@/lib/incoming';
import { db } from '@/lib/supabase';

function toId(v: FormDataEntryValue | null): number {
  const n = Number.parseInt(String(v ?? ''), 10);
  if (!Number.isFinite(n) || n <= 0) redirect('/incoming?error=invalid');
  return n;
}

/** Register a new incoming document, or "insert" a lettered one after an existing record. */
export async function createIncomingAction(formData: FormData) {
  const user = await requireUser();
  const insertRaw = formStr(formData, 'insert_of');
  const insertOf = insertRaw ? toId(insertRaw) : null;
  const back = insertOf ? `/incoming/${insertOf}/insert` : '/incoming/new';

  const hasDeadline = formStr(formData, 'has_deadline') === 'Yes';
  const deadline = cleanDate(formData.get('deadline'));
  if (hasDeadline && !deadline) redirect(`${back}?error=emptydate`);

  const values: IncomingInput = {
    doc_type: formStr(formData, 'doc_type'),
    subject: formStr(formData, 'subject'),
    origin: formStr(formData, 'origin'),
    source: formStr(formData, 'source') === 'Personal' ? 'Personal' : 'E-mail',
    received_by: formStr(formData, 'received_by'),
    date_received: cleanDate(formData.get('date_received')) ?? todayManila(),
    addressee: formStr(formData, 'addressee'),
    date_routed: cleanDate(formData.get('date_routed')) ?? todayManila(),
    remarks: formStr(formData, 'remarks') || null,
    action_class: formStr(formData, 'action_class') || null,
    filed: formStr(formData, 'filed') === 'Yes',
    location: formStr(formData, 'location') || null,
    has_deadline: hasDeadline,
    deadline: hasDeadline ? deadline : null,
    created_by: user.uid,
  };

  const required = ['doc_type', 'subject', 'origin', 'received_by', 'addressee'] as const;
  if (required.some((k) => !values[k])) redirect(`${back}?error=emptyfields`);

  try {
    await insertIncoming(values, insertOf);
  } catch (e) {
    console.error('createIncoming failed', e);
    redirect(`${back}?error=inserterror`);
  }
  redirect('/incoming?msg=saved');
}

/** EditIncoming.php: only the subject is editable. */
export async function updateSubjectAction(formData: FormData) {
  await requireUser();
  const id = toId(formData.get('id'));
  const subject = formStr(formData, 'subject');
  if (!subject) redirect(`/incoming/${id}/edit?error=emptyfields`);

  const { error } = await db().from('incoming_documents').update({ subject }).eq('id', id);
  if (error) {
    console.error('updateSubject failed', error.message);
    redirect('/incoming?error=inserterror');
  }
  redirect('/incoming?msg=saved');
}

/** Update.php: route to an addressee with directives. */
export async function routeIncomingAction(formData: FormData) {
  await requireUser();
  const id = toId(formData.get('id'));
  const addressee = formStr(formData, 'addressee');
  const remarks = formStr(formData, 'remarks');
  if (!addressee || !remarks) redirect(`/incoming/${id}/routing?error=emptyfields`);

  const { error } = await db()
    .from('incoming_documents')
    .update({ addressee, remarks, date_routed: todayManila() })
    .eq('id', id);
  if (error) {
    console.error('route failed', error.message);
    redirect('/incoming/queue?error=inserterror');
  }
  redirect('/incoming/queue?msg=routed');
}

/** Updateactiontaken.php */
export async function actionTakenAction(formData: FormData) {
  await requireUser();
  const id = toId(formData.get('id'));
  const text = formStr(formData, 'action_taken');
  if (!text) redirect(`/incoming/${id}/action?error=emptyfields`);

  const { error } = await db().from('incoming_documents').update({ action_taken: text }).eq('id', id);
  if (error) {
    console.error('actionTaken failed', error.message);
    redirect('/incoming?error=inserterror');
  }
  redirect('/incoming?msg=saved');
}
