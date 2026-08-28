<?php

require_once __DIR__ . '/../src/EventService.php';

$service = new EventService();

$eventId = isset($_GET['event_id'])
    ? (int) $_GET['event_id']
    : 0;

$event = $service->getEvent($eventId);

if (!$event) {
    die('Event not found.');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['employee_name'] ?? '';

    $email = $_POST['employee_email'] ?? '';

    try {

        $service->registerEmployee(
            $eventId,
            $name,
            $email
        );

        $message =
            'Registration successful!';

        $event =
            $service->getEvent($eventId);

    } catch (Exception $e) {

        $error =
            $e->getMessage();
    }
}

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
        Register - OfficeHub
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

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card">

                <div class="card-body p-5">

                    <h2>
                        Register for Event
                    </h2>

                    <p class="text-muted">

                        <?= htmlspecialchars($event['title']) ?>

                    </p>


                    <?php if ($message): ?>

                        <div class="alert alert-success">

                            <?= htmlspecialchars($message) ?>

                        </div>

                    <?php endif; ?>


                    <?php if ($error): ?>

                        <div class="alert alert-danger">

                            <?= htmlspecialchars($error) ?>

                        </div>

                    <?php endif; ?>


                    <form
                        method="POST"
                    >

                        <div class="mb-3">

                            <label class="form-label">

                                Employee Name

                            </label>

                            <input
                                type="text"
                                name="employee_name"
                                class="form-control"
                                placeholder="Enter your name"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label">

                                Employee Email

                            </label>

                            <input
                                type="email"
                                name="employee_email"
                                class="form-control"
                                placeholder="employee@company.com"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            Register

                        </button>


                        <a
                            href="event.php?id=<?= $eventId ?>"
                            class="btn btn-outline-secondary"
                        >

                            Cancel

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>