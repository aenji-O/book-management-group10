PROJECT PLAN: BOOK MANAGEMENT SYSTEM

1. REPOSITORY & PROJECT DETAILS

Group Name: Group 10
Repository Name: book-management-group10
Repository Link: https://github.com/aenji-O/book-management-group10
Tech Stack: PHP 8.2 (Apache), MySQL 8.0, Docker & Docker Compose, Git & GitHub


2. TASK DISTRIBUTION PLAN

Note: Every member owns at least one code feature that gets merged via Pull Request, not only documentation.

Member: ODVINA, ANGIE T.
Role: Project Lead / Repo Maintainer & QA / Documentation
Assigned Tasks / Features:
- Set up GitHub repository, branch protection, Issues, and Projects board
- Implement Categories feature (src/categories/ - add and list categories)
- Perform QA testing across all features and file bug Issues
- Write README.md (setup steps, screenshots, member list, Merge Conflict Log)
Branch Name(s): feature/categories, fix/qa-bug-fixes, feature/readme
Target Date: 2026-12-16 (Categories), 2026-12-17 (QA and README)

Member: OLALIA, ROBE CHOLO G.
Role: Frontend / UI Developer
Assigned Tasks / Features:
- Build main layout and navigation (src/index.php)
- Create HTML forms, tables, CSS styling, and client-side validation (src/assets/)
- Implement Search / Filter UI and logic (search by title or author, filter by category)
Branch Name(s): feature/ui-layout, feature/search-filter
Target Date: 2026-12-17

Member: OLANGO, YESHABELLE M.
Role: DevOps / Docker Engineer & Backend Developer
Assigned Tasks / Features:
- Configure Dockerfile, docker-compose.yml, .env.example, and .gitignore
- Implement Add Book (src/books/add.php) and Edit Book (src/books/edit.php) using PDO/MySQLi prepared statements
Branch Name(s): feature/docker-setup, feature/add-edit-book
Target Date: 2026-12-17

Member: REGIO, SHEENA MAE
Role: Database Engineer & Backend Developer
Assigned Tasks / Features:
- Design database schema (categories and books tables), database/init.sql with seed data, and src/config/db.php
- Implement List Books (src/books/list.php) and Delete Book (src/books/delete.php with confirmation prompt) using prepared statements
Branch Name(s): feature/database-setup, feature/list-delete-book
Target Date: 2026-12-17


3. TEAM AGREEMENTS

- Branch naming: feature/<short-name>, fix/<short-name> (example: feature/add-book)
- Commit message format: short verb-first message (example: Add search by author on book list)
- Review rule: every Pull Request needs at least 1 approval (with at least one review comment) from another member before merging
- No one pushes directly to main
- Database & security rule: use PDO or MySQLi prepared statements for all queries; never commit .env or real passwords
- Issue linking: every Pull Request description must include "Closes #<issue-number>" and screenshots for UI changes
- PR review pairing: Angie reviews Yeshabelle and Sheena's PRs; Robe reviews Angie's PRs; Yeshabelle and Sheena cross-review Robe's PRs
- Communication: daily updates and merge conflict coordination via Messenger Group Chat


4. MERGE CONFLICT EXERCISE PLAN

- Participants: ROBE CHOLO G. OLALIA (Branch: feature/ui-layout) and ANGIE T. ODVINA (Branch: feature/categories)
- Target File & Line: 
- Process: Robe's PR is merged into main first. Angie's PR then shows a conflict, which Angie resolves locally by pulling the latest main, fixing the conflict markers, committing, and pushing.
- Documentation: Screenshots of the conflict markers and local resolution will be added to README.md under Merge Conflict Log