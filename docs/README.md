# Documentation

This repository is the source of truth for project documentation and governance decisions. When an external tracker or wiki references these documents, it must link back to this repository rather than maintain a divergent copy.

## Contents

- [Architecture Decision Records](adr/README.md)
- [ADR 0001: Feature #8 is the canonical container for User Profile Management](adr/0001-feature-8-user-profile-management-authoritative-scope.md)

## Feature #8 governance

Feature #8 (User Profile Management) is the canonical container for profile capabilities. New profile-related work links to Feature #8 unless it follows the documented exception process in the ADR.

Copy the snippet below into the Feature #8 description or attachments. Replace `<tracker-url-placeholder>` with the real Feature #8 tracker URL after merge.

```text
Feature area: Feature #8 User Profile Management

Summary: Feature #8 is the canonical container for User Profile Management. New profile-related work links to Feature #8 unless a documented exception applies.

Decision record (stable repo-relative path):
docs/adr/0001-feature-8-user-profile-management-authoritative-scope.md

ADR index:
docs/adr/README.md

Governance rule: Link new profile-related work to Feature #8 as parent or related, or create a separate primary-domain feature only with explicit justification, an interface/contract boundary, and a mandatory cross-reference back to Feature #8.

Tracker link placeholder: <replace with real Feature #8 tracker URL after merge>
```
