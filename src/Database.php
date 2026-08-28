<?php

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            $databasePath = __DIR__ . '/../database/database.sqlite';

            self::$connection = new PDO(
                'sqlite:' . $databasePath
            );

            self::$connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            self::$connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            self::initialize();
        }

        return self::$connection;
    }

    private static function initialize(): void
    {
        $db = self::$connection;

        $db->exec("
            CREATE TABLE IF NOT EXISTS events (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                event_date TEXT NOT NULL,
                location TEXT NOT NULL,
                capacity INTEGER NOT NULL,
                registered_count INTEGER DEFAULT 0,
                status TEXT DEFAULT 'Upcoming'
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS registrations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                event_id INTEGER NOT NULL,
                employee_name TEXT NOT NULL,
                employee_email TEXT NOT NULL,
                registered_at TEXT NOT NULL,
                FOREIGN KEY(event_id) REFERENCES events(id)
            )
        ");

        $count = $db->query(
            "SELECT COUNT(*) FROM events"
        )->fetchColumn();

        if ((int) $count === 0) {

            $events = [
                [
                    'Annual Tech Summit',
                    'A company-wide technology conference covering AI, cloud computing and emerging technologies.',
                    '2026-09-15',
                    'Chennai',
                    500,
                    245
                ],
                [
                    'Team Building Day',
                    'A fun-filled team activity designed to improve collaboration and communication.',
                    '2026-09-20',
                    'Coimbatore',
                    100,
                    72
                ],
                [
                    'Innovation Hackathon',
                    'Build innovative solutions for real-world business problems.',
                    '2026-10-05',
                    'Bangalore',
                    200,
                    123
                ],
                [
                    'Quarterly Town Hall',
                    'Leadership update covering company performance, achievements and upcoming priorities.',
                    '2026-10-12',
                    'Chennai',
                    800,
                    540
                ]
            ];

            $statement = $db->prepare("
                INSERT INTO events
                (
                    title,
                    description,
                    event_date,
                    location,
                    capacity,
                    registered_count,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, 'Upcoming')
            ");

            foreach ($events as $event) {
                $statement->execute($event);
            }
        }
    }
}