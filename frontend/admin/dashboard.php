<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Configuration
$api_base_url = 'http://localhost:3000/api';

// Get tickets data
$tickets = [];
$error = null;

try {
    $response = file_get_contents($api_base_url . '/tickets');
    $tickets = json_decode($response, true);
} catch (Exception $e) {
    $error = 'Failed to load tickets data';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TicketEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        .search-box {
            border-radius: 25px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1.5rem;
        }
        .search-box:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="qr-scanner.php">
                    <i class="fas fa-qrcode me-2"></i>QR Scanner
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Tickets</h6>
                                <h3><?php echo count($tickets); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-ticket-alt fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Paid Tickets</h6>
                                <h3><?php echo count(array_filter($tickets, fn($t) => $t['status'] === 'paid')); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Pending Payment</h6>
                                <h3><?php echo count(array_filter($tickets, fn($t) => $t['status'] === 'pending_payment')); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Redeemed</h6>
                                <h3><?php echo count(array_filter($tickets, fn($t) => $t['status'] === 'redeemed')); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-gift fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tickets Table -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>All Tickets
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control search-box" id="searchInput" placeholder="Search by name, email, or ticket code...">
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if ($error): ?>
                    <div class="alert alert-danger m-3" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Ticket ID</th>
                                    <th>Event</th>
                                    <th>Customer</th>
                                    <th>Seat</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ticketsTableBody">
                                <?php foreach ($tickets as $ticket): ?>
                                    <tr>
                                        <td>
                                            <code><?php echo $ticket['id']; ?></code>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($ticket['event_name']); ?></strong><br>
                                            <small class="text-muted"><?php echo date('M j, Y', strtotime($ticket['event_date'])); ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($ticket['user_name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($ticket['user_email']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($ticket['seat_number']); ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            $statusText = '';
                                            switch ($ticket['status']) {
                                                case 'pending_payment':
                                                    $statusClass = 'bg-warning';
                                                    $statusText = 'Pending Payment';
                                                    break;
                                                case 'paid':
                                                    $statusClass = 'bg-success';
                                                    $statusText = 'Paid';
                                                    break;
                                                case 'redeemed':
                                                    $statusClass = 'bg-info';
                                                    $statusText = 'Redeemed';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                        </td>
                                        <td>
                                            <small><?php echo date('M j, Y g:i A', strtotime($ticket['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <?php if ($ticket['status'] === 'pending_payment'): ?>
                                                    <button class="btn btn-sm btn-success" onclick="markAsPaid(<?php echo $ticket['id']; ?>)">
                                                        <i class="fas fa-check me-1"></i>Mark Paid
                                                    </button>
                                                <?php elseif ($ticket['status'] === 'paid'): ?>
                                                    <button class="btn btn-sm btn-info" onclick="markAsRedeemed(<?php echo $ticket['id']; ?>)">
                                                        <i class="fas fa-gift me-1"></i>Redeem
                                                    </button>
                                                <?php endif; ?>
                                                <button class="btn btn-sm btn-outline-primary" onclick="viewTicket(<?php echo $ticket['id']; ?>)">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        const API_BASE_URL = '<?php echo $api_base_url; ?>';

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#ticketsTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Mark as paid
        async function markAsPaid(ticketId) {
            try {
                const response = await fetch(`${API_BASE_URL}/tickets/${ticketId}/paid`, {
                    method: 'PUT'
                });
                
                if (response.ok) {
                    Swal.fire('Success', 'Ticket marked as paid', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Error', 'Failed to update ticket', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Network error', 'error');
            }
        }

        // Mark as redeemed
        async function markAsRedeemed(ticketId) {
            try {
                const response = await fetch(`${API_BASE_URL}/tickets/${ticketId}/redeemed`, {
                    method: 'PUT'
                });
                
                if (response.ok) {
                    Swal.fire('Success', 'Ticket marked as redeemed', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Error', 'Failed to update ticket', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Network error', 'error');
            }
        }

        // View ticket details
        function viewTicket(ticketId) {
            Swal.fire({
                title: 'Ticket Details',
                html: 'Loading ticket information...',
                showConfirmButton: false,
                allowOutsideClick: false
            });
            
            // This would typically fetch ticket details via API
            // For now, just show a placeholder
            setTimeout(() => {
                Swal.fire({
                    title: 'Ticket Details',
                    text: 'Ticket details would be displayed here',
                    icon: 'info'
                });
            }, 1000);
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
