# Phase 4: Customer Portal

**Status:** Not started

[← Phase 3](phase-3-conversations.md) · [Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 5 →](phase-5-email-integration.md)

**Learning goals:** multiple guards, Livewire 4 components, validation, rate limiting.

## Steps

### Contacts
- [ ] Create the `Contact` model (uses `BelongsToOrganization`) with migration and factory: `name`, `email`
- [ ] Unique index on (`organization_id`, `email`)
- [ ] Add `contact_id` to tickets and allow a contact as author of a `TicketMessage`
- [ ] Contacts list in Filament for agents

### Customer guard & login
- [ ] Add a `customer` guard and a `contacts` provider in `config/auth.php`
- [ ] Portal routes on `{organization}.supporthub.test` with middleware that resolves the organization from the subdomain
- [ ] Magic-link login: enter email → mail with a signed, single-use link → logged in on the `customer` guard
- [ ] Rate limit login link requests per email and per IP
- [ ] Do not reveal whether an email address exists (same response for every request)
- [ ] Logout

### Portal pages (Livewire + Flux)
- [ ] Portal layout with the organization's name and logo
- [ ] Submit a ticket: subject, message, attachments
- [ ] My tickets: list with status, sorted on last activity
- [ ] Ticket detail: conversation without internal notes, reply form
- [ ] Contacts can only reply and see their own tickets, not change status or priority

## Done when
- [ ] Test: a contact only sees their own tickets within their own organization
- [ ] Test: a contact of organization A gets no access on organization B's subdomain, even with the same email address
- [ ] Test: internal notes and their attachments are not visible anywhere in the portal
- [ ] Test: a login link works once and stops working after it expires
- [ ] Test: login link requests are rate limited
- [ ] Test: an agent session does not give access to the portal as a contact, and the other way around
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
