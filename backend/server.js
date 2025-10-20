const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const { v4: uuidv4 } = require('uuid');
const QRCode = require('qrcode');
const path = require('path');
require('dotenv').config({ path: './config.env' });

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.static('public'));

// Database connection
const db = mysql.createConnection({
  host: process.env.DB_HOST || 'localhost',
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASSWORD || '',
  database: process.env.DB_NAME || 'ticketease'
});

db.connect((err) => {
  if (err) {
    console.error('Database connection failed:', err);
    process.exit(1);
  }
  console.log('Connected to MySQL database');
});

// API Routes

// Get all events
app.get('/api/events', (req, res) => {
  const query = 'SELECT * FROM events ORDER BY date ASC';
  db.query(query, (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    res.json(results);
  });
});

// Get event by ID
app.get('/api/events/:id', (req, res) => {
  const eventId = req.params.id;
  const query = 'SELECT * FROM events WHERE id = ?';
  db.query(query, [eventId], (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    if (results.length === 0) {
      return res.status(404).json({ error: 'Event not found' });
    }
    res.json(results[0]);
  });
});

// Get available seats for an event
app.get('/api/events/:id/seats', (req, res) => {
  const eventId = req.params.id;
  const query = `
    SELECT s.*, 
           CASE 
             WHEN t.id IS NOT NULL THEN t.status 
             ELSE 'available' 
           END as status
    FROM seats s
    LEFT JOIN tickets t ON s.id = t.seat_id AND t.status != 'redeemed'
    WHERE s.event_id = ?
    ORDER BY s.seat_number
  `;
  
  db.query(query, [eventId], (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    res.json(results);
  });
});

// Create a new ticket
app.post('/api/tickets', async (req, res) => {
  const { event_id, seat_id, user_name, user_email } = req.body;
  
  if (!event_id || !seat_id || !user_name || !user_email) {
    return res.status(400).json({ error: 'Missing required fields' });
  }

  try {
    // Check if seat is available
    const seatQuery = 'SELECT * FROM seats WHERE id = ? AND event_id = ?';
    const [seats] = await db.promise().query(seatQuery, [seat_id, event_id]);
    
    if (seats.length === 0) {
      return res.status(400).json({ error: 'Seat not found' });
    }

    // Check if seat is already booked
    const ticketQuery = 'SELECT * FROM tickets WHERE seat_id = ? AND status != "redeemed"';
    const [existingTickets] = await db.promise().query(ticketQuery, [seat_id]);
    
    if (existingTickets.length > 0) {
      return res.status(400).json({ error: 'Seat is already booked' });
    }

    // Generate unique ticket code and QR code
    const ticketCode = uuidv4();
    const qrCodeDataURL = await QRCode.toDataURL(ticketCode);
    
    // Create ticket
    const insertQuery = `
      INSERT INTO tickets (event_id, seat_id, user_name, user_email, qr_code, qr_value, status)
      VALUES (?, ?, ?, ?, ?, ?, 'pending_payment')
    `;
    
    const [result] = await db.promise().query(insertQuery, [
      event_id, seat_id, user_name, user_email, qrCodeDataURL, ticketCode
    ]);

    // Update seat status
    await db.promise().query('UPDATE seats SET status = "booked" WHERE id = ?', [seat_id]);

    res.json({
      success: true,
      ticket_id: result.insertId,
      ticket_code: ticketCode,
      qr_code: qrCodeDataURL,
      message: 'Ticket created successfully'
    });

  } catch (error) {
    console.error('Error creating ticket:', error);
    res.status(500).json({ error: 'Failed to create ticket' });
  }
});

// Get all tickets (admin)
app.get('/api/tickets', (req, res) => {
  const query = `
    SELECT t.*, e.name as event_name, e.date as event_date, e.location,
           s.seat_number
    FROM tickets t
    JOIN events e ON t.event_id = e.id
    JOIN seats s ON t.seat_id = s.id
    ORDER BY t.created_at DESC
  `;
  
  db.query(query, (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    res.json(results);
  });
});

// Search tickets
app.get('/api/tickets/search', (req, res) => {
  const { q } = req.query;
  if (!q) {
    return res.status(400).json({ error: 'Search query required' });
  }

  const query = `
    SELECT t.*, e.name as event_name, e.date as event_date, e.location,
           s.seat_number
    FROM tickets t
    JOIN events e ON t.event_id = e.id
    JOIN seats s ON t.seat_id = s.id
    WHERE t.user_name LIKE ? OR t.user_email LIKE ? OR t.qr_value LIKE ?
    ORDER BY t.created_at DESC
  `;
  
  const searchTerm = `%${q}%`;
  db.query(query, [searchTerm, searchTerm, searchTerm], (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    res.json(results);
  });
});

// Validate ticket by QR code
app.get('/api/validate/:ticket_code', (req, res) => {
  const ticketCode = req.params.ticket_code;
  
  const query = `
    SELECT t.*, e.name as event_name, e.date as event_date, e.location,
           s.seat_number
    FROM tickets t
    JOIN events e ON t.event_id = e.id
    JOIN seats s ON t.seat_id = s.id
    WHERE t.qr_value = ?
  `;
  
  db.query(query, [ticketCode], (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    
    if (results.length === 0) {
      return res.status(404).json({ error: 'Ticket not found' });
    }
    
    res.json(results[0]);
  });
});

// Mark ticket as paid
app.put('/api/tickets/:id/paid', async (req, res) => {
  const ticketId = req.params.id;
  
  try {
    // Update ticket status
    await db.promise().query(
      'UPDATE tickets SET status = "paid" WHERE id = ?',
      [ticketId]
    );
    
    // Get seat_id to update seat status
    const [tickets] = await db.promise().query(
      'SELECT seat_id FROM tickets WHERE id = ?',
      [ticketId]
    );
    
    if (tickets.length > 0) {
      await db.promise().query(
        'UPDATE seats SET status = "paid" WHERE id = ?',
        [tickets[0].seat_id]
      );
    }
    
    res.json({ success: true, message: 'Ticket marked as paid' });
  } catch (error) {
    console.error('Error updating ticket:', error);
    res.status(500).json({ error: 'Failed to update ticket' });
  }
});

// Mark ticket as redeemed
app.put('/api/tickets/:id/redeemed', async (req, res) => {
  const ticketId = req.params.id;
  
  try {
    // Update ticket status
    await db.promise().query(
      'UPDATE tickets SET status = "redeemed" WHERE id = ?',
      [ticketId]
    );
    
    res.json({ success: true, message: 'Ticket redeemed successfully' });
  } catch (error) {
    console.error('Error updating ticket:', error);
    res.status(500).json({ error: 'Failed to update ticket' });
  }
});

// Serve QR code images
app.get('/api/qr/:ticket_code', (req, res) => {
  const ticketCode = req.params.ticket_code;
  
  const query = 'SELECT qr_code FROM tickets WHERE qr_value = ?';
  db.query(query, [ticketCode], (err, results) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    
    if (results.length === 0) {
      return res.status(404).json({ error: 'QR code not found' });
    }
    
    // Convert data URL to buffer and serve as image
    const qrCodeDataURL = results[0].qr_code;
    const base64Data = qrCodeDataURL.replace(/^data:image\/png;base64,/, '');
    const buffer = Buffer.from(base64Data, 'base64');
    
    res.setHeader('Content-Type', 'image/png');
    res.send(buffer);
  });
});

// Error handling middleware
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(500).json({ error: 'Something went wrong!' });
});

// Start server
app.listen(PORT, () => {
  console.log(`Server running on port ${PORT}`);
  console.log(`API available at http://localhost:${PORT}/api`);
});