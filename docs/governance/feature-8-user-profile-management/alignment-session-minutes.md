# Feature #8 Alignment Session Minutes

## Session information

- **Date/time:** 2026-09-04 10:00-11:30 UTC
- **Facilitator:** Delivery Lead
- **Agenda:** recap canonical decision, walk intake workflow, decide boundary cases, request
  acknowledgement, capture objections and actions
- **References:** [review pack](alignment-review-pack.md),
  [ADR 0001](../../adr/0001-feature-8-user-profile-management-authoritative-scope.md),
  [ADR 0003](../../adr/0003-feature-8-boundary-routing-rules.md)

## Attendance

| Role | Attendance | Notes |
| --- | --- | --- |
| Product (Identity/Account PO) | Present | Acknowledged in session |
| Delivery Lead | Present | Facilitator |
| Compliance/Privacy | Present | Acknowledged in session |
| Operations/Admin | Absent | Asynchronous follow-up required |

## Asynchronous follow-up

Operations/Admin was absent. The asynchronous follow-up plan:

- **Owner:** Delivery Lead
- **Target:** 2026-09-07 17:00 UTC
- **Action:** obtain Operations/Admin acknowledgement of the Alignment Outcome and record the
  updated sign-off state in this governance set.

## Decisions

| Boundary case | Decision | Rationale | Routing rule |
| --- | --- | --- | --- |
| Login identifiers, credentials, password recovery, MFA, and account state such as locked/disabled | Belongs in Auth/Account Access | These are access-control and authentication controls, not user-managed profile content. | Route to Auth/Account Access. Feature #8 may display only read-only derived account status. |
| Government ID / KYC fields | Belongs in Compliance/Identity | These fields carry legal, verification, and retention obligations outside profile ownership. | Route to Compliance/Identity. If surfaced in profile UI, require joint review. Feature #8 may display only masked/read-only values. |
| Compliance-mandated demographic changes | Joint review | The field/UI change is profile-shaped, while policy, retention, and reporting remain compliance-owned. | Field/UI changes route to Feature #8 under a Compliance owner. Policy, retention, and reporting route to the Compliance feature with a cross-reference to Feature #8. |
| Facility/organisation-assigned attributes | Belongs in Operations/Admin/User Management | Assignment authority sits with operations/admin processes, not self-service profile editing. | Route to Operations/Admin/User Management. Feature #8 displays read-only values. User-editable preferences remain in Feature #8. |
| Audit logging | Belongs in Audit feature | Audit retention and log lifecycle are cross-cutting compliance concerns. | Route to Audit feature. Feature #8 emits standardized profile-change events and does not own audit retention. |
| RBAC/permission assignments | Belongs in Auth/Access Management | Granting and revoking permissions is an access-management control. | Route to Auth/Access Management. Feature #8 is limited to read-only display of assigned roles or permissions. |

## Acknowledgement / sign-off

| Role | Sign-off | Status |
| --- | --- | --- |
| Product (Identity/Account PO) | Acknowledged | Approved |
| Delivery Lead | Acknowledged | Approved |
| Compliance/Privacy | Acknowledged | Approved |
| Operations/Admin | Pending asynchronous acknowledgement | Pending |

## Objections / actions

| Objection / action | Owner | Target date |
| --- | --- | --- |
| No outstanding objections raised | Product Owner (Identity/Account PO) | 2026-09-04 |
| Obtain Operations/Admin asynchronous acknowledgement | Delivery Lead | 2026-09-07 17:00 UTC |
| Publish the Alignment Outcome and update cross-references | Delivery Lead | 2026-09-07 |

## Current status

**Approved with Conditions**

The single condition is Operations/Admin asynchronous sign-off by the target date of
2026-09-07 17:00 UTC.
