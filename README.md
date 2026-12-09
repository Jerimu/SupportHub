# SupportHub

**A multi-tenant customer support platform built with Laravel.**

>SupportHub is a portfolio project built to demonstrate practical Laravel development skills, focusing on backend architecture, multi-tenancy, application security, and maintainable software design.

SupportHub is a SaaS helpdesk platform designed to for organizations to manage customer support through a centralized ticketing system. It aims to bring customer conversations, email communication, and support workflows together in one place.

The project is being developed with a strong focus on backend architecture, tenant isolation, maintainability, and security.

<p align="center">
  <em>Built with Laravel · Livewire · MySQL · Redis</em>
</p>

---

## Overview

SupportHub is designed for educational purposes only.

Each organization gets its own isolated workspace, allowing multiple organizations to use the same platform while keeping their data separated.

The platform will support both internal support teams and external customers, with email and a customer portal as the primary communication channels.

## Planned Features

- **Multi-tenancy** — Multiple organizations using a shared application and database with strict tenant isolation.
- **Organization management** — Create organizations, invite members, and manage roles and permissions.
- **Ticket management** — Create, assign, prioritize, categorize, and track support tickets.
- **Email integration** — Create tickets from incoming emails and continue conversations through email.
- **Customer portal** — Allow customers to submit tickets and follow their support requests.
- **Internal notes** — Enable private communication between support agents.
- **Team management** — Organize agents into teams and assign tickets accordingly.
- **SLA management** — Define response and resolution targets.
- **Automation** — Automate repetitive support workflows.
- **REST API** — Provide programmatic access to support functionality.
- **Reporting** — Gain insight into ticket volumes, response times, and team performance.

## Tech Stack

| Technology | Purpose |
|---|---|
| Laravel | Backend framework |
| Livewire | Dynamic interfaces |
| Flux | UI components |
| MySQL | Relational database |
| Redis | Queues and caching |
| Laravel Sail | Local development environment |
| PHPUnit | Automated testing |

## Architecture

SupportHub follows a **modular monolith architecture**.

Rather than introducing unnecessary microservices, the application keeps its functionality within a single Laravel application, organized into clear domains and responsibilities.

Multi-tenancy uses a shared database with organization-level data isolation.

Tenant-owned records are associated with an `organization_id`, and access is controlled through explicit tenant context, authorization policies, and automated tests.

Security and tenant isolation are fundamental design requirements, not features to be added later.

## Development Roadmap

The project is being developed incrementally.

- [ ] **Phase 1 — Foundation & Multi-tenancy**
  - Authentication
  - Organization registration
  - Organization memberships and roles
  - Tenant context and isolation
  - Organization management

- [ ] **Phase 2 — Ticket Management**
  - Ticket creation and management
  - Priorities and statuses
  - Categories and tags
  - Assignment to agents and teams

- [ ] **Phase 3 — Conversations**
  - Ticket conversations
  - Internal notes
  - Attachments
  - Activity history

- [ ] **Phase 4 — Customer Portal**
  - Customer authentication
  - Ticket submission
  - Customer ticket overview
  - Conversation history

- [ ] **Phase 5 — Email Integration**
  - Incoming email processing
  - Email-to-ticket functionality
  - Email conversation threading
  - Outgoing email notifications

- [ ] **Phase 6 — Automation & SLA**
  - SLA policies
  - Automated workflows
  - Notifications
  - Response time tracking

- [ ] **Phase 7 — API & Reporting**
  - REST API
  - Reporting dashboard
  - Performance optimization
  - Additional automated tests

## Local Development

The project uses Laravel Sail for its local development environment.

### Requirements

- Docker
- Git
- Composer

### Installation

Clone the repository:

```bash
git clone <repository-url>
cd supporthub
```

Install dependencies:

```bash
composer install
```

Create your environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
./vendor/bin/sail artisan key:generate
```

Start the development environment:

```bash
./vendor/bin/sail up -d
```

Run database migrations:

```bash
./vendor/bin/sail artisan migrate
```

The application can then be accessed through the local development URL configured for Sail.

## Testing

Automated tests are an important part of the development process.

Particular attention is given to:

- Tenant data isolation
- Authorization and permissions
- Organization membership
- Ticket access control
- Email processing and reliability

Run the test suite:

```bash
./vendor/bin/sail artisan test
```

## Project Status

<em>SupportHub is currently under active development. But is only made for educational purposes. So keep in mind that the project could stop recieving updates in the feature when i think it is finished.</em>
