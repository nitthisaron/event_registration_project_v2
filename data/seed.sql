
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS events (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  description TEXT,
  start_at TEXT NOT NULL,
  end_at TEXT NOT NULL,
  capacity INTEGER NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'active',
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS registrations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  event_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY(event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO events (title, description, start_at, end_at, capacity, status) VALUES
('Future Tech Talk', 'Talk about modern PHP and SQLite', datetime('now', '+2 days'), datetime('now', '+2 days', '+2 hours'), 2, 'active'),
('Cancelled Meetup', 'This one is cancelled', datetime('now', '+5 days'), datetime('now', '+5 days', '+3 hours'), 50, 'cancelled');
INSERT INTO registrations (event_id, name, email) VALUES (1, 'Alice', 'alice@example.com');
