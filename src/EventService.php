<?php

require_once __DIR__ . '/Event.php';

class EventService
{
    private Event $event;

    public function __construct()
    {
        $this->event = new Event();
    }

    public function getUpcomingEvents(): array
    {
        return $this->event->getAll();
    }

    public function getEvent(int $id): ?array
    {
        return $this->event->getById($id);
    }

    public function registerEmployee(
        int $eventId,
        string $name,
        string $email
    ): bool {

        if (trim($name) === '') {
            throw new InvalidArgumentException(
                'Employee name is required.'
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                'Please provide a valid email address.'
            );
        }

        return $this->event->register(
            $eventId,
            $name,
            $email
        );
    }

    public function getStatistics(): array
    {
        return $this->event->getStatistics();
    }
}