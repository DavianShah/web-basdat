<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';

/**
 * Login dan logout.
 */
final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $data = ['error' => null, 'title' => 'Login'];
        $this->render('login', $data, true);
    }

    public function login(): void
    {
        if ($this->throttled()) {
            $data = ['error' => 'Terlalu banyak percobaan masuk. Coba lagi dalam beberapa menit.', 'title' => 'Login'];
            $this->render('login', $data, true);
            return;
        }
        $email = $this->post('email');
        $password = $this->post('password');
        if ($email === '' || $password === '' || !Auth::login($email, $password)) {
            $this->recordFailure();
            $remaining = $this->remainingLockSeconds();
            $data = ['error' => $remaining > 0
                ? 'Terlalu banyak percobaan masuk. Coba lagi dalam beberapa menit.'
                : 'Email atau kata sandi salah.', 'title' => 'Login'];
            $this->render('login', $data, true);
            return;
        }
        $this->resetFailures();
        $this->redirect('/dashboard');
    }

    private const MAX_FAILURES = 5;
    private const WINDOW_SECONDS = 600; // 10 menit
    private const LOCK_SECONDS = 180;   // 3 menit

    /** Cek apakah sesi/IP saat ini sedang dikunci karena terlalu sering gagal. */
    private function throttled(): bool
    {
        return $this->remainingLockSeconds() > 0;
    }

    private function remainingLockSeconds(): int
    {
        Auth::start();
        $f = $_SESSION['login_failures'] ?? null;
        if (!is_array($f) || ($f['count'] ?? 0) < self::MAX_FAILURES) {
            return 0;
        }
        $elapsed = time() - (int) ($f['last'] ?? 0);
        if ($elapsed >= self::LOCK_SECONDS) {
            return 0;
        }
        return self::LOCK_SECONDS - $elapsed;
    }

    private function recordFailure(): void
    {
        Auth::start();
        $f = $_SESSION['login_failures'] ?? ['count' => 0, 'first' => time(), 'last' => time()];
        if (!is_array($f)) {
            $f = ['count' => 0, 'first' => time(), 'last' => time()];
        }
        $now = time();
        if (($now - (int) ($f['first'] ?? 0)) > self::WINDOW_SECONDS) {
            $f = ['count' => 0, 'first' => $now, 'last' => $now];
        }
        $f['count'] = (int) $f['count'] + 1;
        $f['last'] = $now;
        $_SESSION['login_failures'] = $f;
    }

    private function resetFailures(): void
    {
        Auth::start();
        unset($_SESSION['login_failures']);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}
