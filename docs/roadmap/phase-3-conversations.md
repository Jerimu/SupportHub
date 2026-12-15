# Phase 3: Conversations

**Status:** Not started

[← Phase 2](phase-2-tickets.md) · [Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 4 →](phase-4-customer-portal.md)

**Learning goals:** relation managers, custom Filament actions, file storage and authorized downloads, model events.

## Steps

### Messages
- [ ] Create the `MessageType` enum (`Reply`, `InternalNote`)
- [ ] Create the `TicketMessage` model with migration and factory: `ticket_id`, `organization_id`, `type`, `body`, author (agent or, later, contact)
- [ ] Decide how to store the author (polymorphic relation or two nullable columns) and write the reason down
- [ ] `TicketMessagePolicy`

### Conversation view in Filament
- [ ] Show the conversation on the ticket view page (relation manager or infolist)
- [ ] Visually separate internal notes from replies
- [ ] Action "Reply" and action "Add internal note"
- [ ] Replying can change the status at the same time (for example to `Pending`)

### Attachments
- [ ] Configure a private disk (not reachable through `public/`)
- [ ] Create the `Attachment` model: `ticket_message_id`, `organization_id`, `path`, `original_name`, `mime_type`, `size`
- [ ] Store files under a per-organization path, with a generated file name
- [ ] Validate file type and size
- [ ] Download through an authorized route (policy check), never through a direct URL

### Activity history
- [ ] Create the `TicketActivity` model: `ticket_id`, `organization_id`, causer, `type`, old and new values
- [ ] Record status changes, priority changes, assignments and new messages (model events or observers)
- [ ] Show the activity in a timeline on the ticket

## Done when
- [ ] Test: internal notes are never included in data meant for customers
- [ ] Test: an attachment cannot be downloaded by another organization, even with the correct path
- [ ] Test: disallowed file types and oversized files are rejected
- [ ] Test: changing status or assignee records an activity
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
