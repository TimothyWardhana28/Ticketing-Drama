<?php
$eventId = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 1;
$apiUrl = 'http://localhost:3000/api/events/' . $eventId;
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

// Get event data
$eventData = fetchFromAPI($apiUrl);
if (!$eventData) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tickets - TicketEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .seat {
            width: 50px;
            height: 50px;
            margin: 5px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .seat.available {
            background-color: #28a745;
            color: white;
            border-color: #28a745;
        }
        .seat.available:hover {
            background-color: #218838;
            transform: scale(1.05);
        }
        .seat.booked {
            background-color: #dc3545;
            color: white;
            border-color: #dc3545;
            cursor: not-allowed;
        }
        .seat.selected {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            transform: scale(1.1);
        }
        .seat-row {
            margin-bottom: 10px;
        }
        .seat-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .booking-form {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .event-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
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
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-arrow-left me-1"></i>Back to Events
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Event Header -->
        <div class="event-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h2 mb-3"><?php echo htmlspecialchars($eventData['name']); ?></h1>
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="mb-2">
                                <i class="fas fa-calendar me-2"></i>
                                <?php echo date('F j, Y \a\t g:i A', strtotime($eventData['date'])); ?>
                            </p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-2">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <?php echo htmlspecialchars($eventData['location']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="selected-seats-info">
                        <h4 id="selected-count">0</h4>
                        <p class="mb-0">Seat(s) Selected</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Seat Selection -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-chair me-2"></i>Select Your Seats
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Seat Legend -->
                        <div class="seat-legend">
                            <div class="legend-item">
                                <div class="seat available"></div>
                                <span>Available</span>
                            </div>
                            <div class="legend-item">
                                <div class="seat selected"></div>
                                <span>Selected</span>
                            </div>
                            <div class="legend-item">
                                <div class="seat booked"></div>
                                <span>Booked</span>
                            </div>
                        </div>

                        <!-- Seats Grid -->
                        <div id="seats-container" class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading seats...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="col-lg-4">
                <div class="booking-form">
                    <h4 class="mb-4">
                        <i class="fas fa-user me-2"></i>Booking Details
                    </h4>
                    
                    <form id="booking-form">
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="user_name" name="user_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="user_email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="user_email" name="user_email" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Selected Seats</label>
                            <div id="selected-seats-list" class="form-control-plaintext">
                                <em class="text-muted">No seats selected</em>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="book-btn" disabled>
                                <i class="fas fa-ticket-alt me-2"></i>Book Tickets
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>Booking Successful!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-qrcode text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h4>Your QR Code</h4>
                    <p class="text-muted">Save this QR code for event entry. You can also download it.</p>
                    
                    <div id="qr-code-container" class="mb-4">
                        <!-- QR Code will be displayed here -->
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Payment Status:</strong> Pending offline payment. Please complete payment at the event venue.
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <button class="btn btn-success" onclick="downloadQR()">
                            <i class="fas fa-download me-2"></i>Download QR Code
                        </button>
                        <button class="btn btn-outline-primary" onclick="window.location.href='index.php'">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API_BASE = 'http://localhost:3000/api';
        const eventId = <?php echo $eventId; ?>;
        let selectedSeats = [];
        let allSeats = [];
        let currentTicketData = null;

        // Load seats on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadSeats();
        });

        // Load seats from API
        async function loadSeats() {
            try {
                const response = await fetch(`${API_BASE}/events/${eventId}/seats`);
                const seats = await response.json();
                allSeats = seats;
                renderSeats(seats);
            } catch (error) {
                console.error('Error loading seats:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load seats. Please try again.',
                    confirmButtonText: 'Retry',
                    allowOutsideClick: false
                }).then(() => {
                    loadSeats();
                });
            }
        }

        // Render seats grid
        function renderSeats(seats) {
            const container = document.getElementById('seats-container');
            container.innerHTML = '';

            // Group seats by row
            const seatGroups = {};
            seats.forEach(seat => {
                const row = seat.seat_number.charAt(0);
                if (!seatGroups[row]) {
                    seatGroups[row] = [];
                }
                seatGroups[row].push(seat);
            });

            // Create seat grid
            Object.keys(seatGroups).sort().forEach(row => {
                const rowDiv = document.createElement('div');
                rowDiv.className = 'seat-row';
                
                const rowLabel = document.createElement('div');
                rowLabel.className = 'fw-bold mb-2';
                rowLabel.textContent = `Row ${row}`;
                rowDiv.appendChild(rowLabel);

                seatGroups[row].forEach(seat => {
                    const seatDiv = document.createElement('div');
                    seatDiv.className = `seat ${seat.status}`;
                    seatDiv.textContent = seat.seat_number.substring(1);
                    seatDiv.dataset.seatId = seat.id;
                    seatDiv.dataset.seatNumber = seat.seat_number;
                    
                    if (seat.status === 'available') {
                        seatDiv.addEventListener('click', () => toggleSeat(seat));
                    }
                    
                    rowDiv.appendChild(seatDiv);
                });

                container.appendChild(rowDiv);
            });
        }

        // Toggle seat selection
        function toggleSeat(seat) {
            const seatIndex = selectedSeats.findIndex(s => s.id === seat.id);
            
            if (seatIndex > -1) {
                // Deselect seat
                selectedSeats.splice(seatIndex, 1);
            } else {
                // Select seat
                selectedSeats.push(seat);
            }
            
            updateSeatDisplay();
            updateBookingForm();
        }

        // Update seat display
        function updateSeatDisplay() {
            // Update seat elements
            document.querySelectorAll('.seat').forEach(seatEl => {
                const seatId = parseInt(seatEl.dataset.seatId);
                const isSelected = selectedSeats.some(s => s.id === seatId);
                
                if (isSelected) {
                    seatEl.classList.add('selected');
                } else {
                    seatEl.classList.remove('selected');
                }
            });

            // Update selected count
            document.getElementById('selected-count').textContent = selectedSeats.length;
        }

        // Update booking form
        function updateBookingForm() {
            const selectedSeatsList = document.getElementById('selected-seats-list');
            const bookBtn = document.getElementById('book-btn');
            
            if (selectedSeats.length === 0) {
                selectedSeatsList.innerHTML = '<em class="text-muted">No seats selected</em>';
                bookBtn.disabled = true;
            } else {
                selectedSeatsList.innerHTML = selectedSeats.map(seat => 
                    `<span class="badge bg-primary me-1">${seat.seat_number}</span>`
                ).join('');
                bookBtn.disabled = false;
            }
        }

        // Handle form submission
        document.getElementById('booking-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (selectedSeats.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Seats Selected',
                    text: 'Please select at least one seat before booking.'
                });
                return;
            }

            const formData = new FormData(this);
            const userData = {
                user_name: formData.get('user_name'),
                user_email: formData.get('user_email')
            };

            // Show loading
            Swal.fire({
                title: 'Processing Booking...',
                text: 'Please wait while we create your tickets.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                // Create tickets for each selected seat
                const ticketPromises = selectedSeats.map(seat => 
                    fetch(`${API_BASE}/tickets`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            event_id: eventId,
                            seat_id: seat.id,
                            user_name: userData.user_name,
                            user_email: userData.user_email
                        })
                    }).then(response => response.json())
                );

                const tickets = await Promise.all(ticketPromises);
                
                // Check if all tickets were created successfully
                const failedTickets = tickets.filter(ticket => !ticket.success);
                if (failedTickets.length > 0) {
                    throw new Error('Some tickets could not be created');
                }

                // Store ticket data for display
                currentTicketData = tickets[0]; // Use first ticket for QR display
                
                // Close loading and show success
                Swal.close();
                
                // Display QR code
                displayQRCode(currentTicketData.qr_code);
                
                // Show success modal
                const modal = new bootstrap.Modal(document.getElementById('successModal'));
                modal.show();
                
                // Reset form
                document.getElementById('booking-form').reset();
                selectedSeats = [];
                updateSeatDisplay();
                updateBookingForm();
                
                // Reload seats to show updated status
                loadSeats();
                
            } catch (error) {
                console.error('Booking error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Booking Failed',
                    text: 'There was an error processing your booking. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        });

        // Display QR code
        function displayQRCode(qrCodeDataURL) {
            const container = document.getElementById('qr-code-container');
            container.innerHTML = `
                <img src="${qrCodeDataURL}" alt="QR Code" class="img-fluid" style="max-width: 300px;">
            `;
        }

        // Download QR code
        function downloadQR() {
            if (currentTicketData && currentTicketData.qr_code) {
                const link = document.createElement('a');
                link.href = currentTicketData.qr_code;
                link.download = `ticket-${currentTicketData.ticket_code}.png`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }
    </script>
</body>
</html>
