/** yyyy-mm-dd (or ISO) -> mm/dd/yy, matching the old system's display. */
export function fmtDate(d?: string | null): string {
  if (!d) return '';
  const [y, m, day] = d.slice(0, 10).split('-');
  if (!y || !m || !day) return d;
  return `${m}/${day}/${y.slice(2)}`;
}

/** Today's date in Philippine time as yyyy-mm-dd. */
export function todayManila(): string {
  return new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Manila' }).format(new Date());
}

export const pad2 = (n: number) => String(n).padStart(2, '0');
export const pad4 = (n: number) => String(n).padStart(4, '0');

/** Escape % _ \ so user text is matched literally inside ILIKE. */
export function likeEscape(s: string): string {
  return s.replace(/[\\%_]/g, (m) => '\\' + m);
}

export function intParam(v: string | string[] | undefined, fallback = 1): number {
  const s = Array.isArray(v) ? v[0] : v;
  const n = Number.parseInt(s ?? '', 10);
  return Number.isFinite(n) && n > 0 ? n : fallback;
}

export function strParam(v: string | string[] | undefined): string {
  return (Array.isArray(v) ? v[0] : v ?? '').trim();
}

/** Only accept real calendar dates yyyy-mm-dd from forms. */
export function cleanDate(v: FormDataEntryValue | string | null | undefined): string | null {
  const s = String(v ?? '').trim();
  return /^\d{4}-\d{2}-\d{2}$/.test(s) ? s : null;
}

export function formStr(fd: FormData, key: string): string {
  return String(fd.get(key) ?? '').trim();
}

/** Spreadsheet-style letter counter: A..Z, AA..AZ, BA.. */
export function nextLetters(prev?: string | null): string {
  if (!prev) return 'A';
  const chars = prev.toUpperCase().split('');
  let i = chars.length - 1;
  while (i >= 0) {
    if (chars[i] === 'Z') {
      chars[i] = 'A';
      i--;
    } else {
      chars[i] = String.fromCharCode(chars[i].charCodeAt(0) + 1);
      return chars.join('');
    }
  }
  return 'A' + chars.join('');
}

export function maxLetters(list: (string | null | undefined)[]): string | null {
  const v = list.filter((x): x is string => !!x);
  if (!v.length) return null;
  v.sort((a, b) => a.length - b.length || a.localeCompare(b));
  return v[v.length - 1];
}
