# Phase 5: Email Integration

**Status:** Not started

[← Phase 4](phase-4-customer-portal.md) · [Back to the roadmap](../../README.md#development-roadmap) · [Next: Phase 6 →](phase-6-sla-automation.md)

**Learning goals:** queues and jobs, mailables, webhooks, idempotency, testing with `Mail::fake()` and `Queue::fake()`.

## Steps

### Outgoing email
- [ ] Point the mailer at Mailpit locally (`MAIL_MAILER=smtp`, `MAIL_HOST=mailpit`, `MAIL_PORT=1025`)
- [ ] Run a queue worker on Redis (`QUEUE_CONNECTION=redis`)
- [ ] Notification to the contact when an agent replies (queued)
- [ ] Notification to the assignee or team when a contact replies or a ticket is assigned
- [ ] Set `Message-ID` on outgoing mail and store it with the message
- [ ] Reply-to address with a ticket token (for example `support+<token>@acme.supporthub.test`)

### Incoming email
- [ ] Choose a provider for inbound email (Mailgun or Postmark) and write down why
- [ ] Webhook route outside CSRF protection, with signature verification
- [ ] Respond quickly and process the mail in a queued job
- [ ] Find the organization from the recipient address
- [ ] Threading: find the ticket from the reply token, fall back to `In-Reply-To` / `References`
- [ ] Unknown sender or no matching ticket: create a contact and a new ticket
- [ ] Strip the quoted previous message from replies
- [ ] Store attachments through the same private disk as in phase 3

### Reliability
- [ ] Idempotency: store the provider's message ID with a unique index, so the same mail is never processed twice
- [ ] Ignore auto-replies and bounces (`Auto-Submitted`, `Precedence: bulk`) to prevent mail loops
- [ ] Retries and backoff on the processing job; failed jobs end up in `failed_jobs`

## Done when
- [ ] Test: a reply by email lands on the correct ticket
- [ ] Test: mail from an unknown sender creates a contact and a ticket in the correct organization
- [ ] Test: a webhook with a forged or missing signature is rejected
- [ ] Test: processing the same webhook twice creates only one message
- [ ] Test: auto-replies do not create messages or send mail
- [ ] Test: the expected notifications are queued (`Mail::fake()` / `Notification::fake()`)
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
