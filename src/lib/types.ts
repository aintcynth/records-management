export interface AppUser {
  id: number;
  username: string;
  password_hash: string;
  level: number;
  first_name: string;
  middle_name: string | null;
  middle_initial: string | null;
  last_name: string;
  job_position: string | null;
  designation: string | null;
  unit: string | null;
  created_at: string;
}

export interface IncomingDoc {
  id: number;
  ctrl_year: number;
  ctrl_series: number;
  ctrl_alpha: string | null;
  ctrl_num: string;
  doc_type: string;
  subject: string;
  origin: string;
  source: 'E-mail' | 'Personal';
  received_by: string;
  date_received: string;
  addressee: string;
  date_routed: string | null;
  remarks: string | null;
  action_class: string | null;
  filed: boolean;
  location: string | null;
  has_deadline: boolean;
  deadline: string | null;
  action_taken: string | null;
  file_path: string | null;
  created_by: number | null;
  created_at: string;
}

export interface OutgoingDoc {
  id: number;
  ctrl_year: number;
  ctrl_series: number;
  ctrl_alpha: string | null;
  ctrl_num: string;
  doc_type: string;
  doc_count: number;
  doc_alpha: string | null;
  doc_number: string;
  subject: string;
  date_document: string;
  recipient: string;
  date_sent: string | null;
  action_taken: string | null;
  filed_location: string | null;
  file_path: string | null;
  created_by: number | null;
  created_at: string;
}

export type DocKind = 'incoming' | 'outgoing';

export function fullName(u: Pick<AppUser, 'first_name' | 'middle_initial' | 'last_name'>): string {
  const mi = (u.middle_initial ?? '').trim();
  return [u.first_name.trim(), mi ? (mi.endsWith('.') ? mi : mi + '.') : '', u.last_name.trim()]
    .filter(Boolean)
    .join(' ');
}
