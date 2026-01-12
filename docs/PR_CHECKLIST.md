# PR Checklist — Digital Vanshavali

Follow this checklist BEFORE requesting review.

- **Purpose:** Does the PR align with the product's core principles in `rules.md`?
- **Append-only:** No code path or migration performs hard deletes; changes must append or version records.
- **Human verification:** Any data-entry flows must require explicit human confirmation (Agent/Elder).
- **AI usage:** AI may be used only for voice-to-text, spell-correction, or formatting. No automatic ancestor or relationship creation.
- **Privacy:** No code that enables public discovery or leaks private data.
- **API stability:** Add API versioning for breaking changes; include migration plan.
- **Tests:** Include unit/integration tests for new logic; include tests for lineage continuity where applicable.
- **Docs:** Update `readme.md` or `docs/*` with feature description and migration notes.
- **Security:** Sanitize inputs and validate role-based checks for changes.

Reviewer actions:

- Verify the checklist above and mark the PR as `approved` only if all items pass.
- If in doubt about cultural implications, ask a product/anthropology stakeholder before merging.
