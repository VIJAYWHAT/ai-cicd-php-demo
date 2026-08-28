<?php

require_once __DIR__ . '/Database.php';

class Event
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $statement = $this->db->query("
            SELECT *
            FROM events
            ORDER BY event_date ASC
        ");

        return $statement->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $statement = $this->db->prepare("
            SELECT *
            FROM events
            WHERE id = ?
        ");

        $statement->execute([$id]);

        $event = $statement->fetch();

        return $event ?: null;
    }

    public function register(
        int $eventId,
        string $name,
        string $email
    ): bool {

        $event = $this->getById($eventId);

        if (!$event) {
            throw new InvalidArgumentException(
                'Event not found.'
            );
        }

        if (
            $event['registered_count']
            >=
            $event['capacity']
        ) {
            throw new InvalidArgumentException(
                'This event is already full.'
            );
        }

        $statement = $this->db->prepare("
            INSERT INTO registrations
            (
                event_id,
                employee_name,
                employee_email,
                registered_at
            )
            VALUES (?, ?, ?, datetime('now'))
        ");

        $statement->execute([
            $eventId,
            $name,
            $email
        ]);

        $update = $this->db->prepare("
            UPDATE events
            SET registered_count = registered_count + 1
            WHERE id = ?
        ");

        $update->execute([$eventId]);

        return true;
    }

    public function getStatistics(): array
    {
        $events = $this->getAll();

        $totalEvents = count($events);

        $totalRegistered = 0;

        foreach ($events as $event) {
            $totalRegistered +=
                (int) $event['registered_count'];
        }

        return [
            'total_events' => $totalEvents,
            'total_registered' => $totalRegistered
        ];
    }
}