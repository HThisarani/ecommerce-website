# 0002: Governance Artifact Location

- **Status:** Accepted
- **Date:** 2026-09-07
- **Owner:** Delivery Lead

## Context

Feature #8 governance artifacts needed a durable, discoverable, and access-controlled home. The
available options were the project repository, the work-item wiki, or both. The repository provides
version history and review controls, while the wiki is easier for product stakeholders to discover.

## Decision

Governance artifacts live in this repository under `docs/adr/` and
`docs/governance/feature-8-user-profile-management/`. The repository is the source of truth; the
wiki may link out to these artifacts but must not become a divergent copy.

## Consequences

- Decisions are versioned with the codebase and auditable through repository history.
- Relative links remain stable and can be verified with repository tooling.
- Non-engineering stakeholders must follow links from the wiki instead of maintaining wiki copies.
- Any future relocation must update `docs/README.md`, the ADR index, and the Feature #8 governance
  hub in the same change.
