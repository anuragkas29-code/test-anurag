<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method Not Allowed');
}

$fields = [
    'first_name',
    'last_name',
    'email',
    'phone',
    'job_title',
    'company_size',
    'industry',
];

$values = [];

foreach ($fields as $field) {
    $value = $_POST[$field] ?? '';
    $values[$field] = is_string($value) ? trim($value) : '';

    if ($values[$field] === '') {
        http_response_code(400);
        exit('Please complete all required fields.');
    }
}

if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please enter a valid email address.');
}

if (!isset($_POST['agree']) || $_POST['agree'] !== '1') {
    http_response_code(400);
    exit('Please agree to be contacted.');
}

header('Location: thankyou.html');
exit;
