# Feature #8 Alignment Review Pack

## Purpose

This pack supports the time-boxed stakeholder alignment review for Story 484. Its purpose is to
socialize and confirm that Feature #8 is the sole authoritative container for User Profile
Management, and to record boundary-case decisions and intake routing without implementing any
product changes.

- **Session timebox:** 90 minutes
- **Source of truth:** this repository
- **Primary deliverables:** structured decision log and a single Alignment Outcome

## References

- [Canonical scope decision: ADR 0001](../../adr/0001-feature-8-user-profile-management-authoritative-scope.md)
- [Intake checklist](intake-checklist.md)
- [Boundary routing rules: ADR 0003](../../adr/0003-feature-8-boundary-routing-rules.md)

## Agenda

1. **Recap the canonical decision** — confirm Feature #8 as the authoritative scope container.
2. **Walk the intake workflow** — review the routing trigger, primary-home choice, mandatory
   Feature #8 association or dependency/cross-reference, PO approver SLA, and guardrails.
3. **Decide boundary cases** — resolve each prompt below into a decision, rationale, routing rule,
   escalation, owner, and status.
4. **Request acknowledgement** — capture explicit acknowledgement or an objection with rationale.
5. **Capture objections and actions** — assign an owner and target date to every open item.

## Boundary-case prompts

- Government ID / KYC fields: where do collection, verification, and display belong?
- Account state and authentication attributes (locked/disabled, MFA) versus profile fields.
- Compliance-mandated demographic changes: field/UI ownership versus policy/retention/reporting.
- Facility/organisation-assigned attributes versus user-editable preferences.
- Audit logging: profile-change events versus audit retention and lifecycle.

## Decision-table template

| Case | Decision | Rationale | Routing rule | Escalation | Owner | Status |
| --- | --- | --- | --- | --- | --- | --- |
| Government ID / KYC fields | | | | | | |
| Account state / authentication attributes | | | | | | |
| Compliance-mandated demographic changes | | | | | | |
| Facility/organisation-assigned attributes vs user-editable preferences | | | | | | |
| Audit logging | | | | | | |

## PII/PHI confirmation

This pack is intended to be shared internally. It contains role identifiers only and no personal
names, email addresses, secrets, or other PII/PHI.
