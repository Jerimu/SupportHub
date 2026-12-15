# SupportHub

**A multi-tenant customer support platform built with Laravel.**

> SupportHub is a portfolio and learning project. It demonstrates practical Laravel development with a focus on backend architecture, multi-tenancy, application security and maintainable software design.

SupportHub is a helpdesk platform in the style of a SaaS product. Organizations use it to manage customer support through a central ticketing system. It brings customer conversations, email and support workflows together in one place.

<p align="center">
  <em>Built with Laravel · Livewire · Filament · Flux · MySQL · Redis</em>
</p>

---

## Overview

SupportHub has four levels:

| Level | Who | Where |
|---|---|---|
| **Platform** | The application itself | `supporthub.test`: landing page, registration and login |
| **Organization** | A company that uses SupportHub (the tenant) | Its own subdomain, such as `acme.supporthub.test` |
| **Agents** | Members of an organization who handle tickets | Filament agent panel at `acme.supporthub.test/app` |
| **Customers** | Contacts of an organization who ask for help | Customer portal at `acme.supporthub.test` and by email |

All organizations share one application and one database. Each organization only ever sees its own data.

## Planned Features

- **Multi-tenancy**: many organizations in one application and database, with strict tenant isolation.
- **Organization management**: create organizations, invite members and manage roles.
- **Team management**: group agents into teams and route tickets to them.
- **Ticket management**: create, assign, prioritize, categorize, tag and track support tickets.
- **Conversations**: public replies to customers and internal notes between agents, with attachments and an activity history.
- **Customer portal**: customers submit tickets and follow their requests.
- **Email integration**: incoming email creates tickets or replies, and agents' replies go out by email.
- **SLA management**: response and resolution targets per priority, within business hours.
- **Automation**: rules that handle repetitive support work.
- **REST API**: programmatic access per organization.
- **Reporting**: ticket volumes, response times and team performance.

## Tech Stack

| Technology | Purpose |
|---|---|
| Laravel 13 (PHP 8.4) | Backend framework |
| Laravel Fortify | Authentication, including two-factor authentication and passkeys |
| Filament 5 | Agent panel with built-in multi-tenancy, resources and dashboard widgets |
| Livewire 4 | Dynamic interfaces for the customer portal and account pages |
| Flux 2 | UI components outside the Filament panel |
| MySQL 8.4 | Relational database |
| Redis | Queues, cache and sessions |
| Mailpit | Catching outgoing email locally |
| Laravel Sail | Local Docker environment, with nginx for HTTPS |
| Pest 5 | Automated testing |
| Larastan & Pint | Static analysis and code style |

> Filament 5 is the version that works with Livewire 4. Check the compatible version when you install it.

## Architecture

SupportHub is a **modular monolith**: one Laravel application, organized into clear domains (organizations, tickets, conversations, portal, email, SLA), with no microservices.

### Application layout

| Domain | What runs there |
|---|---|
| `supporthub.test` | Landing page, registering an organization, and login through Fortify |
| `{organization}.supporthub.test/app` | Filament agent panel, with Filament tenancy on `Organization` |
| `{organization}.supporthub.test` | Customer portal, built with Livewire and Flux |

### Multi-tenancy

- An `organizations` table has a unique `slug`, which is also the subdomain.
- Agents are linked through an `organization_user` pivot table with a `role` (`OrganizationRole` enum: `Owner`, `Admin`, `Agent`). A user can belong to several organizations.
- `User` implements Filament's `HasTenants` (`getTenants()` and `canAccessTenant()`). The panel uses `->tenant(Organization::class, slugAttribute: 'slug')` and `->tenantDomain('{tenant:slug}.supporthub.test')`.
- Every record an organization owns has an `organization_id`.
- **Filament only scopes queries inside the panel.** The customer portal, queued jobs, email processing and the API run outside it. A `BelongsToOrganization` trait with a global scope sets and filters `organization_id` there too, and tests prove it.
- The session is shared across subdomains with `SESSION_DOMAIN=.supporthub.test`. Agents log in once through Fortify, with 2FA and passkeys, and the panel uses that login instead of its own login page.

### Customers

Customers are **not** platform users. Each organization has its own `Contact` records, so the same email address can be a contact at two organizations without sharing anything. Contacts use a separate `customer` guard and log in to the portal with a magic link sent by email.

### Authorization

Every model has a policy. The Filament resources, the portal and the API all use the same policies, so a rule lives in one place.

Security and tenant isolation are fundamental design requirements, not features to add later.

## Development Roadmap

Each phase is one reviewable unit of work: its own branch, its own pull request and its own tests. Every phase has a checklist in [`docs/roadmap`](docs/roadmap), with the steps to build and a **Done when** list. A phase is finished only when everything on that list holds.

| Phase | Focus | Status |
|---|---|---|
| [Phase 0: Setup](docs/roadmap/phase-0-setup.md) | Sail, HTTPS, Fortify authentication, Pest | ✅ Done |
| [Phase 1: Organizations & Tenancy](docs/roadmap/phase-1-organizations-tenancy.md) | Organizations, roles, subdomains, Filament agent panel, invitations | Not started |
| [Phase 2: Tickets](docs/roadmap/phase-2-tickets.md) | Teams, ticket resource, statuses, priorities, numbering, categories and tags | Not started |
| [Phase 3: Conversations](docs/roadmap/phase-3-conversations.md) | Replies, internal notes, attachments, activity history | Not started |
| [Phase 4: Customer Portal](docs/roadmap/phase-4-customer-portal.md) | Contacts, magic-link login, Livewire and Flux portal | Not started |
| [Phase 5: Email Integration](docs/roadmap/phase-5-email-integration.md) | Outgoing notifications, inbound webhook, threading, idempotency | Not started |
| [Phase 6: SLA & Automation](docs/roadmap/phase-6-sla-automation.md) | Business hours, SLA tracking, breaches, automation rules | Not started |
| [Phase 7: API & Reporting](docs/roadmap/phase-7-api-reporting.md) | Sanctum API, Filament widgets, performance | Not started |

## Development Workflow

1. Create a branch per phase, such as `phase-1-tenancy`.
2. Build in small commits with tests alongside the code.
3. Before opening a pull request, run:

```bash
./vendor/bin/sail artisan test
./vendor/bin/sail bin pint
./vendor/bin/sail bin phpstan analyse
```

4. Open a pull request and get it reviewed before merging.

## Local Development

The project uses Laravel Sail. nginx in front of the app handles HTTPS with a self-signed certificate.

### Requirements

- Docker
- Git

PHP and Composer do not need to be installed locally.

### Installation

Clone the repository:

```bash
git clone <repository-url>
cd supporthub
```

Install the PHP dependencies through Docker:

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
    laravelsail/php84-composer:latest composer install --ignore-platform-reqs
```

Create your environment file and set at least:

```bash
cp .env.example .env
```

```dotenv
APP_URL=https://supporthub.test
SESSION_DOMAIN=.supporthub.test
SSL_DOMAIN=supporthub.test
SSL_ALT_NAME=DNS:supporthub.test,DNS:*.supporthub.test
```

Start the environment and finish the setup:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

### Domains and HTTPS

Every organization has its own subdomain, so `*.supporthub.test` must point to your machine:

- **Wildcard (recommended):** with dnsmasq, `address=/supporthub.test/127.0.0.1`.
- **Without dnsmasq:** add each subdomain to `/etc/hosts`, for example `127.0.0.1 supporthub.test acme.supporthub.test`.

nginx generates its certificate once, on first start, from `SSL_DOMAIN` and `SSL_ALT_NAME`. If you change these values, remove the `sail-nginx` volume so the certificate is generated again. Import `root-ca.crt` from that volume into your browser to trust it.

HTTPS is enforced by default: HTTP requests are redirected and secure responses get an HSTS header. Only disable it on purpose, with `APP_FORCE_HTTPS=false`.

Outgoing email is caught by Mailpit at `http://localhost:8025` when `MAIL_MAILER=smtp`, `MAIL_HOST=mailpit` and `MAIL_PORT=1025`.

## Testing

Automated tests are a core part of every phase. Particular attention goes to:

- Tenant isolation, both inside the Filament panel and outside it (portal, jobs, email, API)
- Authorization and roles
- Organization membership and invitations
- Ticket access control, including internal notes
- Email processing and reliability

Run the test suite:

```bash
./vendor/bin/sail artisan test
```

## Project Status

SupportHub is under active development as a portfolio and learning project. Development may stop once I consider the project complete.
