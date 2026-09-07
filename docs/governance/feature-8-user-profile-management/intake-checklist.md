# Feature #8 Intake Checklist

Use this checklist when a work item creates, updates, or displays user identity/profile fields,
changes profile UI, or is otherwise plausibly profile-related.

## Routing trigger

1. Does the work item create, update, or display personal details or preferences?
2. Does the work item add, rename, or remove a profile field?
3. Does the work item change profile view or edit UI?

If any answer is **Yes**, continue. If all answers are **No**, use normal feature routing.

## Routing choice

Choose exactly one primary home:

- **Belongs in Feature #8** — the work item is primarily about user-managed personal details,
  preferences, profile fields, or profile UI.
- **Belongs in another primary-domain feature** — the work item is primarily auth, compliance,
  operations/admin, audit, or access-control work and only touches profile data or UI incidentally.

For work items that belong primarily elsewhere but touch profile data or UI, one of the following is
mandatory:

- associate the work item with Feature #8, or
- add an explicit dependency/cross-reference to Feature #8.

## Approval

- The approver is the **Product Owner (Identity/Account PO)**.
- The PO must route the request within **2 business days**.
- If routing remains ambiguous, use the escalation path in the
  [boundary routing rules ADR](../../adr/0003-feature-8-boundary-routing-rules.md).

## Guardrails

Before submission, confirm all three:

- **Privacy:** no PII/PHI is pasted into the work item or governance artifacts; use redaction or
  describe data types by category only.
- **RBAC:** permission/role assignment is not being added to Feature #8 unless it is read-only
  display of assigned roles or permissions.
- **Audit:** Feature #8 can emit standardized profile-change events, but audit retention and log
  lifecycle remain owned by the Audit feature.

## Copy/paste work-item snippet

```text
Feature area: Feature #8 User Profile Management (or primary feature with cross-reference)

Summary: [One-line role-based description]

Request type:
- [ ] Create/update/display personal details or preferences
- [ ] Add profile field
- [ ] Change profile UI
- [ ] Other (describe)

Primary home: [Feature #8 / other primary-domain feature]

Feature #8 association or dependency/cross-reference: [Yes / No; include link if applicable]

Boundary case: [Auth/Account Access | Compliance/Identity | Compliance-mandated demographic |
Facility/organisation-assigned attribute | Audit logging | RBAC/permission assignment | None]

PO approver: Product Owner (Identity/Account PO)
SLA: 2 business days
Privacy/RBAC/audit guardrails confirmed: [Yes / No]
Redaction note: Contains no names, email addresses, secrets, or other PII/PHI: [Yes / No]
```

## Final routing rules

The [boundary routing rules ADR](../../adr/0003-feature-8-boundary-routing-rules.md) is the normative
source. The current-guidance [Alignment Outcome](alignment-outcome.md) confirms these rules.

| Boundary case | Routing rule |
| --- | --- |
| Login identifiers, credentials, password recovery, MFA, and account state such as locked/disabled | Route to Auth/Account Access. Feature #8 may display only read-only derived account status. |
| Government ID / KYC fields | Route to Compliance/Identity. If surfaced in profile UI, require joint review. Feature #8 may display only masked/read-only values. |
| Compliance-mandated demographic changes | Field/UI changes route to Feature #8 under a Compliance owner. Policy, retention, and reporting route to the Compliance feature with a cross-reference to Feature #8. |
| Facility/organisation-assigned attributes | Route to Operations/Admin/User Management. Feature #8 displays read-only values. User-editable preferences remain in Feature #8. |
| Audit logging | Route to Audit feature. Feature #8 emits standardized profile-change events and does not own audit retention. |
| RBAC/permission assignments | Route to Auth/Access Management. Feature #8 is limited to read-only display of assigned roles or permissions. |
