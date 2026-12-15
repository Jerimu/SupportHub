# Phase 2: Tickets

**Status:** Not started

[← Phase 1](phase-1-organizations-tenancy.md) · [Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 3 →](phase-3-conversations.md)

**Learning goals:** Filament resources, forms, tables and filters; enums in the UI; database constraints and transactions.

## Steps

### Teams
- [ ] Create the `Team` model (uses `BelongsToOrganization`) with migration and factory
- [ ] Create the `team_user` pivot table
- [ ] `TeamPolicy`: only `Owner` and `Admin` manage teams
- [ ] `TeamResource` in Filament: create teams and add members of the same organization

### Ticket basics
- [ ] Create the `TicketStatus` enum (for example `Open`, `Pending`, `Resolved`, `Closed`) implementing `HasLabel` and `HasColor`
- [ ] Create the `TicketPriority` enum (`Low`, `Normal`, `High`, `Urgent`) implementing `HasLabel` and `HasColor`
- [ ] Create the `Ticket` model with migration and factory: `organization_id`, `number`, `subject`, `status`, `priority`, `assignee_id`, `team_id`, timestamps
- [ ] Add indexes for the columns you filter on (`organization_id` + `status`, `assignee_id`)
- [ ] `TicketPolicy` per role

### Ticket numbers
- [ ] Add a ticket prefix to organizations (for example `ACME`)
- [ ] Generate a number per organization (`ACME-1042`) inside a transaction with a lock
- [ ] Add a unique index on (`organization_id`, `number`)

### Categories & tags
- [ ] Create the `Category` model (per organization) and a `category_id` on tickets
- [ ] Create the `Tag` model (per organization) and a `taggables` or `tag_ticket` pivot
- [ ] Filament resources for categories and tags

### TicketResource in Filament
- [ ] List page: columns for number, subject, status, priority, assignee, team, created date
- [ ] Filters: status, priority, assignee, team, category, tag
- [ ] Search on number and subject; saved sorting
- [ ] Create and edit form
- [ ] View page
- [ ] Assigning: the select only shows agents and teams of the current organization
- [ ] Quick actions: assign to me, change status

## Done when
- [ ] Test: policy tests for each role (`Owner`, `Admin`, `Agent`)
- [ ] Test: ticket numbers are counted per organization and do not collide
- [ ] Test: a ticket cannot be assigned to an agent or team of another organization (also when the form data is manipulated)
- [ ] Test: categories and tags of another organization cannot be attached
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
