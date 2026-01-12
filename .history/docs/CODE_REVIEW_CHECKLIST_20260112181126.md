# Code Review Checklist — Digital Vanshavali

Use this checklist when performing reviews. Keep answers short and explicit.

- **Preserves history:** Does this change avoid hard deletes and preserve change history?
- **Lineage safety:** Could this change break parent→child invariants or create inferred ancestors?
- **Elder trust:** Does the UI/flow require explicit elder confirmation for lineage changes?
- **AI limits:** Does the change avoid generating or inferring relationships using AI or heuristics?
- **Privacy & access:** Are role checks implemented and tested for any data mutation endpoints?
- **Human-readable fields:** Are important fields stored in clear text and not obfuscated?
- **Tests:** Are there tests that exercise the new behavior, including edge cases and uncertainty handling?
- **Docs & migration:** Are migration steps and documentation included for reviewers to validate?

If any item is unanswered or unclear, request changes before merging.
