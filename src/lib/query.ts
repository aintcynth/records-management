import type { SupabaseClient } from '@supabase/supabase-js';

/** Fetch every row of a table in 1000-row pages (Supabase caps a single response). */
export async function fetchAll<T>(
  sb: SupabaseClient,
  table: string,
  order: { column: string; ascending: boolean }[],
): Promise<T[]> {
  const out: T[] = [];
  const step = 1000;
  for (let from = 0; ; from += step) {
    let q = sb.from(table).select('*').range(from, from + step - 1);
    for (const o of order) q = q.order(o.column, { ascending: o.ascending });
    const { data, error } = await q;
    if (error) throw error;
    out.push(...((data ?? []) as T[]));
    if (!data || data.length < step) break;
  }
  return out;
}

/** Keep a stable query string for pagination links. */
export function buildQuery(params: Record<string, string | undefined>, omit: string[] = ['p']): string {
  const u = new URLSearchParams();
  for (const [k, v] of Object.entries(params)) {
    if (v && !omit.includes(k)) u.set(k, v);
  }
  const s = u.toString();
  return s ? `&${s}` : '';
}
