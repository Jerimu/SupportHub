# Phase 7: API & Reporting

**Status:** Not started

[← Phase 6](phase-6-sla-automation.md) · [Back to the roadmap](../../README.md#development-roadmap)

**Learning goals:** API design and versioning, token abilities, Filament widgets, query optimization.

## Steps

### API
- [ ] Agree on adding Laravel Sanctum as a dependency, then install it
- [ ] API tokens belong to an organization, with abilities (for example `tickets:read`, `tickets:write`)
- [ ] Filament page where an `Owner` or `Admin` creates and revokes tokens (token shown only once)
- [ ] Routes under `/api/v1`
- [ ] Endpoints: tickets (list, show, create, update), messages (list, create), contacts (list, show)
- [ ] API Resources for every response, never raw models
- [ ] Pagination and filters on list endpoints
- [ ] Validation with Form Requests and consistent JSON errors
- [ ] Rate limiting per token

### Reporting
- [ ] Filament dashboard widget: tickets created and resolved per day
- [ ] Widget: average first-response and resolution time
- [ ] Widget: open tickets per team and per agent
- [ ] Widget: SLA breaches over time
- [ ] Filter widgets by period
- [ ] Cache expensive report queries

### Performance
- [ ] Enable `Model::preventLazyLoading()` outside production and fix every N+1 query
- [ ] Check slow queries and add missing indexes
- [ ] Eager load relationships in Filament tables and API resources

## Done when
- [ ] Test: an API token never gives access to another organization's data
- [ ] Test: a token without the right ability gets a 403
- [ ] Test: a revoked token gets a 401
- [ ] Test: rate limiting returns a 429
- [ ] Test: the main pages and endpoints run without lazy loading violations
- [ ] Pint, Larastan and the full test suite pass
- [ ] Pull request opened and reviewed
