# Phase 1: Organizations & Tenancy

**Status:** Not started

[← Phase 0](phase-0-setup.md) · [Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 2 →](phase-2-tickets.md)

**Learning goals:** Filament panels and tenancy, many-to-many relationships with pivot data, backed enums, signed URLs, policies.

## Steps

### Local subdomains
- [ ] Set up wildcard DNS for `*.supporthub.test` (dnsmasq) or add test subdomains to `/etc/hosts`
- [ ] Set `SSL_ALT_NAME=DNS:supporthub.test,DNS:*.supporthub.test` and regenerate the certificate (remove the `sail-nginx` volume)
- [ ] Set `SESSION_DOMAIN=.supporthub.test` and check that you stay logged in across subdomains

### Organizations
- [ ] Create the `Organization` model with migration, factory and seeder (`name`, unique `slug`, `logo_path`)
- [ ] Validate slugs: lowercase, letters, numbers and dashes, not reserved (`www`, `app`, `api`, `admin`, `mail`)
- [ ] Create the `OrganizationRole` enum (`Owner`, `Admin`, `Agent`)
- [ ] Create the `organization_user` pivot table with `role` and a unique index on (`organization_id`, `user_id`)
- [ ] Add the `organizations()` / `members()` relationships with the role cast on the pivot
- [ ] Registration creates an organization and makes the user its `Owner` (in one transaction)

### Tenant scoping outside Filament
- [ ] Create the `BelongsToOrganization` trait: `organization()` relationship, sets `organization_id` on create, global scope on the current organization
- [ ] Decide where the "current organization" comes from outside the panel (subdomain middleware, job payload) and document it in the trait

### Filament agent panel
- [ ] Install Filament 5 (check compatibility with Livewire 4 and Laravel 13)
- [ ] Create the agent panel at path `app`
- [ ] Configure `->tenant(Organization::class, slugAttribute: 'slug')` and `->tenantDomain('{tenant:slug}.supporthub.test')`
- [ ] Implement `HasTenants` on `User` (`getTenants()`, `canAccessTenant()`) and `FilamentUser` (`canAccessPanel()`)
- [ ] Use the Fortify login instead of a panel login page, and redirect after login to the user's organization
- [ ] Tenant switcher for users in several organizations
- [ ] Organization settings page: name, slug and logo (only for `Owner` and `Admin`)

### Members & invitations
- [ ] Create the `Invitation` model (email, role, token, `expires_at`, `accepted_at`)
- [ ] `OrganizationPolicy`: who can invite, change roles and remove members
- [ ] Members page in Filament: list members, change role, remove member
- [ ] Send an invitation mail with a signed, expiring URL
- [ ] Accepting an invitation: log in or register, then join the organization
- [ ] An organization always keeps at least one `Owner`

## Done when
- [ ] Test: a user of organization A gets a 403 or 404 on every page and record of organization B
- [ ] Test: typing B's subdomain by hand does not give access
- [ ] Test: the `BelongsToOrganization` scope never returns records of another organization
- [ ] Test: only an `Owner` or `Admin` can invite members and change roles
- [ ] Test: an invitation can be used only once and stops working after it expires
- [ ] Test: the last `Owner` cannot be removed or demoted
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
