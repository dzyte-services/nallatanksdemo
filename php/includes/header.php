<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nalla Tanks - Rain Water Capturing & Harvesting</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/App.css">
    <link rel="stylesheet" href="assets/css/hero.css">
    <link rel="stylesheet" href="assets/css/serviceFlow.css">
    <link rel="stylesheet" href="assets/css/visionmission.css">
    <link rel="stylesheet" href="assets/css/whyChooseUs.css">
    <link rel="stylesheet" href="assets/css/testimonials.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/services.css">
    <link rel="stylesheet" href="assets/css/flow.css">
    <link rel="stylesheet" href="assets/css/calculator.css">
    <link rel="stylesheet" href="assets/css/tank.css">
    
    <style>
        /* Global overrides */
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background-color: #242424; /* React Dark Theme bg */
            color: rgba(255, 255, 255, 0.87); /* React Dark Theme text */
            -webkit-font-smoothing: antialiased;
        }
        /* Cursor styles for the custom cursor */
        @media (min-width: 769px) {
            body { cursor: none; }
            a, button, input, textarea, select { cursor: none; }
        }
    </style>
</head>
<body>
    <!-- Custom Cursor Container -->
    <div id="custom-cursor" style="position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9999; mix-blend-mode: difference;">
        <div class="cursor-ring" style="width: 32px; height: 32px; border: 2px solid #00d4ff; border-radius: 50%; opacity: 0.5; transition: transform 0.1s ease;"></div>
        <div class="cursor-dot" style="width: 8px; height: 8px; background: #00d4ff; border-radius: 50%; position: absolute; top: 12px; left: 12px;"></div>
    </div>
