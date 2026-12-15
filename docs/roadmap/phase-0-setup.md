# Phase 0: Setup

**Status:** ✅ Done

[← Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 1 →](phase-1-organizations-tenancy.md)

## Steps

### Environment
- [x] Install Laravel 13 with the Livewire starter kit
- [x] Set up Laravel Sail (MySQL, Redis, Mailpit)
- [x] Add nginx in front of the app with a self-signed certificate for local HTTPS
- [x] Configure the test database connection

### Authentication
- [x] Registration and login with Fortify
- [x] Email verification and password reset
- [x] Two-factor authentication
- [x] Passkeys
- [x] Account settings (profile, password, appearance)

### Security
- [x] Enforce HTTPS by default with `APP_FORCE_HTTPS`
- [x] Redirect HTTP to HTTPS (301 for GET/HEAD, 308 for other methods)
- [x] Add an HSTS header to secure responses
- [x] Trust proxies on private network ranges so nginx's `X-Forwarded-Proto` is accepted

### Tooling
- [x] Pest 5 test suite
- [x] Pint for code style
- [x] Larastan for static analysis
- [x] README with project overview and roadmap
