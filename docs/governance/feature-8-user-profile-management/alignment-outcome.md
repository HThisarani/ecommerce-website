# Feature #8 Alignment Outcome

## Version

- **Version:** 1.0
- **Date:** 2026-09-07
- **Status:** Approved with Conditions
- **Current guidance:** Yes — this is the single current-guidance Alignment Outcome
- **Reviewer roles:** Product Owner (Identity/Account PO), Delivery Lead, Compliance/Privacy Lead

## Summary

Stakeholders confirmed that Feature #8 is the sole authoritative container for User Profile
Management. The review resolved boundary cases for authentication, compliance, operations/admin,
audit, and RBAC, and adopted the [intake checklist](intake-checklist.md) as the operational routing
entry point.

The outcome is **Approved with Conditions**. The single condition is asynchronous Operations/Admin
acknowledgement by 2026-09-07 17:00 UTC, owned by the Delivery Lead.

## Sign-off

| Role | Sign-off | Status |
| --- | --- | --- |
| Product (Identity/Account PO) | Acknowledged | Approved |
| Delivery Lead | Acknowledged | Approved |
| Compliance/Privacy | Acknowledged | Approved |
| Operations/Admin | Pending asynchronous acknowledgement | Pending |

## Boundary-case decision log

The [boundary routing rules ADR](../../adr/0003-feature-8-boundary-routing-rules.md) is the normative
source. The decision log below mirrors it for the alignment record.

| Boundary case | Decision | Rationale | Routing rule |
| --- | --- | --- | --- |
| Login identifiers, credentials, password recovery, MFA, and account state such as locked/disabled | Belongs in Auth/Account Access | These are access-control and authentication controls, not user-managed profile content. | Route to Auth/Account Access. Feature #8 may display only read-only derived account status. |
| Government ID / KYC fields | Belongs in Compliance/Identity | These fields carry legal, verification, and retention obligations outside profile ownership. | Route to Compliance/Identity. If surfaced in profile UI, require joint review. Feature #8 may display only masked/read-only values. |
| Compliance-mandated demographic changes | Joint review | The field/UI change is profile-shaped, while policy, retention, and reporting remain compliance-owned. | Field/UI changes route to Feature #8 under a Compliance owner. Policy, retention, and reporting route to the Compliance feature with a cross-reference to Feature #8. |
| Facility/organisation-assigned attributes | Belongs in Operations/Admin/User Management | Assignment authority sits with operations/admin processes, not self-service profile editing. | Route to Operations/Admin/User Management. Feature #8 displays read-only values. User-editable preferences remain in Feature #8. |
| Audit logging | Belongs in Audit feature | Audit retention and log lifecycle are cross-cutting compliance concerns. | Route to Audit feature. Feature #8 emits standardized profile-change events and does not own audit retention. |
| RBAC/permission assignments | Belongs in Auth/Access Management | Granting and revoking permissions is an access-management control. | Route to Auth/Access Management. Feature #8 is limited to read-only display of assigned roles or permissions. |

## Escalation path

1. The Identity/Account PO routes the ambiguous request within **2 business days**.
2. If unresolved, a joint review is held with the Product Owner (Identity/Account PO),
   Compliance/Privacy, and the Delivery Lead.
3. If a target date is missed, escalate to the steering group for decision.

## Objections and mitigations

| Objection | Mitigation | Owner | Target date |
| --- | --- | --- | --- |
| None outstanding | Confirmed during the alignment session | Product Owner (Identity/Account PO) | 2026-09-04 |
| Operations/Admin absent from session | Asynchronous review and sign-off requested | Delivery Lead | 2026-09-07 17:00 UTC |

## Next steps

- Delivery Lead obtains Operations/Admin asynchronous acknowledgement by the recorded target date.
- Feature #8 intake now uses the [intake checklist](intake-checklist.md) and these final rules.
- The work-item wiki may link to this outcome but must not maintain a divergent copy.
- If the asynchronous target is missed, invoke the steering-group escalation step.

## References

- [ADR 0001: authoritative scope](../../adr/0001-feature-8-user-profile-management-authoritative-scope.md)
- [ADR 0003: boundary routing rules](../../adr/0003-feature-8-boundary-routing-rules.md)
- [Intake checklist](intake-checklist.md)
- [Alignment session minutes](alignment-session-minutes.md)

## Wiki-publication snippet

```text
Feature #8 is the sole authoritative container for User Profile Management. The current Alignment
Outcome is Approved with Conditions, with Operations/Admin asynchronous sign-off pending. Boundary
routing rules are maintained in the repository and linked below; the wiki links out and does not
copy them.

- Alignment Outcome: docs/governance/feature-8-user-profile-management/alignment-outcome.md
- Boundary routing rules: docs/adr/0003-feature-8-boundary-routing-rules.md
- Intake checklist: docs/governance/feature-8-user-profile-management/intake-checklist.md
```
