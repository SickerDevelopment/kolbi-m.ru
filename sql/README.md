# SQL Directory

This directory contains database schema and migration files.

## Structure

- `/sql/schema/` - Database schema files (structure)
- `/sql/data/` - Reference data and seed data
- `/sql/migrations/` - Migration files for version control
- `/sql/dumps/` - Database dumps (optional, may be gitignored)

## Naming Convention

- Schema files: `YYYYMMDD_HHMMSS_description.sql`
- Migration files: `v001_description.sql`, `v002_description.sql`
- Data files: `data_table_name.sql`

## Git Tracking

SQL files in this directory ARE tracked by git.
Large database dumps (*.sql.gz, *.sql.bz2) are excluded in .gitignore.
