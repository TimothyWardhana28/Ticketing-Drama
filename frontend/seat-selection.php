<?php
// Configuration
$api_base_url = 'http://localhost:3000/api';
$event_id = $_GET['event_id'] ?? null;

if (!$event_id) {
    header('Location: index.php');
    exit;
}

// Get event and seat data
$event = null;
$seats = [];
$error = null;

try {
    // Get event details
    $event_response = file_get_contents($api_base_url . '/events/' . $event_id);
    $event = json_decode($event_response, true);
    
    // Get seats
    $seats_response = file_get_contents($api_base_url . '/events/' . $event_id . '/seats');
    $seats = json_decode($seats_response, true);
} catch (Exception $e) {
    $error = 'Failed to load event data';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Selection - TicketEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .seat-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            max-width: 400px;
            margin: 0 auto;
        }
        .seat {
            width: 60px;
            height: 60px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .seat.available {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        .seat.available:hover {
            background-color: #c3e6cb;
            transform: scale(1.05);
        }
        .seat.selected {
            background-color: #007bff;
            border-color: #0056b3;
            color: white;
        }
        .seat.booked {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
            cursor: not-allowed;
        }
        .seat.paid {
            background-color: #d1ecf1;
            border-color: #17a2b8;
            color: #0c5460;
            cursor: not-allowed;
        }
        .legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .stage {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-ticket-alt me-2"></i>TicketEase
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-arrow-left me-2"></i>Back to Events
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php elseif ($event): ?>
            <!-- Event Info -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title"><?php echo htmlspecialchars($event['name']); ?></h2>
                            <p class="text-muted mb-2">
                                <i class="fas fa-calendar-alt me-2"></i>
                                <?php echo date('F j, Y \a\t g:i A', strtotime($event['date'])); ?>
                            </p>
                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <?php echo htmlspecialchars($event['location']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seat Selection -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Select Your Seat</h4>
                            
                            <!-- Stage -->
                            <div class="stage">
                                <i class="fas fa-star me-2"></i>STAGE
                            </div>
                            
                            <!-- Seat Grid -->
                            <div class="seat-grid" id="seatGrid">
                                <?php foreach ($seats as $seat): ?>
                                    <div class="seat <?php echo $seat['status']; ?>" 
                                         data-seat-id="<?php echo $seat['id']; ?>"
                                         data-seat-number="<?php echo htmlspecialchars($seat['seat_number']); ?>"
                                         <?php echo in_array($seat['status'], ['booked', 'paid']) ? 'disabled' : ''; ?>>
                                        <?php echo htmlspecialchars($seat['seat_number']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Legend -->
                            <div class="legend">
                                <div class="legend-item">
                                    <div class="seat available" style="width: 20px; height: 20px; font-size: 12px;"></div>
                                    <span>Available</span>
                                </div>
                                <div class="legend-item">
                                    <div class="seat selected" style="width: 20px; height: 20px; font-size: 12px;"></div>
                                    <span>Selected</span>
                                </div>
                                <div class="legend-item">
                                    <div class="seat booked" style="width: 20px; height: 20px; font-size: 12px;"></div>
                                    <span>Booked</span>
                                </div>
                                <div class="legend-item">
                                    <div class="seat paid" style="width: 20px; height: 20px; font-size: 12px;"></div>
                                    <span>Paid</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Booking Form -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Booking Details</h5>
                            <form id="bookingForm">
                                <div class="mb-3">
                                    <label for="userName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="userName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="userEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="userEmail" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Selected Seat</label>
                                    <div id="selectedSeatInfo" class="text-muted">No seat selected</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Price</label>
                                    <div class="h5 text-primary">$25.00</div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100" id="bookTicketBtn" disabled>
                                    <i class="fas fa-ticket-alt me-2"></i>Book Ticket
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const API_BASE_URL = '<?php echo $api_base_url; ?>';
        const EVENT_ID = <?php echo $event_id; ?>;
        let selectedSeatId = null;
        let selectedSeatNumber = null;

        // Seat selection logic
        document.addEventListener('DOMContentLoaded', function() {
            const seats = document.querySelectorAll('.seat.available');
            const selectedSeatInfo = document.getElementById('selectedSeatInfo');
            const bookTicketBtn = document.getElementById('bookTicketBtn');
            const bookingForm = document.getElementById('bookingForm');

            seats.forEach(seat => {
                seat.addEventListener('click', function() {
                    if (this.classList.contains('available')) {
                        // Remove previous selection
                        document.querySelectorAll('.seat.selected').forEach(s => {
                            s.classList.remove('selected');
                            s.classList.add('available');
                        });

                        // Add selection to clicked seat
                        this.classList.remove('available');
                        this.classList.add('selected');
                        
                        selectedSeatId = this.dataset.seatId;
                        selectedSeatNumber = this.dataset.seatNumber;
                        selectedSeatInfo.textContent = `Seat ${selectedSeatNumber}`;
                        bookTicketBtn.disabled = false;
                    }
                });
            });

            // Form submission
            bookingForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                if (!selectedSeatId) {
                    Swal.fire('Error', 'Please select a seat', 'error');
                    return;
                }

                const formData = {
                    event_id: EVENT_ID,
                    seat_id: selectedSeatId,
                    user_name: document.getElementById('userName').value,
                    user_email: document.getElementById('userEmail').value
                };

                try {
                    bookTicketBtn.disabled = true;
                    bookTicketBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';

                    const response = await fetch(`${API_BASE_URL}/tickets`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    });

                    const result = await response.json();

                    if (response.ok) {
                        // Show success message with QR code
                        Swal.fire({
                            title: 'Ticket Booked Successfully!',
                            html: `
                                <div class="text-center">
                                    <p>Your ticket has been booked successfully!</p>
                                    <p><strong>Ticket Code:</strong> ${result.ticket_code}</p>
                                    <p><strong>Seat:</strong> ${selectedSeatNumber}</p>
                                    <p class="text-muted">You will receive a QR code via email for offline payment validation.</p>
                                </div>
                            `,
                            icon: 'success',
                            confirmButtonText: 'Download QR Code',
                            showCancelButton: true,
                            cancelButtonText: 'Close'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Open QR code in new tab
                                window.open(`${API_BASE_URL}${result.qr_code_url}`, '_blank');
                            }
                            // Redirect to home page
                            window.location.href = 'index.php';
                        });
                    } else {
                        Swal.fire('Error', result.error || 'Failed to book ticket', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Network error. Please try again.', 'error');
                } finally {
                    bookTicketBtn.disabled = false;
                    bookTicketBtn.innerHTML = '<i class="fas fa-ticket-alt me-2"></i>Book Ticket';
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
