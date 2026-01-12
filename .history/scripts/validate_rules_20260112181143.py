#!/usr/bin/env python3
"""Simple validation script to enforce repo rules for Digital Vanshavali.

This script scans repository files for disallowed patterns and fails
with non-zero exit code if it finds potential rule violations.

Rules enforced (basic):
- No obvious "hard delete" keywords in code or migrations.
- No usage of phrases that indicate auto-creating ancestors or inferring relationships.
- `rules.md` must exist and contain key policy phrases.
"""
import os
import sys
import re

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))

DISALLOWED_PATTERNS = [
    r"\bhard[-_ ]?delete\b",
    r"\bDROP\s+TABLE\b",
    r"\bdelete\s+from\b",
    r"auto-?create",
    r"auto-?generate",
    r"infer relation",
    r"guess relationship",
]

REQUIRED_PHRASES = [
    "Append-Only",
    "Human verification",
    "AI may be used only for",
]

def scan_files():
    problems = []
    for dirpath, dirnames, filenames in os.walk(ROOT):
        # skip typical virtualenv and .git
        if any(skip in dirpath for skip in (".git", "__pycache__", "node_modules")):
            continue
        for fn in filenames:
            if not fn.endswith(('.py', '.js', '.ts', '.sql', '.md', '.yml', '.yaml')):
                continue
            path = os.path.join(dirpath, fn)
            try:
                with open(path, 'r', encoding='utf-8', errors='ignore') as f:
                    text = f.read()
            except Exception:
                continue
            for pat in DISALLOWED_PATTERNS:
                if re.search(pat, text, flags=re.IGNORECASE):
                    problems.append(f"Disallowed pattern '{pat}' found in {os.path.relpath(path, ROOT)}")
    return problems

def check_rules_md():
    path = os.path.join(ROOT, 'rules.md')
    if not os.path.exists(path):
        return ["rules.md missing"]
    text = open(path, 'r', encoding='utf-8', errors='ignore').read()
    missing = []
    for phrase in REQUIRED_PHRASES:
        if phrase.lower() not in text.lower():
            missing.append(f"Missing required phrase in rules.md: '{phrase}'")
    return missing

def main():
    problems = scan_files()
    problems += check_rules_md()
    if problems:
        print("Repository rule validation failed:\n")
        for p in problems:
            print(" - "+p)
        sys.exit(1)
    print("Repository rule validation passed.")

if __name__ == '__main__':
    main()
