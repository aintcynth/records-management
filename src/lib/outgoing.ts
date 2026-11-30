import { db } from './supabase';
import { maxLetters, nextLetters, pad2, pad4, todayManila } from './format';
import type { OutgoingDoc } from './types';

export interface OutgoingControl {
  ctrl_year: number;
  ctrl_series: number;
  ctrl_alpha: string | null;
  ctrl_num: string;
  doc_count: number;
  doc_alpha: string | null;
  doc_number: string;
}

const docNumber = (count: number, alpha: string | null) => (alpha ? `${count} - ${alpha}` : String(count));

/**
 * Next control number + document number.
 *  - new record: control yy-0001..., document number = last number of that type this year + 1
 *  - insert (insertOf = existing record id): control gets the next letter (yy-0005-A);
 *    the document number reuses the number of the chosen type with the next letter ("12 - A").
 */
export async function allocateOutgoingControl(docType: string, insertOf?: number | null): Promise<OutgoingControl> {
  const sb = db();

  if (insertOf) {
    const { data: base, error } = await sb
      .from('outgoing_documents')
      .select('ctrl_year, ctrl_series')
      .eq('id', insertOf)
      .maybeSingle();
    if (error) throw error;
    if (!base) throw new Error('Source record not found.');

    const { data: sameSeries, error: e2 } = await sb
      .from('outgoing_documents')
      .select('ctrl_alpha')
      .eq('ctrl_year', base.ctrl_year)
      .eq('ctrl_series', base.ctrl_series);
    if (e2) throw e2;
    const letter = nextLetters(maxLetters((sameSeries ?? []).map((r) => r.ctrl_alpha)));

    // Find the document number to attach to: latest record of this type at/before the source record.
    const { data: prior, error: e3 } = await sb
      .from('outgoing_documents')
      .select('doc_count')
      .eq('ctrl_year', base.ctrl_year)
      .eq('doc_type', docType)
      .lte('ctrl_series', base.ctrl_series)
      .order('ctrl_series', { ascending: false })
      .limit(1);
    if (e3) throw e3;

    let docCount: number;
    let docAlpha: string | null = null;
    if (prior && prior.length) {
      docCount = prior[0].doc_count;
      const { data: sameDoc, error: e4 } = await sb
        .from('outgoing_documents')
        .select('doc_alpha')
        .eq('ctrl_year', base.ctrl_year)
        .eq('doc_type', docType)
        .eq('doc_count', docCount);
      if (e4) throw e4;
      docAlpha = nextLetters(maxLetters((sameDoc ?? []).map((r) => r.doc_alpha)));
    } else {
      docCount = await nextDocCount(base.ctrl_year, docType);
    }

    return {
      ctrl_year: base.ctrl_year,
      ctrl_series: base.ctrl_series,
      ctrl_alpha: letter,
      ctrl_num: `${pad2(base.ctrl_year)}-${pad4(base.ctrl_series)}-${letter}`,
      doc_count: docCount,
      doc_alpha: docAlpha,
      doc_number: docNumber(docCount, docAlpha),
    };
  }

  const yy = Number(todayManila().slice(2, 4));
  const { data, error } = await sb
    .from('outgoing_documents')
    .select('ctrl_series')
    .eq('ctrl_year', yy)
    .order('ctrl_series', { ascending: false })
    .limit(1);
  if (error) throw error;
  const series = (data?.[0]?.ctrl_series ?? 0) + 1;
  const docCount = await nextDocCount(yy, docType);
  return {
    ctrl_year: yy,
    ctrl_series: series,
    ctrl_alpha: null,
    ctrl_num: `${pad2(yy)}-${pad4(series)}`,
    doc_count: docCount,
    doc_alpha: null,
    doc_number: String(docCount),
  };
}

async function nextDocCount(year: number, docType: string): Promise<number> {
  const { data, error } = await db()
    .from('outgoing_documents')
    .select('doc_count')
    .eq('ctrl_year', year)
    .eq('doc_type', docType)
    .order('doc_count', { ascending: false })
    .limit(1);
  if (error) throw error;
  return (data?.[0]?.doc_count ?? 0) + 1;
}

export interface OutgoingInput {
  doc_type: string;
  subject: string;
  date_document: string;
  recipient: string;
  created_by: number | null;
}

export async function insertOutgoing(values: OutgoingInput, insertOf: number | null): Promise<number> {
  for (let attempt = 0; attempt < 5; attempt++) {
    const ctrl = await allocateOutgoingControl(values.doc_type, insertOf);
    const { data, error } = await db()
      .from('outgoing_documents')
      .insert({ ...ctrl, ...values })
      .select('id')
      .single();
    if (!error) return data.id as number;
    if (error.code !== '23505') throw error;
  }
  throw new Error('Could not allocate a unique control number. Please try again.');
}

export async function getOutgoing(id: number): Promise<OutgoingDoc | null> {
  const { data, error } = await db().from('outgoing_documents').select('*').eq('id', id).maybeSingle();
  if (error) throw error;
  return (data as OutgoingDoc) ?? null;
}

export async function countPendingOutgoing(): Promise<number> {
  const { count, error } = await db()
    .from('outgoing_documents')
    .select('id', { count: 'exact', head: true })
    .is('date_sent', null);
  if (error) throw error;
  return count ?? 0;
}
