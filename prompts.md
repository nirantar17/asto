DIGITAL VANSHAVALI
STEP-BY-STEP CURSOR PROMPT PLAYBOOK

Rule:
Do NOT jump steps.
Each step builds cultural + technical stability.

🔹 STEP 0 — LOCK THE CONTEXT (ONE TIME ONLY)

👉 Paste the MASTER PROMPT I gave earlier as the FIRST message in Cursor chat.
Do this once per project.

After this, never re-explain the philosophy again.

🔹 STEP 1 — CONFIRM PRODUCT BOUNDARIES (VERY IMPORTANT)

Prompt:

Before writing any code, summarize the product in:

- 10 bullet points (what it IS)
- 10 bullet points (what it is NOT)

Validate that this is NOT a Western genealogy app.
Call out any assumptions that could violate Indian cultural context.

✅ Outcome:
You catch wrong assumptions early.

🔹 STEP 2 — DEFINE MVP SCOPE (NO FEATURE CREEP)

Prompt:

Define Phase-1 MVP for Digital Vanshavali.

Include ONLY:

- Must-have features
- Explicitly excluded features
- What success looks like for MVP

Do NOT include DNA, social, payments, or AI generation.

✅ Outcome:
A clean, defendable MVP.

🔹 STEP 3 — DOMAIN MODEL (HUMAN-FIRST, NOT DB-FIRST)

Prompt:

Design the core domain model for Digital Vanshavali.

For each entity, explain:

- Purpose in cultural context
- Key attributes
- What it deliberately does NOT store

Entities must include:
Family, Person, Relationship, Event, Verifier, Agent, ChangeLog

✅ Outcome:
A model that mirrors real Vanshavali logic.

🔹 STEP 4 — DATABASE SCHEMA (APPEND-ONLY)

Prompt:

Design a relational database schema for the domain model.

Constraints:

- Append-only (no hard deletes)
- Versioned records
- Human-readable fields
- Optimized for recall, not analytics

Explain why each table exists.
Avoid graph databases for now.

✅ Outcome:
A DB that can survive 20+ years.

🔹 STEP 5 — LINEAGE LOGIC (MOST IMPORTANT STEP)

Prompt:

Explain how lineage continuity works in this system.

Cover:

- Generation numbering
- Parent → child enforcement
- Handling unknown ancestors
- Handling approximate years
- Preventing broken lineage chains

This must align with traditional Vanshavali behavior.

✅ Outcome:
No broken family trees later.

🔹 STEP 6 — AGENT + ELDER WORKFLOW (CULTURAL CORE)

Prompt:

Design the Agent-based data entry workflow.

Include:

- Voice-to-text flow (Hindi/English)
- Elder confirmation step
- Error correction
- Trust & verification logic

This should feel like a modern version of a Bhat visiting a family.

✅ Outcome:
High elder trust + low friction.

🔹 STEP 7 — PRIMARY UI: GENERATION RECALL VIEW

Prompt:

Design the primary UI for lineage recall.

Requirements:

- Text-first
- Scrollable by generation
- Elder-friendly
- Optional read-aloud

Explain why this is better than a graph-first UI.

✅ Outcome:
A UI elders will actually use.

🔹 STEP 8 — OPTIONAL GRAPH VIEW (SECONDARY)

Prompt:

Design an OPTIONAL family tree visualization.

Constraints:

- Read-only
- Derived from lineage data
- Must not be the primary interaction

Explain when and why users would use it.

✅ Outcome:
Visualization without dependency.

🔹 STEP 9 — API DESIGN (BORING IS GOOD)

Prompt:

Design REST APIs for Phase-1 MVP.

Include:

- Create family
- Add person
- Add child
- Fetch lineage (generation-wise)
- Change history

Keep APIs simple, predictable, and future-proof.

✅ Outcome:
Clean backend foundation.

🔹 STEP 10 — ACCESS CONTROL & TRUST

Prompt:

Design the access control model.

Include:

- Roles (Owner, Verifier, Agent, Viewer)
- Who can add vs verify
- How disputes are handled
- How history is preserved

Default must be PRIVATE.

✅ Outcome:
No future social or legal disasters.

🔹 STEP 11 — VOICE PIPELINE (AI WITH DISCIPLINE)

Prompt:

Design the voice-to-text pipeline.

Constraints:

- Hindi + English input
- Stored in English text
- No AI-generated lineage
- Human review mandatory

Explain failure cases and fallback options.

✅ Outcome:
AI assists, never invents.

🔹 STEP 12 — NON-FUNCTIONAL REQUIREMENTS

Prompt:

List non-functional requirements.

Include:

- Performance (low bandwidth)
- Security
- Privacy
- Longevity (50+ years)
- Data export & ownership

Avoid buzzwords.

✅ Outcome:
Future-proofing without hype.

🔹 STEP 13 — MVP TECH STACK (COST-EFFECTIVE)

Prompt:

Recommend a cost-effective tech stack for Phase-1.

Constraints:

- Web-first
- Simple hosting
- Easy hiring
- Long-term maintainability

Justify each choice.

✅ Outcome:
No over-engineered infra.

🔹 STEP 14 — FOLDER STRUCTURE & CODE GUIDELINES

Prompt:

Propose backend and frontend folder structures.

Include:

- Clear separation of concerns
- Naming conventions
- Where lineage logic lives

Assume future contributors.

✅ Outcome:
Clean codebase from day one.

🔹 STEP 15 — WHAT NOT TO BUILD (GUARDRAIL PROMPT)

Prompt:

Create a list titled:
“Things we will NOT build in the first 3 years.”

Explain why each is dangerous or premature.

✅ Outcome:
Protection against feature creep.

🔹 STEP 16 — FINAL SANITY CHECK (CRITICAL)

Prompt:

Audit this product as if you are:

- A 65-year-old family elder
- A traditional Panda
- A cautious Indian family head

List what they would trust and what might worry them.
Suggest fixes.

✅ Outcome:
Reality check before launch.
