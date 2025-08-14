# Event Registration System (PHP + SQLite) - Updated with Registration Form

## Overview
This is an updated version including a standalone **Register Attendee** form (`register.php`) where users can select an event and register.

## How to run (quick)
1. Extract the ZIP into your webserver folder (e.g., `C:\xampp\htdocs\`).
2. Start Apache (XAMPP Control Panel).
3. Open: `http://localhost/event_registration_project_v2/public/`

## Notes
- SQLite database file: `data/events.db` (pre-seeded).
- Use the Register page to register attendees independent of viewing a single event page.
- All required validation (duplicate email, capacity, future-start check) is implemented.
