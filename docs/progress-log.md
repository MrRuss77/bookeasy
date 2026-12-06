# Book Easy – Weekly Progress Log

## Week 1 (Sprint 1)
**Sprint goal:** Set up project foundations (structure, database, UI design)

| Task | Status | Notes |
|---|---|---|
| Project file structure | ✅ Done | Folders created, XAMPP tested, pushed to GitHub (MrRuss77/bookeasy) |
| Database design | ✅ Done | 7 tables, 8 foreign keys, ER diagram in `docs/database-design.md`; 7 constraint tests passing (`database/test_constraints.sql`) |
| Figma UI/UX design | ⏳ In progress | Design brief, style guide and wireframes written (`docs/figma-design-brief.md`); Figma screens in progress |

**Problems faced:**
- XAMPP's MySQL crashed (assertion error) on the first insert after an earlier unclean shutdown. Restarting let InnoDB finish crash recovery and the problem did not return. Lesson: always stop MySQL from the XAMPP Control Panel before shutting down the PC.

**Next steps:**
- Task 3: Figma designs for homepage, login, register, package listing and package details
