const OK: Record<string, string> = {
  saved: 'Record saved successfully.',
  routed: 'Document routed successfully.',
  uploaded: 'File uploaded successfully.',
  created: 'User account created.',
  updated: 'User updated.',
  deleted: 'User deleted.',
};

const ERR: Record<string, string> = {
  inserterror: 'Something went wrong. Please try again.',
  emptyfields: 'Please fill out all required fields.',
  emptydate: 'Date of deadline is not set.',
  invalid: 'Invalid request.',
  forbidden: 'You do not have permission to open that page.',
  usertaken: 'That username is already taken.',
  shortpassword: 'Password must be at least 8 characters.',
  pwdmismatch: 'Passwords do not match.',
  selfdelete: 'You cannot delete your own account.',
  selfdemote: 'You cannot lower your own access level.',
  server: 'Server error. Please try again.',
  notfound: 'Record not found.',
};

export default function Flash({ msg, error }: { msg?: string; error?: string }) {
  if (error) return <div className="alert alert-err">⚠ {ERR[error] ?? 'Something went wrong.'}</div>;
  if (msg && OK[msg]) return <div className="alert alert-ok">✔ {OK[msg]}</div>;
  return null;
}
