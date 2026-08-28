<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/EventService.php';

class EventServiceTest extends TestCase
{
    private EventService $service;

    protected function setUp(): void
    {
        $this->service = new EventService();
    }

    public function testUpcomingEventsAreAvailable(): void
    {
        $events =
            $this->service->getUpcomingEvents();

        $this->assertNotEmpty($events);
    }

    public function testEventCanBeFound(): void
    {
        $event =
            $this->service->getEvent(1);

        $this->assertNotNull($event);

        $this->assertEquals(
            'Annual Tech Summit',
            $event['title']
        );
    }

    public function testInvalidEmailIsRejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->registerEmployee(
            1,
            'Test Employee',
            'invalid-email'
        );
    }

    public function testEmptyNameIsRejected(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->registerEmployee(
            1,
            '',
            'employee@example.com'
        );
    }
}