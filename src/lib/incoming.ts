import { db } from './supabase';
import { maxLetters, nextLetters, pad2, pad4, todayManila } from './format';
import type { IncomingDoc } from './types';

export interface ControlNumber {
  ctrl_year: number;
  ctrl_series: number;
  ctrl_alpha: string | null;
  ctrl_num: string;
}

/**
 * Work out the next control number.
 *  - normal registration: yy-0001, yy-0002 ... restarting every year
 *  - "insert" (insertOf = id of an existing record): same yy-series with the next
 *    letter, e.g. 26-0005-A, 26-0005-B ... (replaces the giant if/elseif chains of the PHP version)
 */
export async function allocateIncomingControl(insertOf?: number | null): Promise<ControlNumber> {
  const sb = db();

  if (insertOf) {
    const { data: base, error } = await sb
      .from('incoming_documents')
      .select('ctrl_year, ctrl_series')
      .eq('id', insertOf)
      .maybeSingle();
    if (error) throw error;
    if (!base) throw new Error('Source record not found.');

    const { data: rows, error: e2 } = await sb
      .from('incoming_documents')
      .select('ctrl_alpha')
      .eq('ctrl_year', base.ctrl_year)
      .eq('ctrl_series', base.ctrl_series);
    if (e2) throw e2;

    const letter = nextLetters(maxLetters((rows ?? []).map((r) => r.ctrl_alpha)));
    return {
      ctrl_year: base.ctrl_year,
      ctrl_series: base.ctrl_series,
      ctrl_alpha: letter,
      ctrl_num: `${pad2(base.ctrl_year)}-${pad4(base.ctrl_series)}-${letter}`,
    };
  }

  const yy = Number(todayManila().slice(2, 4));
  const { data, error } = await sb
    .from('incoming_documents')
    .select('ctrl_series')
    .eq('ctrl_year', yy)
    .order('ctrl_series', { ascending: false })
    .limit(1);
  if (error) throw error;
  const series = (data?.[0]?.ctrl_series ?? 0) + 1;
  return { ctrl_year: yy, ctrl_series: series, ctrl_alpha: null, ctrl_num: `${pad2(yy)}-${pad4(series)}` };
}

export type IncomingInput = Omit<
  IncomingDoc,
  'id' | 'ctrl_year' | 'ctrl_series' | 'ctrl_alpha' | 'ctrl_num' | 'created_at' | 'file_path' | 'action_taken'
>;

/** Insert with automatic retry if two people grab the same number at once (unique ctrl_num). */
export async function insertIncoming(values: IncomingInput, insertOf: number | null): Promise<number> {
  for (let attempt = 0; attempt < 5; attempt++) {
    const ctrl = await allocateIncomingControl(insertOf);
    const { data, error } = await db()
      .from('incoming_documents')
      .insert({ ...ctrl, ...values })
      .select('id')
      .single();
    if (!error) return data.id as number;
    if (error.code !== '23505') throw error;
  }
  throw new Error('Could not allocate a unique control number. Please try again.');
}

export async function getIncoming(id: number): Promise<IncomingDoc | null> {
  const { data, error } = await db().from('incoming_documents').select('*').eq('id', id).maybeSingle();
  if (error) throw error;
  return (data as IncomingDoc) ?? null;
}

/** Documents still waiting to be routed (no directives recorded). */
export const PENDING_INCOMING_FILTER = 'remarks.is.null,remarks.eq.';

export async function countPendingIncoming(): Promise<number> {
  const { count, error } = await db()
    .from('incoming_documents')
    .select('id', { count: 'exact', head: true })
    .or(PENDING_INCOMING_FILTER);
  if (error) throw error;
  return count ?? 0;
}
