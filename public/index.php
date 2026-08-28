<?php

require_once __DIR__ . '/../src/EventService.php';

$service = new EventService();

$events = $service->getUpcomingEvents();

$statistics = $service->getStatistics();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>OfficeHub - Events</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="assets/style.css"
    >

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a
            class="navbar-brand fw-bold"
            href="index.php"
        >
            OfficeHub
        </a>

        <span class="text-white">
            Corporate Events Portal
        </span>

    </div>

</nav>


<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h1 class="display-5 fw-bold">
                    Corporate Events & Announcements
                </h1>

                <p class="lead">
                    Discover upcoming company events,
                    connect with colleagues and participate
                    in exciting initiatives.
                </p>

            </div>

            <div class="col-md-4 text-center">

                <div class="hero-icon">
                    📅
                </div>

            </div>

        </div>

    </div>

</section>


<div class="container mt-4">

    <div class="row g-4">

        <div class="col-md-4">

            <div class="stat-card">

                <h6>Upcoming Events</h6>

                <h2>
                    <?= $statistics['total_events'] ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <h6>Employees Registered</h6>

                <h2>
                    <?= $statistics['total_registered'] ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <h6>Portal Status</h6>

                <h2 class="text-success">
                    Active
                </h2>

            </div>

        </div>

    </div>


    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">

        <h2>
            Upcoming Events
        </h2>

        <span class="badge bg-primary">
            <?= count($events) ?> Events
        </span>

    </div>


    <div class="row g-4">

        <?php foreach ($events as $event): ?>

            <div class="col-md-6">

                <div class="card event-card h-100">

                    <div class="card-body">

                        <span class="badge bg-primary mb-2">
                            <?= htmlspecialchars($event['status']) ?>
                        </span>

                        <h4>
                            <?= htmlspecialchars($event['title']) ?>
                        </h4>

                        <p class="text-muted">
                            <?= htmlspecialchars($event['description']) ?>
                        </p>

                        <div class="event-info">

                            📅
                            <?= htmlspecialchars($event['event_date']) ?>

                            <br>

                            📍
                            <?= htmlspecialchars($event['location']) ?>

                            <br>

                            👥
                            <?= htmlspecialchars($event['registered_count']) ?>
                            /
                            <?= htmlspecialchars($event['capacity']) ?>
                            registered

                        </div>

                    </div>

                    <div class="card-footer bg-white border-0">

                        <a
                            href="event.php?id=<?= $event['id'] ?>"
                            class="btn btn-primary"
                        >
                            View Event
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>


<footer class="mt-5">

    <div class="container text-center">

        <p>
            OfficeHub © 2026 | Internal Corporate Portal
        </p>

    </div>

</footer>

</body>

</html>