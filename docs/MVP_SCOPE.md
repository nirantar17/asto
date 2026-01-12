# Phase‑1 MVP — Digital Vanshavali

Purpose: deliver a small, durable product that preserves generational memory, is elder‑friendly, and enforces cultural trust.

Must‑have features (Phase‑1)

- Family creation: create a private Family record with optional family name, ancestral village, community, gotra, kuldevta.
- Person record: add a person with Full Name (English), Gender, Father’s Name, Generation Level, Birth Year (approx allowed), Status (Alive/Deceased), Notes.
- Parent→child linkage: add child records linked to an existing parent (enforce parent→child only).
- Agent voice entry flow: Agent records details via voice→text (Hindi/English), reviews text, then performs elder oral confirmation before save.
- Generation Recall View: text‑first, scrollable generations list (Gen1 → GenN) with read‑aloud option.
- Verification & roles: Owner, Verifier, Agent, Viewer roles; verifiers can approve entries; all changes recorded.
- Change history & append‑only: every change creates a new version/ChangeLog record; no hard deletes.
- Private-by-default access: invite-based sharing; export/download family data (JSON/CSV/PDF) for offline ownership.
- Basic security & auth: simple account management and role checks (email/password or OTP), input validation, encryption at rest for sensitive metadata.
- Minimal admin tooling: search within family, export, and basic conflict flagging for disputes.

Explicitly excluded from MVP

- No DNA ingestion or matching
- No public discovery or global search
- No social features (feeds, likes, comments)
- No automatic AI lineage generation or relationship inference
- No paid monetization flows enabled (billing disabled)
- No complex graph DB or microservices — relational only
- No advanced analytics or profiling
- Maternal‑lineage advanced features (Phase‑2)
- Large‑scale import tools for historical records (out of scope initially)
- Real‑time collaboration/editing (single agent flows only)

What success looks like (metrics & acceptance)

- Feature completion: All must‑have features implemented, with role checks and history preserved.
- Usability: Elder validation — 5 elders report being able to confirm/recall lineage without confusion in user tests.
- Data quality: 90% of agent entries pass initial verifier check in pilot families.
- Reliability: Server can serve recall pages under low bandwidth (≤ 500KB payload for primary view).
- Longevity: Export works and restores correctly (round‑trip JSON import/export in staging).
- Tests & CI: Unit tests for lineage logic and CI rules validator passing on PRs.

Notes

- Keep UI minimal and text‑first; avoid graph editors except as read‑only derivative views.
- All data stored in English font; UI supports Hindi input via voice and shows Hindi labels/translations.
- Design flows to emphasize elder confirmation and Agent responsibility.
