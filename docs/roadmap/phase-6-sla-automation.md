# Phase 6: SLA & Automation

**Status:** Not started

[← Phase 5](phase-5-email-integration.md) · [Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 7 →](phase-7-api-reporting.md)

**Learning goals:** the task scheduler, events and listeners, time calculations with Carbon, time travel in tests.

## Steps

### Business hours & SLA policies
- [ ] Business hours and time zone per organization
- [ ] Create the `SlaPolicy` model: priority, first-response target, resolution target (in business minutes)
- [ ] Filament resource for SLA policies
- [ ] A service that adds business minutes to a time, skipping evenings and weekends

### Tracking
- [ ] Store `first_response_due_at`, `resolution_due_at`, `first_responded_at` and `resolved_at` on tickets
- [ ] Set the due dates when a ticket is created or its priority changes
- [ ] Set `first_responded_at` on the first agent reply, `resolved_at` on resolving
- [ ] Decide whether `Pending` pauses the SLA clock and write down why

### Breaches
- [ ] Scheduled job (every minute or five minutes) that finds tickets past their due date
- [ ] Mark the breach once and notify the assignee or team
- [ ] Show SLA status in the ticket table (on track, at risk, breached)

### Automation rules
- [ ] Create the `AutomationRule` model: event, conditions, actions (per organization)
- [ ] Events: ticket created, ticket updated, message received
- [ ] Conditions: category, priority, tag, contact email domain
- [ ] Actions: assign to agent or team, set priority, add tag
- [ ] Rules run through events and listeners (queued)
- [ ] Filament resource to manage rules

## Done when
- [ ] Test: SLA due dates are correct around business hours, evenings and weekends (with time travel)
- [ ] Test: a breach is flagged and notified exactly once
- [ ] Test: rules only act on tickets of their own organization
- [ ] Test: a rule cannot assign to an agent or team of another organization
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
