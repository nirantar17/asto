-- Initial schema for Digital Vanshavali (MySQL)
-- Run as a privileged user to create schema

-- Families
CREATE TABLE IF NOT EXISTS families (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  created_by_user_id BIGINT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS family_versions (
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
  INDEX(family_id, version)
);

-- Persons
CREATE TABLE IF NOT EXISTS persons (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  family_id BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS person_versions (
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
  INDEX (generation)
);

-- Relationships
CREATE TABLE IF NOT EXISTS relationships (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  family_id BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS relationship_versions (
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
  INDEX (child_person_id)
);

-- Events
CREATE TABLE IF NOT EXISTS events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  family_id BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS event_versions (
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
  INDEX (event_id, version)
);

-- Verifier assignments
CREATE TABLE IF NOT EXISTS verifier_assignments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  family_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  role VARCHAR(64) NOT NULL,
  assigned_by_user_id BIGINT NULL,
  assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (family_id)
);

-- Agents
CREATE TABLE IF NOT EXISTS agents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  display_name VARCHAR(255),
  region_language_skills VARCHAR(255) NULL,
  verified_training_date DATE NULL,
  active TINYINT(1) DEFAULT 1
);

-- Attachments
CREATE TABLE IF NOT EXISTS attachments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  family_id BIGINT UNSIGNED NOT NULL,
  entity_type VARCHAR(32) NOT NULL,
  entity_id BIGINT UNSIGNED NOT NULL,
  storage_path VARCHAR(1024) NOT NULL,
  caption VARCHAR(512) NULL,
  uploaded_by_user_id BIGINT NULL,
  uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (family_id)
);

-- Change log
CREATE TABLE IF NOT EXISTS change_log (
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
