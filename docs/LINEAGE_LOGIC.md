# Lineage Logic — Continuity, Validation & Dispute Handling (Step‑5)

Purpose
- Define precise, human-first rules that keep lineage continuity intact and prevent broken family chains.
- Aligns with traditional Vanshavali practice: explicit parent→child links, generation numbering, tolerance for unknown/approximate data, and human verification.

Core principles
- Parent→child only: all lineage links are explicit and directional (parent -> child). No inferred ancestors.
- Generation arithmetic: child's generation = parent.generation + 1 when parent generation is known.
- Append-only corrections: every correction is a new version; history preserved in `change_log`.
- Human confirmation: Agents capture; Elders/Verifiers confirm before persisting authoritative versions.

1) Generation numbering (rules)
- Canonical rule: generation is an integer where lower numbers indicate earlier generations (e.g., 1 = root ancestor). When adding a child to a parent with generation G, default child.generation = G + 1.
- Unknown parent generation: if parent.generation is null, child.generation may remain null and flagged `generation_unknown=true` until manually reconciled.
- Reconciliation: Agents/Verifiers may set generation numbers during verification; every manual change creates a new version and `change_log` entry with reason.
- Enforcement: server-side validation enforces generation arithmetic when both parent and child generations are provided.

2) Parent → child enforcement (transactional flow)
- Flow (API / server)
  1. Verify `parent_person_id` exists and belongs to same `family_id`.
  2. Compute expected child generation = parent.generation + 1 (if parent.generation not null).
  3. Begin DB transaction.
  4. Create `persons` identity row (if new) and insert `person_versions` with version N.
  5. Create `relationships` identity + `relationship_versions` linking parent→child.
  6. Insert `change_log` entries for both person and relationship.
  7. Commit transaction.
- Reject operations that would create cross‑family links or missing parent references.
- Do NOT auto-create parent records; if a referenced parent is missing, require explicit Agent action to add a placeholder (see unknown ancestors below).

3) Handling unknown ancestors
- Represent unknown ancestors explicitly: create a `Person` placeholder with `full_name_en = 'Unknown'` (or `unknown_name_reason` field) and `generation` set when known.
- Placeholder attributes:
  - `notes` explains uncertainty (e.g., "Elder says 'yaad nahi' for father's name").
  - `is_placeholder` flag used to differentiate these records in UI and exports.
- Workflow: Agent records "unknown" during visit; elder confirms placeholder status. Verifier later resolves by adding a corrected version (new `person_versions`) with true data.
- Never implicitly delete placeholders; they are corrected by creating new versions with real data.

4) Handling approximate years and dates
- Store dates as either precise (`YYYY-MM-DD`) or approximate (`year` + `approximate_flag`).
- Fields:
  - `event_date` (DATE, nullable)
  - `event_date_approx` (boolean)
  - `birth_year` (SMALLINT), `birth_year_approx` (boolean)
- UI & API:
  - Allow inputs like "c. 1950" or "1950s"; Agent marks `birth_year_approx = true` and stores numeric year as best estimate (1950).
  - Capture free-text `notes` describing the approximation source ("said 'around 1950'").
- Querying: when sorting generations by approximate years, prefer generation index over year; years are only secondary hints.

5) Preventing broken lineage chains
- Referential integrity: use server-side checks (and DB FK where appropriate) to ensure parent and child are in same family and parent exists.
- Versioned link creation: relationships are only considered active when `relationship_versions` highest version exists; application uses `*_current` views (or app logic) to show latest versions.
- Consistency checks (periodic & on-write): run background validators that detect:
  - orphaned children (child with parent_person_id that has no current parent link)
  - generation gaps (child.generation not equal parent.generation+1 when both provided)
  - cross-family relationships
- Automated alerts: flag inconsistencies to Verifiers with `change_log` entries and `dispute_flag` for human review.

6) Dispute & correction workflow
- When two elders disagree, record both versions as separate `person_versions` entries with `change_reason` notes and `dispute_flag=true` in `change_log`.
- Verifier resolution: verifiers can add `resolution_note` entries and create a new authoritative version; do NOT delete previous disputed versions.
- UI: show both competing versions with provenance (who, when, agent note) and a single `current` indicator set by the Owner/Verifier.

7) API-level validation rules (examples)
- POST /families/{id}/persons (add person)
  - Validate `family_id` exists and caller has Agent role.
  - If `parent_id` provided: ensure parent exists in family; compute and validate generation.
  - Persist `persons` + `person_versions` + `change_log` in a transaction.
- POST /families/{id}/relationships (add child)
  - Validate parent & child existence and family membership.
  - Reject if caller role lacks Agent or Verifier permissions.

8) Minimal server-side pseudo-code for add-child

function addChild(familyId, parentId, personData, agentId) {
  parent = loadPerson(parentId)
  if (!parent || parent.family_id != familyId) throw Error('Invalid parent')
  expectedGen = parent.generation !== null ? parent.generation + 1 : null
  if (personData.generation !== null && expectedGen !== null && personData.generation != expectedGen) {
    // allow but require change_reason and verifier flag
    mark_for_verification()
  }
  beginTransaction()
  childId = createPersonIdentity(familyId)
  insertPersonVersion(childId, personData, agentId)
  relId = createRelationshipIdentity(familyId)
  insertRelationshipVersion(relId, parentId, childId, agentId)
  logChange('person', childId, ...)
  logChange('relationship', relId, ...)
  commit()
}

9) Edge cases and guidance
- Adoption or non-biological relations: `relationship_type` records context but verification is required; cultural terms should be stored in `notes`.
- Multiple fathers / step-parents: model each relationship as its own `relationship_versions` entry; UI presents primary lineage per family conventions.
- Migration or location-based lineage: store migration events in `event_versions` and link to person; do not alter generation numbering for migration events.

10) Testing & monitoring
- Unit tests: validate `LineageValidator::validate_child_generation()` and transactional flows for add-child.
- Integration tests: create family, add multi-generation chains, corrupt a generation number, run validator, ensure flags created.
- Monitoring: expose daily consistency reports (orphans, generation gaps, cross-family links) to Verifiers.

Why this works culturally
- Explicit placeholders and human confirmation respect elder uncertainty and oral memory practices.
- Append-only versions preserve disagreements and provenance — just like handwritten bahis.
- Generation arithmetic prevents silent lineage breaks while allowing human correction when uncertainty exists.

Next actions (practical)
- Implement server-side validators that run on write and as periodic background jobs.
- Add UI flows for placeholders, dispute view, and verifier resolution tools.
- Add integration tests that simulate agent visits and elder confirmations.
