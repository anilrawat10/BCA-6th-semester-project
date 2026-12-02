<?php

$page_title = $page_title ?? APP_NAME;

$page_description =
    $page_description ??
    APP_FULL_NAME;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="<?= htmlspecialchars($page_description) ?>"
    >

    <title>
        <?= htmlspecialchars($page_title) ?>
        | <?= htmlspecialchars(APP_NAME) ?>
    </title>


    <!-- Bootstrap 5 -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <!-- Gyan Kendra CSS -->

    <link
        rel="stylesheet"
        href="<?= $base_path ?? '../' ?>assets/css/style.css"
    >

</head>

<body>

<div class="app-wrapper">