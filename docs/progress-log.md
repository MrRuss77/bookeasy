# Book Easy – Weekly Progress Log

## Week 1 (Sprint 1)
**Sprint goal:** Set up project foundations (structure, database, UI design)

| Task | Status | Notes |
|---|---|---|
| Project file structure | ✅ Done | Folders created, XAMPP tested, pushed to GitHub (MrRuss77/bookeasy) |
| Database design | ✅ Done | 7 tables, 8 foreign keys, ER diagram in `docs/database-design.md`; 7 constraint tests passing (`database/test_constraints.sql`) |
| Figma UI/UX design | ✅ Done | [Figma file](https://www.figma.com/design/LFqkYeTNWJnOk9sW5zqJeu/Untitled): design system (12 colour styles, 10 text styles, 2 shadow styles), 9 reusable components, 8 desktop screens + 2 error states, clickable prototype. PNG exports in `docs/design/` |

**Screens designed:** Homepage · Login (+ error state) · Register (+ error state) · Tour Package Listing · Package Details · Itinerary Customisation (drag and drop) · User Dashboard · Admin Dashboard

**AI use declaration:** The Figma screens were generated with AI assistance (Claude, via the Figma connector, following `docs/figma-ai-prompts.md`). Destination photos were generated with Figma AI. I reviewed every screen against the database design and requirements, and will make my own design edits before submission.

**Problems faced:**
- XAMPP's MySQL crashed (assertion error) on the first insert after an earlier unclean shutdown. Restarting let InnoDB finish crash recovery and the problem did not return. Lesson: always stop MySQL from the XAMPP Control Panel before shutting down the PC.
- The design needs a `Completed` booking status badge and "locked" activities. Both match the database: `bookings.status` already has `completed`; locked activities will need an `is_movable` column on `activities` (planned for the drag-and-drop sprint).

**Next steps:**
- Show the Figma prototype to the supervisor and collect feedback
- Plan Week 2 (Sprint 2): user registration, login and authentication
