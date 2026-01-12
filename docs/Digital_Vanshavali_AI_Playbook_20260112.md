# Digital Vanshavali — AI Playbook (Preserved Copy: 2026-01-12)

This file is a preserved, timestamped copy of the Playbook extract so your original `Digital_Vanshavali_AI_Playbook.md` remains unchanged.

Source: `Digital_Vanshavali_AI_Playbook.pdf` (stored in repo root)

## Purpose

- Provide a disciplined, culture-first guide for building a long-lived Vanshavali (lineage) system inspired by Bhats, Jagas, and Pandas.

## Core Commitments

- Append-only, versioned records — no hard deletes.
- Human verification: Agent + elder confirmation required for each saved change.
- AI limited to voice-to-text, spell/format, and formatting assistance only — never auto-create or infer lineage.
- Privacy-by-default: family-owned data, invite-only access, no public discovery.
- Text-first UX: generation-indexed textual recall is primary; visual graphs are optional/read-only.
- Low-bandwidth, web-first design; support Hindi + English voice input; stored text in English font.

## Cultural Constraints (high level)

- Avoid Western genealogy assumptions (no DNA, no ancestry percentages, no public trees).
- Store ritual metadata (gotra, kuldevta, local kinship terms) and support approximate years and unknown ancestors.
- Respect elders: agent-led capture, read-back confirmation, and minimal on-screen typing.

## Operational Rules

- Use relational, simple, durable schema (MySQL) optimized for recall and longevity.
- Role model: Owner, Verifier, Agent, Viewer; changes recorded in `ChangeLog` with who/when/why.
- API design: predictable, versioned REST endpoints for create-family, add-person, add-child, fetch-lineage, fetch-history.
- Voice pipeline: Hindi/English input → convert to English text → Agent reviews/edits → Elder confirms → Save.

## Testing & CI

- Repository includes a lightweight rules validator and PHPUnit integration to enforce repo policies and run unit tests on PRs.

## Where to find the original PDF

- File: [Digital_Vanshavali_AI_Playbook.pdf](Digital_Vanshavali_AI_Playbook.pdf)

---

This is a preserved copy created on 2026-01-12 to avoid overwriting existing documentation.
