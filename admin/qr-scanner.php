<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scanner - TicketEase Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        .scanner-container {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        #qr-reader {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }
        .ticket-info {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        .scanner-status {
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        .scanner-status.active {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .scanner-status.inactive {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fas fa-qrcode me-2"></i>QR Scanner
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="scanner-container">
                    <div class="text-center mb-4">
                        <h2><i class="fas fa-qrcode me-2"></i>QR Code Scanner</h2>
                        <p class="text-muted">Scan QR codes to validate tickets</p>
                    </div>

                    <!-- Scanner Status -->
                    <div id="scannerStatus" class="scanner-status inactive">
                        <i class="fas fa-video me-2"></i>
                        <span id="statusText">Scanner Ready - Click to Start</span>
                    </div>

                    <!-- QR Scanner -->
                    <div id="qr-reader" class="mb-4"></div>

                    <!-- Scanner Controls -->
                    <div class="text-center mb-4">
                        <button id="startScanner" class="btn btn-primary me-2">
                            <i class="fas fa-play me-2"></i>Start Scanner
                        </button>
                        <button id="stopScanner" class="btn btn-secondary me-2" disabled>
                            <i class="fas fa-stop me-2"></i>Stop Scanner
                        </button>
                        <button id="clearResult" class="btn btn-outline-secondary">
                            <i class="fas fa-trash me-2"></i>Clear Result
                        </button>
                    </div>

                    <!-- Ticket Information -->
                    <div id="ticketInfo" class="ticket-info" style="display: none;">
                        <h5><i class="fas fa-ticket-alt me-2"></i>Ticket Information</h5>
                        <div id="ticketDetails"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_BASE_URL = 'http://localhost:3000/api';
        let html5QrcodeScanner = null;
        let isScanning = false;

        // Initialize scanner
        function initScanner() {
            html5QrcodeScanner = new Html5QrcodeScanner(
                "qr-reader",
                { 
                    fps: 10, 
                    qrbox: { width: 250, height: 250 },
                    aspectRatio: 1.0
                },
                false
            );
        }

        // Start scanner
        document.getElementById('startScanner').addEventListener('click', function() {
            if (!isScanning) {
                startScanning();
            }
        });

        // Stop scanner
        document.getElementById('stopScanner').addEventListener('click', function() {
            if (isScanning) {
                stopScanning();
            }
        });

        // Clear result
        document.getElementById('clearResult').addEventListener('click', function() {
            clearResult();
        });

        function startScanning() {
            if (!html5QrcodeScanner) {
                initScanner();
            }

            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
            isScanning = true;
            
            document.getElementById('startScanner').disabled = true;
            document.getElementById('stopScanner').disabled = false;
            
            updateScannerStatus(true, 'Scanner Active - Point camera at QR code');
        }

        function stopScanning() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear();
            }
            isScanning = false;
            
            document.getElementById('startScanner').disabled = false;
            document.getElementById('stopScanner').disabled = true;
            
            updateScannerStatus(false, 'Scanner Stopped');
        }

        function updateScannerStatus(active, text) {
            const statusEl = document.getElementById('scannerStatus');
            const statusTextEl = document.getElementById('statusText');
            
            statusEl.className = `scanner-status ${active ? 'active' : 'inactive'}`;
            statusTextEl.textContent = text;
        }

        function clearResult() {
            document.getElementById('ticketInfo').style.display = 'none';
            document.getElementById('ticketDetails').innerHTML = '';
        }

        // Handle successful scan
        function onScanSuccess(decodedText, decodedResult) {
            console.log('QR Code detected:', decodedText);
            
            // Stop scanning temporarily
            stopScanning();
            
            // Validate ticket
            validateTicket(decodedText);
        }

        // Handle scan failure
        function onScanFailure(error) {
            // Don't show errors for normal scanning
            // console.log('QR Code scan failed:', error);
        }

        // Validate ticket via API
        async function validateTicket(ticketCode) {
            try {
                updateScannerStatus(false, 'Validating ticket...');
                
                const response = await fetch(`${API_BASE_URL}/validate/${ticketCode}`);
                const ticket = await response.json();
                
                if (response.ok) {
                    displayTicketInfo(ticket);
                    updateScannerStatus(true, 'Ticket validated successfully');
                } else {
                    showError('Invalid Ticket', ticket.error || 'Ticket not found');
                    updateScannerStatus(false, 'Invalid ticket detected');
                }
            } catch (error) {
                console.error('Validation error:', error);
                showError('Validation Error', 'Failed to validate ticket. Please try again.');
                updateScannerStatus(false, 'Validation failed');
            }
        }

        // Display ticket information
        function displayTicketInfo(ticket) {
            const ticketInfo = document.getElementById('ticketInfo');
            const ticketDetails = document.getElementById('ticketDetails');
            
            const statusClass = ticket.status === 'paid' ? 'bg-success' : 
                              ticket.status === 'pending_payment' ? 'bg-warning' : 'bg-info';
            const statusText = ticket.status === 'paid' ? 'Paid' : 
                             ticket.status === 'pending_payment' ? 'Pending Payment' : 'Redeemed';
            
            ticketDetails.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Ticket ID:</strong> ${ticket.id}</p>
                        <p><strong>Event:</strong> ${ticket.event_name}</p>
                        <p><strong>Date:</strong> ${new Date(ticket.event_date).toLocaleDateString()}</p>
                        <p><strong>Location:</strong> ${ticket.location}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Customer:</strong> ${ticket.user_name}</p>
                        <p><strong>Email:</strong> ${ticket.user_email}</p>
                        <p><strong>Seat:</strong> ${ticket.seat_number}</p>
                        <p><strong>Status:</strong> <span class="badge ${statusClass}">${statusText}</span></p>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="btn-group w-100" role="group">
                        ${ticket.status === 'pending_payment' ? 
                            `<button class="btn btn-success" onclick="markAsPaid(${ticket.id})">
                                <i class="fas fa-check me-2"></i>Mark as Paid
                            </button>` : ''}
                        ${ticket.status === 'paid' ? 
                            `<button class="btn btn-info" onclick="markAsRedeemed(${ticket.id})">
                                <i class="fas fa-gift me-2"></i>Mark as Redeemed
                            </button>` : ''}
                        <button class="btn btn-outline-secondary" onclick="clearResult()">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                    </div>
                </div>
            `;
            
            ticketInfo.style.display = 'block';
        }

        // Show error message
        function showError(title, message) {
            Swal.fire({
                icon: 'error',
                title: title,
                text: message,
                confirmButtonText: 'OK'
            });
        }

        // Mark ticket as paid
        async function markAsPaid(ticketId) {
            try {
                const response = await fetch(`${API_BASE_URL}/tickets/${ticketId}/paid`, {
                    method: 'PUT'
                });
                
                if (response.ok) {
                    Swal.fire('Success', 'Ticket marked as paid', 'success');
                    clearResult();
                } else {
                    Swal.fire('Error', 'Failed to update ticket', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Network error', 'error');
            }
        }

        // Mark ticket as redeemed
        async function markAsRedeemed(ticketId) {
            try {
                const response = await fetch(`${API_BASE_URL}/tickets/${ticketId}/redeemed`, {
                    method: 'PUT'
                });
                
                if (response.ok) {
                    Swal.fire('Success', 'Ticket marked as redeemed', 'success');
                    clearResult();
                } else {
                    Swal.fire('Error', 'Failed to update ticket', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Network error', 'error');
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initScanner();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
