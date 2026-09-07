# 0003: Feature #8 Boundary Routing Rules

- **Status:** Accepted
- **Date:** 2026-09-07
- **Owner:** Product Owner (Identity/Account PO), with Compliance/Privacy and Delivery Lead review

## Context

Feature #8 is the sole authoritative container for User Profile Management, but adjacent domains own
fields and behaviours that surface in the profile. Without explicit boundary rules, teams could
route authentication, compliance, operations, audit, or access-control work into the wrong feature
area or omit required cross-references.

This ADR is the single normative routing decision record. The [Alignment
Outcome](../governance/feature-8-user-profile-management/alignment-outcome.md) and [intake
checklist](../governance/feature-8-user-profile-management/intake-checklist.md) reference these
rules rather than maintaining separate copies.

## Decision

Boundary cases are resolved by the following table. Where a row permits Feature #8 involvement,
that involvement is limited to the stated read-only or UI responsibility unless a documented
exception changes this ADR.

| Boundary case | Decision | Rationale | Routing rule |
| --- | --- | --- | --- |
| Login identifiers, credentials, password recovery, MFA, and account state such as locked/disabled | Belongs in Auth/Account Access | These are access-control and authentication controls, not user-managed profile content. | Route to Auth/Account Access. Feature #8 may display only read-only derived account status. |
| Government ID / KYC fields | Belongs in Compliance/Identity | These fields carry legal, verification, and retention obligations outside profile ownership. | Route to Compliance/Identity. If surfaced in profile UI, require joint review. Feature #8 may display only masked/read-only values. |
| Compliance-mandated demographic changes | Joint review | The field/UI change is profile-shaped, while policy, retention, and reporting remain compliance-owned. | Field/UI changes route to Feature #8 under a Compliance owner. Policy, retention, and reporting route to the Compliance feature with a cross-reference to Feature #8. |
| Facility/organisation-assigned attributes | Belongs in Operations/Admin/User Management | Assignment authority sits with operations/admin processes, not self-service profile editing. | Route to Operations/Admin/User Management. Feature #8 displays read-only values. User-editable preferences remain in Feature #8. |
| Audit logging | Belongs in Audit feature | Audit retention and log lifecycle are cross-cutting compliance concerns. | Route to Audit feature. Feature #8 emits standardized profile-change events and does not own audit retention. |
| RBAC/permission assignments | Belongs in Auth/Access Management | Granting and revoking permissions is an access-management control. | Route to Auth/Access Management. Feature #8 is limited to read-only display of assigned roles or permissions. |

## Escalation Path

1. The Identity/Account PO routes the ambiguous request within **2 business days**.
2. If unresolved, a joint review is held with the Product Owner (Identity/Account PO),
   Compliance/Privacy, and the Delivery Lead.
3. If a target date is missed, escalate to the steering group for decision.

## Consequences

- Each boundary case has one unambiguous primary routing rule.
- Joint-review cases preserve domain ownership while keeping profile UI changes inside Feature #8.
- Future changes to routing vocabulary require an ADR update rather than an edit in a downstream
  document.
- The intake checklist and Alignment Outcome must be updated when this ADR changes so that all
  guidance remains consistent.
