<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

// Escape output to prevent XSS
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Default values
$name = '';
$email = '';
$message = '';

$errors = [];

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get submitted values safely
    $name = is_string($_POST['name'] ?? null) ? $_POST['name'] : '';
    $email = is_string($_POST['email'] ?? null) ? $_POST['email'] : '';
    $message = is_string($_POST['message'] ?? null) ? $_POST['message'] : '';

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Invalid: Name must be between 2 and 60 characters.';
    }

    // Validate email
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Invalid email address. Please enter a valid email.';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Too short: Message must be between 10 and 1000 characters.';
    }

    // Redirect if all inputs are valid (PRG pattern)
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
</head>

<body>

    <h1>Contact Us</h1>

    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
        <p role="status">
            Your message was submitted successfully!
        </p>
    <?php endif; ?>

    <form method="POST" action="index.php" novalidate>

        <!-- Name -->
        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= h($name) ?>"
        >

        <?php if (isset($errors['name'])): ?>
            <p role="alert"><?= h($errors['name']) ?></p>
        <?php endif; ?>

        <br><br>

        <!-- Email -->
        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= h($email) ?>"
        >

        <?php if (isset($errors['email'])): ?>
            <p role="alert"><?= h($errors['email']) ?></p>
        <?php endif; ?>

        <br><br>

        <!-- Message -->
        <label for="message">Message:</label>
        <textarea
            id="message"
            name="message"
            rows="5"
            cols="30"
        ><?= h($message) ?></textarea>

        <?php if (isset($errors['message'])): ?>
            <p role="alert"><?= h($errors['message']) ?></p>
        <?php endif; ?>

        <br><br>

        <button type="submit">Send</button>

    </form>

</body>
</html>
