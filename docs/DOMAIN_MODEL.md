# Domain Model — Human‑First (Step‑3)

Guiding constraints:

- Append‑only: every entity change creates a new version row or ChangeLog entry.
- Human‑readable fields: avoid opaque enums; store descriptive text.
- Relational and simple: MySQL tables with clear indexes for generation retrieval.

Entities (purpose, key attributes, deliberate exclusions)

1. Family

- Purpose: top-level container for a lineage; owns persons, verifiers, agents, and exports.
- Key attributes: `id`, `family_name` (nullable), `ancestral_village`, `community`, `sub_community`, `default_language`, `created_by`, `created_at`, `is_private`.
- Deliberately NOT stored: aggregated analytics, public discovery flags (always private by default).

2. Person

- Purpose: atomic record representing an individual in the Vanshavali.
- Key attributes: `id`, `family_id`, `full_name_en`, `display_name_local` (optional), `gender` (text), `father_name_text` (text), `generation` (integer), `birth_year` (integer or approximate flag), `birth_year_approx` (boolean), `death_year` (nullable), `status` (Alive/Deceased), `notes` (free text), `gotra` (nullable), `kuldevta` (nullable), `created_by_agent_id`, `created_at`, `version`.
- Deliberately NOT stored: medical/DNA data, social handles, or inferred relationships.

3. Relationship

- Purpose: explicit parent → child links that define lineage continuity (one directional).
- Key attributes: `id`, `family_id`, `parent_person_id`, `child_person_id`, `relationship_type` (text — e.g., biological/adopted if culturally relevant), `created_by_agent_id`, `created_at`, `version`.
- Business rules: enforce `parent_person_id` exists before creating child link; disallow automated creation by AI.
- Deliberately NOT stored: multi‑node inferred ancestors or auto‑generated chains.

4. Event

- Purpose: record culturally relevant events tied to persons (birth, death, marriage, migration, ceremony).
- Key attributes: `id`, `family_id`, `person_id` (nullable for family events), `event_type` (text), `event_date` (nullable; allow approximate), `event_date_approx` (boolean), `location_text`, `notes`, `created_by_agent_id`, `created_at`, `version`.
- Deliberately NOT stored: medical event data, legal documents (scanned docs acceptable as attachments but not parsed automatically).

5. Verifier

- Purpose: family-appointed custodian(s) who validate or approve entries.
- Key attributes: `id`, `family_id`, `user_id` (links to account), `role` (Verifier/Owner), `assigned_at`, `is_active`.
- Deliberately NOT stored: trust score or public endorsement data.

6. Agent

- Purpose: trained intermediary who records lineage during family visits; also tracks who performed the transcription and edits.
- Key attributes: `id`, `user_id`, `display_name`, `region_language_skills` (e.g., Hindi/English), `verified_training_date`, `active`.
- Deliberately NOT stored: unlimited agent metadata; keep minimal PII.

7. ChangeLog / Versioning

- Purpose: global append‑only audit log for all changes and corrections.
- Key attributes: `id`, `entity_type` (Person/Relationship/Event/Family), `entity_id`, `operation` (create/update/correct), `payload` (JSON snapshot of changed data), `changed_by_user_id`, `changed_by_role` (Agent/Verifier/Owner), `change_reason` (text), `created_at`, `version_number`.
- Behavior: updates to Person/Relationship/Event add a new row with incremented `version` and write a ChangeLog entry; no row is ever deleted.

Indexes & retrieval patterns

- Primary retrieval: fetch persons by `family_id` ordered by `generation` then `full_name_en`.
- Index `family_id,generation` on `Person` for fast generation recall.
- Index `parent_person_id` on `Relationship` for fetching children quickly.

Data integrity rules (enforced server-side)

- Parent must exist before adding a child link.
- Generation consistency: when adding child, child's `generation` = parent.generation + 1 (or validated manually when uncertain).
- Unknown/approximate handling: allow `generation` to be null and store `notes` with `unknown` flag; avoid auto-imputing values.

Attachments & binary data

- Store attachments (photos, scanned bahis) separately in object storage or file storage and reference via `attachments` table with `human_readable` captions; do NOT OCR/auto-parse without human review.

Privacy & export

- Family export: assemble current versions + full ChangeLog for portability (JSON/CSV/PDF). Export must be downloadable by `Owner` or `Verifier` only.

Why this model

- Mirrors traditional Vanshavali practice: text-first, human-verified, generation-indexed.
- Append-only and versioned so corrections do not erase history.
- Simple relational model makes future migration and maintenance feasible for 20+ years.
