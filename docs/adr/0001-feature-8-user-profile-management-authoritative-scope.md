# 0001: Feature #8 is the canonical container for User Profile Management

## TL;DR

Feature #8 is the single authoritative home for user profile management. Profile-related backlog items must link to Feature #8 unless they qualify for the documented exception process, and adjacent domains keep ownership of authentication, access control, and compliance responsibilities.

## Metadata

- Status: Accepted
- Effective date: 2026-09-07
- Owner: Product Owner (Identity/Account)
- Approvers: Engineering Lead (Identity/Account)
- Supersedes: none
- Superseded by: none

## Context

Multiple profile-adjacent backlog items can plausibly be interpreted as "profile-related." Without one canonical container, these items risk creating duplicate domain models, fragmenting ownership across product areas, and producing rework when the same profile data or UI is built more than once. A durable, discoverable decision is needed so backlog groomers route new work consistently.

Adjacent domains remain separate: authentication and session lifecycle stay in Auth #247, and permission or role assignment stays in RBAC #248. Feature #8 may surface only read-only derived status or roles where that profile UI needs them.

## Decision

Feature #8 is the sole authoritative container for all user profile management capabilities.

## Decision Drivers

- A single canonical domain model for user profile data and behaviour.
- Consistent auditability through one owned change boundary.
- Reduced duplication and rework across product areas.
- Clearer ownership and routing for intake and grooming.
- Lower integration risk from adjacent domains that touch profile data.

## In Scope

- Personal details managed by the user.
- Preferences, including notification preferences treated as profile settings.
- Account and profile state shown to the end user.
- New profile fields.
- Profile view and edit UI.
- Requests that create, update, or display the items above.

## Out of Scope

- Authentication and session management.
- RBAC permission or role assignment, except read-only display of assigned roles or permissions.
- Credentials, recovery, and multi-factor authentication management.
- Organisation admin workflows, unless the work is explicitly profile UI.
- Audit retention and compliance policy.

## Alternatives Considered

- **Separate profile feature per product area** — rejected because it re-creates duplicate canonical models and splits governance across teams.
- **Split admin vs self-service profile** — rejected because it fragments ownership of one domain model and its UI, increasing maintenance and routing ambiguity.
- **No canonical container** — rejected because ad-hoc routing produces duplicate models, fragmented ownership, and higher integration and rework risk.
- **Chosen:** one canonical Feature #8 container with a cross-reference rule, keeping adjacent domains in Auth #247 and RBAC #248.

## Consequences

- Future profile requests have one authoritative route and one current-guidance record.
- Duplicate domain models and rework are reduced, and auditability is consistent.
- Adjacent domains retain ownership while Feature #8 exposes only read-only derived context where needed.
- Backlog groomers must apply the governance rule and checklist during intake.

## Governance Rule

Link new profile-related work to Feature #8 as parent or related. A separate primary-domain feature is allowed only with explicit justification, an interface or contract boundary, and a mandatory cross-reference back to Feature #8. Primarily non-profile work that touches profile data or UI may either associate with Feature #8 or carry an explicit dependency or cross-reference to it.

## Profile-Related Checklist

1. Does the request create, update, or display user personal details or preferences?
2. Does the request introduce or change notification preferences as profile settings?
3. Does the request introduce or modify a profile field?
4. Does the request add or change profile view or edit UI?
5. Does the request change account or profile state shown to the end user?
6. Is the request primarily about another domain (for example Auth #247 or RBAC #248) and only touching profile data or UI incidentally?

Answering yes to questions 1–5 routes the request to Feature #8. If the request is primarily another domain, route it through the exception process in the Governance Rule above.

## Links

- [Architecture Decision Records](README.md)
- [Documentation entry point](../README.md)
- Feature #8 (User Profile Management): the backlog feature this decision governs.
- Auth #247: owns authentication, session, credentials, and account-access concerns.
- RBAC #248: owns permission and role assignment, with read-only profile display only.

## Change History

| Date | Version | Change | Author (role) |
| --- | --- | --- | --- |
| 2026-09-07 | 1.0 | Initial decision record draft | Product Owner (Identity/Account) |
| 2026-09-07 | 1.1 | Product and engineering review clarifications | Engineering Lead (Identity/Account) |
