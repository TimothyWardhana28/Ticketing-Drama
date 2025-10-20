<?php
// Get event data from API
$apiUrl = 'http://localhost:3000/api/events';
$eventData = null;

// Function to fetch data from API
function fetchFromAPI($url) {
    $context = stream_context_create([
        'http' => [
            'timeout' => 10,
            'ignore_errors' => true
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }
    
    return json_decode($response, true);
}

// Get events data
$events = fetchFromAPI($apiUrl);
if ($events && count($events) > 0) {
    $eventData = $events[0]; // Get first event
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketEase - Easy Event Ticketing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .event-card {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand text-primary" href="index.php">
                <i class="fas fa-ticket-alt me-2"></i>TicketEase
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Welcome to TicketEase</h1>
                    <p class="lead mb-4">The easiest way to buy and manage event tickets. Get your QR code instantly and enjoy seamless event experiences.</p>
                    <div class="d-flex gap-3">
                        <a href="#events" class="btn btn-light btn-lg">
                            <i class="fas fa-calendar-alt me-2"></i>View Events
                        </a>
                        <a href="admin/" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-cog me-2"></i>Admin Panel
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-qrcode" style="font-size: 15rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="text-center mb-5">Upcoming Events</h2>
                    
                    <?php if ($eventData): ?>
                    <div class="card event-card">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <h3 class="card-title text-primary mb-3"><?php echo htmlspecialchars($eventData['name']); ?></h3>
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <p class="mb-2">
                                                <i class="fas fa-calendar text-primary me-2"></i>
                                                <strong>Date:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($eventData['date'])); ?>
                                            </p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="mb-2">
                                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                                <strong>Location:</strong> <?php echo htmlspecialchars($eventData['location']); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php if (!empty($eventData['description'])): ?>
                                    <p class="text-muted"><?php echo htmlspecialchars($eventData['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="d-grid">
                                        <a href="booking.php?event_id=<?php echo $eventData['id']; ?>" class="btn btn-primary btn-lg">
                                            <i class="fas fa-ticket-alt me-2"></i>Buy Ticket
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No events available at the moment. Please check back later.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2>Why Choose TicketEase?</h2>
                    <p class="lead">Experience the future of event ticketing</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h4>Instant QR Codes</h4>
                    <p class="text-muted">Get your QR code immediately after booking. No waiting, no hassle.</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Mobile Friendly</h4>
                    <p class="text-muted">Access your tickets anywhere, anytime from any device.</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Secure & Reliable</h4>
                    <p class="text-muted">Your tickets are protected with advanced security measures.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-ticket-alt me-2"></i>TicketEase</h5>
                    <p class="mb-0">Making event ticketing simple and secure.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 TicketEase. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
