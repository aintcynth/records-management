export const INCOMING_TYPES = [
  'Memorandum Circular', 'Memorandum', 'Circular', 'TESDA Order', 'Office Order', 'Bulletin',
  'Cluster Order', 'Advisory', 'Billing Statement', 'Letter', 'Press Release',
  'Application Documents', 'After Activity Report', 'Others',
];

export const OUTGOING_TYPES = [
  'Memorandum Circular', 'Memorandum', 'Circular', 'TESDA Order', 'Office Order', 'Bulletin',
  'Cluster Order', 'Advisory', 'Billing Statement', 'Letter', 'Press Release', 'PMT Resolution',
  'Application Documents', 'Others',
];

export const SOURCES = ['E-mail', 'Personal'] as const;

export const ACTION_CLASSES = ['For information/guidance', 'For CSW', 'For appropriate action'];

export const INCOMING_LOCATIONS = [
  'Incoming from Central Office',
  'Incoming from Regional Office',
  'Incoming from TESDA Training Institutions',
  'Incoming from Technical-Vocational Institutions',
  'Incoming from Local Government Units',
  'Incoming from National Government Agencies',
  'Incoming from Non Government Organizations',
  'Incoming TESDA Circulars',
  'Incoming TESDA/Office Orders',
  'Incoming Others',
];

export const OUTGOING_LOCATIONS = [
  'Outgoing from Central Office',
  'Outgoing from Regional Office',
  'Outgoing from TESDA Training Institutions',
  'Outgoing from Technical-Vocational Institutions',
  'Outgoing from Local Government Units',
  'Outgoing from National Government Agencies',
  'Outgoing from Non Government Organizations',
  'Outgoing TESDA Circulars',
  'Outgoing TESDA/Office Orders',
  'Not Yet Filed',
];

export const LEVELS: Record<number, string> = {
  1: 'Super Administrator',
  2: 'Administrator',
  3: 'User',
};

export const BUCKET = 'documents';
export const PAGE_SIZE = 25;
export const MAX_UPLOAD_BYTES = 10 * 1024 * 1024;
export const ALLOWED_UPLOAD_TYPES: Record<string, string[]> = {
  'application/pdf': ['pdf'],
  'image/png': ['png'],
  'image/jpeg': ['jpg', 'jpeg'],
  'image/webp': ['webp'],
};
