<?php
// Configuration
$api_base_url = 'http://localhost:3000/api';

// Get event data from API
$event = null;
$error = null;

try {
    $response = file_get_contents($api_base_url . '/events');
    $events = json_decode($response, true);
    $event = $events[0] ?? null; // Get first event
} catch (Exception $e) {
    $error = 'Failed to load event data';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketEase - Your Gateway to Amazing Events</title>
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
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .event-card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-ticket-alt me-2"></i>TicketEase
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#events">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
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
                    <h1 class="display-4 fw-bold mb-4">Your Gateway to Amazing Events</h1>
                    <p class="lead mb-4">Experience seamless ticket booking with instant QR codes and offline validation.</p>
                    <a href="#events" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-alt me-2"></i>Browse Events
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-qrcode" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold">Featured Events</h2>
                    <p class="lead text-muted">Discover amazing events happening around you</p>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php elseif ($event): ?>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card event-card">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h3 class="card-title fw-bold"><?php echo htmlspecialchars($event['name']); ?></h3>
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            <?php echo date('F j, Y \a\t g:i A', strtotime($event['date'])); ?>
                                        </p>
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            <?php echo htmlspecialchars($event['location']); ?>
                                        </p>
                                        <?php if (isset($event['description'])): ?>
                                            <p class="text-muted"><?php echo htmlspecialchars($event['description']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <a href="seat-selection.php?event_id=<?php echo $event['id']; ?>" 
                                           class="btn btn-primary btn-lg">
                                            <i class="fas fa-ticket-alt me-2"></i>Buy Ticket
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle me-2"></i>No events available at the moment.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold">Why Choose TicketEase?</h2>
                    <p class="lead text-muted">Experience the future of event ticketing</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Instant QR Codes</h4>
                    <p class="text-muted">Get your QR code instantly after booking. No waiting, no hassle.</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Secure Validation</h4>
                    <p class="text-muted">Advanced offline validation system ensures ticket authenticity.</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>Real-time Updates</h4>
                    <p class="text-muted">Live seat availability and instant booking confirmations.</p>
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
                    <p class="text-muted">Your trusted partner for event ticketing solutions.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted">&copy; 2024 TicketEase. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
