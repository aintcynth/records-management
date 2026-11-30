import { loginAction } from '@/app/actions/auth';
import SubmitButton from '@/components/SubmitButton';

const ERRORS: Record<string, string> = {
  invalidlogin: 'Invalid username or password.',
  emptyfields: 'Please enter username and password.',
  unauthorized: 'Please login to continue.',
  server: 'Server error. Please try again.',
};

export default async function LoginPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const { error } = await searchParams;
  return (
    <div className="login-wrap">
      <div className="loginbox">
        <h1>Documents Tracking System</h1>
        <p className="sub">TESDA Cagayan Provincial Office - Region II</p>
        <form action={loginAction}>
          <div className="field">
            <label htmlFor="username">Username</label>
            <input id="username" name="username" type="text" autoComplete="username" required autoFocus />
          </div>
          <div className="field">
            <label htmlFor="password">Password</label>
            <input id="password" name="password" type="password" autoComplete="current-password" required />
          </div>
          {error && <div className="err">{ERRORS[error] ?? 'Login failed.'}</div>}
          <SubmitButton pendingText="Signing in…">Login</SubmitButton>
        </form>
        <p className="muted" style={{ textAlign: 'center', fontSize: 12, marginTop: 18 }}>
          © TESDA Cagayan Provincial Office - Region II
        </p>
      </div>
    </div>
  );
}
