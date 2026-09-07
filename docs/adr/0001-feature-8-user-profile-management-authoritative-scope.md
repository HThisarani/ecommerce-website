# 0001: Feature #8 User Profile Management Authoritative Scope

- **Status:** Accepted
- **Date:** 2026-09-07
- **Owner:** Product Owner (Identity/Account PO)

## Context

User-profile-related work was being raised across multiple backlogs and feature areas, creating
duplicate and contradictory work items, unclear routing, and delivery rework. A single canonical
container is required so that future profile-related requests are evaluated and routed consistently.

Story 482 TL;DR: Feature #8 is the authoritative container for User Profile Management. Requests
that create, update, or display personal details or preferences, add profile fields, or need profile
UI route to Feature #8 unless a documented exception applies.

### Decision Drivers

- One discoverable authority for profile scope.
- Clear intake and routing for future work items.
- Preservation of compliance and identity boundaries without duplicating their ownership.
- A low-ceremony rule that teams can apply quickly.
- Avoid divergent copies of governance guidance.

### Alternatives Considered

- **Work-item wiki only:** highly discoverable for product teams, but lacks durable version history
  and can drift from the codebase.
- **Repository only with no governance hub:** durable, but less discoverable for non-engineering
  stakeholders.
- **Multiple co-equal scope containers:** preserves domain expertise but re-creates routing ambiguity.
- **Chosen:** repository `docs/` as source of truth, with the wiki allowed to link out and a
  dedicated Feature #8 governance hub.

## Decision

Feature #8 is the sole authoritative container for User Profile Management scope. All profile
scope, intake, boundary, and alignment artifacts live in this repository, and the work-item wiki may
link to them but must not become a divergent copy.

## In Scope

- Personal details managed by the user.
- User-editable preferences.
- Profile view and edit UI.
- Requests that add profile fields.
- Requests that create, update, or display personal details or preferences.
- Requests that need profile UI.
- Profile-change events emitted for downstream consumers such as audit.

## Out of Scope

- Session management.
- RBAC permission assignment, except read-only display of assigned roles or permissions.
- Credentials, recovery, and multi-factor authentication management.
- Administrative workflows that modify profile data on behalf of users without a Feature #8
  association or documented cross-reference.
- Audit retention and the Audit feature itself.
- Compliance policy, retention, and reporting work.

## Cross-reference Rule

Requests that create, update, or display personal details or preferences, add profile fields, or
need profile UI route to Feature #8 unless a documented exception applies.

If a work item belongs primarily to another domain but touches profile data or UI, it must either
be associated with Feature #8 or carry an explicit dependency/cross-reference to Feature #8, as
defined in the [intake checklist](../governance/feature-8-user-profile-management/intake-checklist.md).

## Consequences

- Future profile requests have one canonical route and one current-guidance outcome.
- Domain boundaries remain explicit through the [boundary routing rules](0003-feature-8-boundary-routing-rules.md).
- Teams must update the governance hub when a documented exception is accepted.
- The wiki must remain link-only and cannot be edited into a competing copy of these decisions.
