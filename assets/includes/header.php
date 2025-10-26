<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Menz Saloon Barbershop'; ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/barbershop/assets/image/favicon.ico">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- PAGE-SPECIFIC CSS - Only load if variable is set -->
    <?php if (isset($cssFile)) : ?>
        <link rel="stylesheet" href="/barbershop/assets/css/<?php echo $cssFile; ?>">
    <?php endif; ?>

    <!-- Footer CSS - Always load -->
    <link rel="stylesheet" href="/barbershop/assets/css/footer_style.css">

    <style>
        /* Global body styling for black theme */
        body {
            margin: 0;
            padding: 0;
            background: #0a0a0a;
            color: #ffffff;
            font-family: 'Arial', sans-serif;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff6b00 0%, #ff8c00 100%);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ff8c00 0%, #ffa500 100%);
        }

        /* Selection color */
        ::selection {
            background: #ff6b00;
            color: #ffffff;
        }

        ::-moz-selection {
            background: #ff6b00;
            color: #ffffff;
        }
    </style>
</head>
<body>