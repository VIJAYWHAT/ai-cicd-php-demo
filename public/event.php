<?php

require_once __DIR__ . '/../src/EventService.php';

$service = new EventService();

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

$event = $service->getEvent($id);

if (!$event) {

    http_response_code(404);

    echo "Event not found.";

    exit;
}

$percentage =
    ($event['registered_count'] / $event['capacity']) * 100;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($event['title']) ?>
    </title>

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

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a
            class="navbar-brand fw-bold"
            href="index.php"
        >
            OfficeHub
        </a>

    </div>

</nav>


<div class="container mt-5">

    <a href="index.php">
        ← Back to Events
    </a>


    <div class="card mt-3">

        <div class="card-body p-5">

            <span class="badge bg-primary">
                <?= htmlspecialchars($event['status']) ?>
            </span>

            <h1 class="mt-3">

                <?= htmlspecialchars($event['title']) ?>

            </h1>

            <p class="lead text-muted">

                <?= htmlspecialchars($event['description']) ?>

            </p>


            <hr>


            <div class="row mt-4">

                <div class="col-md-4">

                    <strong>📅 Date</strong>

                    <p>
                        <?= htmlspecialchars($event['event_date']) ?>
                    </p>

                </div>


                <div class="col-md-4">

                    <strong>📍 Location</strong>

                    <p>
                        <?= htmlspecialchars($event['location']) ?>
                    </p>

                </div>


                <div class="col-md-4">

                    <strong>👥 Capacity</strong>

                    <p>

                        <?= htmlspecialchars($event['registered_count']) ?>

                        /

                        <?= htmlspecialchars($event['capacity']) ?>

                    </p>

                </div>

            </div>


            <div class="progress mt-3">

                <div
                    class="progress-bar"
                    style="width: <?= min($percentage, 100) ?>%"
                >

                    <?= round($percentage) ?>%

                </div>

            </div>


            <?php if ($event['registered_count'] < $event['capacity']): ?>

                <a
                    href="register.php?event_id=<?= $event['id'] ?>"
                    class="btn btn-primary btn-lg mt-4"
                >
                    Register for Event
                </a>

            <?php else: ?>

                <button
                    class="btn btn-secondary btn-lg mt-4"
                    disabled
                >
                    Event Full
                </button>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>