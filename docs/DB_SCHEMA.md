# Database Schema — Append‑Only Relational Design (MySQL)

Purpose: stable, append‑only schema optimized for human recall, elder workflows, and 20+ year longevity.

Strategy summary

- Keep immutable identity tables (`families`, `persons`, `relationships`, `events`) that record a stable UUID for each entity.
- Store every change in a corresponding `_versions` table (e.g., `person_versions`) with an incrementing `version` number — never UPDATE or DELETE versions.
- Maintain a global `change_log` for searchable audit and export.
- Provide light-weight "current" views in application logic or DB views selecting the highest `version` per entity.

Notes on append-only enforcement

- Do NOT grant DELETE/UPDATE permissions to application DB user in production.
- Optionally implement `BEFORE DELETE` triggers that raise errors to protect data.

DDL (MySQL compatible, concise)

-- Families (stable identity)
CREATE TABLE families (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
uuid CHAR(36) NOT NULL UNIQUE,
created_by_user_id BIGINT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE family_versions (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
family_id BIGINT UNSIGNED NOT NULL,
version INT NOT NULL,
family_name VARCHAR(255),
ancestral_village VARCHAR(255),
community VARCHAR(255),
sub_community VARCHAR(255),
default_language VARCHAR(16),
is_private TINYINT(1) DEFAULT 1,
created_by_user_id BIGINT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX(family_id, version),
FOREIGN KEY (family_id) REFERENCES families(id)
);

-- Persons: stable identity + versions
CREATE TABLE persons (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
uuid CHAR(36) NOT NULL UNIQUE,
family_id BIGINT UNSIGNED NOT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (family_id) REFERENCES families(id)
);

CREATE TABLE person_versions (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
person_id BIGINT UNSIGNED NOT NULL,
version INT NOT NULL,
full_name_en VARCHAR(255) NOT NULL,
display_name_local VARCHAR(255) NULL,
gender VARCHAR(64) NULL,
father_name_text VARCHAR(255) NULL,
generation INT NULL,
birth_year SMALLINT NULL,
birth_year_approx TINYINT(1) DEFAULT 0,
death_year SMALLINT NULL,
status VARCHAR(32) DEFAULT 'Unknown',
notes TEXT NULL,
gotra VARCHAR(255) NULL,
kuldevta VARCHAR(255) NULL,
created_by_agent_id BIGINT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX (person_id, version),
INDEX (generation),
FOREIGN KEY (person_id) REFERENCES persons(id)
);

-- Relationships: stable identity + versions (parent -> child only)
CREATE TABLE relationships (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
uuid CHAR(36) NOT NULL UNIQUE,
family_id BIGINT UNSIGNED NOT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (family_id) REFERENCES families(id)
);

CREATE TABLE relationship_versions (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
relationship_id BIGINT UNSIGNED NOT NULL,
version INT NOT NULL,
parent_person_id BIGINT UNSIGNED NOT NULL,
child_person_id BIGINT UNSIGNED NOT NULL,
relationship_type VARCHAR(64) DEFAULT 'biological',
created_by_agent_id BIGINT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX (relationship_id, version),
INDEX (parent_person_id),
INDEX (child_person_id),
FOREIGN KEY (relationship_id) REFERENCES relationships(id),
FOREIGN KEY (parent_person_id) REFERENCES persons(id),
FOREIGN KEY (child_person_id) REFERENCES persons(id)
);

-- Events (birth, death, marriage, ceremony)
CREATE TABLE events (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
uuid CHAR(36) NOT NULL UNIQUE,
family_id BIGINT UNSIGNED NOT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (family_id) REFERENCES families(id)
);

CREATE TABLE event_versions (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
event_id BIGINT UNSIGNED NOT NULL,
version INT NOT NULL,
person_id BIGINT UNSIGNED NULL,
event_type VARCHAR(64) NOT NULL,
event_date DATE NULL,
event_date_approx TINYINT(1) DEFAULT 0,
location_text VARCHAR(255) NULL,
notes TEXT NULL,
created_by_agent_id BIGINT NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX (event_id, version),
FOREIGN KEY (event_id) REFERENCES events(id),
FOREIGN KEY (person_id) REFERENCES persons(id)
);

-- Verifier assignments (append-only history of assignments)
CREATE TABLE verifier_assignments (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
family_id BIGINT UNSIGNED NOT NULL,
user_id BIGINT UNSIGNED NOT NULL,
role VARCHAR(64) NOT NULL,
assigned_by_user_id BIGINT NULL,
assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX (family_id),
FOREIGN KEY (family_id) REFERENCES families(id)
);

-- Agents (minimal PII)
CREATE TABLE agents (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
user_id BIGINT UNSIGNED NULL,
display_name VARCHAR(255),
region_language_skills VARCHAR(255) NULL,
verified_training_date DATE NULL,
active TINYINT(1) DEFAULT 1
);

-- Attachments (photos, scans) — store path/URL only
CREATE TABLE attachments (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
family_id BIGINT UNSIGNED NOT NULL,
entity_type VARCHAR(32) NOT NULL,
entity_id BIGINT UNSIGNED NOT NULL,
storage_path VARCHAR(1024) NOT NULL,
caption VARCHAR(512) NULL,
uploaded_by_user_id BIGINT NULL,
uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX (family_id),
FOREIGN KEY (family_id) REFERENCES families(id)
);

-- Global ChangeLog (searchable audit + export)
CREATE TABLE change_log (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
entity_type VARCHAR(32) NOT NULL,
entity_id BIGINT UNSIGNED NOT NULL,
entity_uuid CHAR(36) NULL,
operation VARCHAR(32) NOT NULL,
payload JSON NULL,
changed_by_user_id BIGINT NULL,
changed_by_role VARCHAR(32) NULL,
change_reason VARCHAR(512) NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX (entity_type, entity_id),
INDEX (created_at)
);

-- Simple view examples (optional)
-- View showing current person version (application can implement instead)
CREATE OR REPLACE VIEW person_current AS
SELECT pv.\* FROM person_versions pv
INNER JOIN (
SELECT person_id, MAX(version) AS maxv FROM person_versions GROUP BY person_id
) latest ON pv.person_id = latest.person_id AND pv.version = latest.maxv;

Migration & operational notes

- Version numbering: start at 1 for first version and increment for each correction.
- Creating a new Person: insert into `persons` to get `person.id`, insert version 1 into `person_versions`, and log to `change_log`.
- Correcting a Person: insert new row into `person_versions` with version = previous+1, and append `change_log` entry describing reason and who.
- Relationship creation: create stable `relationships` row, then insert `relationship_versions` version 1 linking parent and child.
- Preventing deletion: in migrations, grant only INSERT and SELECT to app DB user; use a DBA account for any manual corrective steps.

Why this design

- Clear, human-readable records mirror Vanshavali bahis: you can read every version linearly.
- Append-only versions + global change log give full audit and legal defensibility.
- Simple relational indexes (family_id,generation, parent_person_id) keep recall queries fast and predictable.
