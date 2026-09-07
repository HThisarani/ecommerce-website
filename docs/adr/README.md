# Architecture Decision Records

This index lists the Architecture Decision Records (ADRs) currently accepted in this repository.

| Number | Title | Status | Date |
| --- | --- | --- | --- |
| 0001 | [Feature #8 is the canonical container for User Profile Management](0001-feature-8-user-profile-management-authoritative-scope.md) | Accepted | 2026-09-07 |

## Naming convention

ADR files use `NNNN-kebab-title.md`, where `NNNN` is a zero-padded sequential number. Continue the existing sequence when adding a new record.

## Status vocabulary

- **Proposed** — drafted and awaiting review.
- **Accepted** — approved and currently in force.
- **Superseded** — replaced by a later decision; link the replacement via the `Superseded by` field.
- **Rejected** — considered and declined; the record remains for context.

## Manual QA checklist

Before publishing or amending an ADR, confirm:

- All relative links resolve from their source file.
- The record has a TL;DR section.
- The profile-related checklist has no more than seven bullets.
- Headings are ordered and descriptive.
- Links are descriptive rather than bare URLs.
- The record contains no PII, PHI, or secrets.

See the [documentation entry point](../README.md) for the repository source-of-truth guidance.
