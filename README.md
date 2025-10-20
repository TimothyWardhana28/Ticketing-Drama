# TicketEase - Complete Web Ticketing System

A full-stack web application for event ticketing with QR code generation and offline validation.

## 🎯 Features

- **User Interface**: PHP-based frontend with Bootstrap styling
- **Seat Selection**: Interactive seat map with real-time availability
- **QR Code Generation**: Automatic QR code creation for each ticket
- **Offline Payment**: Tickets marked as pending payment for offline processing
- **Admin Panel**: Complete admin dashboard with ticket management
- **QR Scanner**: Real-time QR code validation using device camera
- **Responsive Design**: Mobile-friendly interface

## 🛠 Tech Stack

### Frontend
- PHP Native (no framework)
- HTML5, CSS3, JavaScript (ES6)
- Bootstrap 5 for styling
- SweetAlert2 for notifications
- html5-qrcode for QR scanning

### Backend
- Node.js + Express
- MySQL database
- QR code generation with qrcode library
- RESTful API endpoints

## 📋 Prerequisites

- PHP 7.4 or higher
- Node.js 14 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server

## 🚀 Installation

### 1. Database Setup

1. Create MySQL database:
```sql
CREATE DATABASE ticketease;
```

2. Import the schema:
```bash
mysql -u root -p ticketease < database/schema.sql
```

### 2. Backend Setup

1. Navigate to backend directory:
```bash
cd backend
```

2. Install dependencies:
```bash
npm install
```

3. Update database configuration in `config.env`:
```
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password
DB_NAME=ticketease
PORT=3000
```

4. Start the backend server:
```bash
npm start
```

The API will be available at `http://localhost:3000`

### 3. Frontend Setup

1. Place all PHP files in your web server directory
2. Update API URLs in PHP files if needed (default: `http://localhost:3000/api`)
3. Start your web server

For PHP built-in server:
```bash
php -S localhost:8000
```

## 📁 Project Structure

```
ticketease/
├── backend/
│   ├── server.js          # Express API server
│   ├── package.json       # Node.js dependencies
│   └── config.env        # Environment configuration
├── database/
│   └── schema.sql         # Database schema
├── admin/
│   ├── login.php         # Admin login page
│   ├── dashboard.php     # Admin dashboard
│   ├── qr-scanner.php    # QR code scanner
│   └── logout.php        # Logout handler
├── index.php             # Landing page
├── booking.php          # Seat selection and booking
└── README.md            # This file
```

## 🔧 API Endpoints

### Events
- `GET /api/events` - Get all events
- `GET /api/events/:id` - Get event by ID
- `GET /api/events/:id/seats` - Get seats for event

### Tickets
- `POST /api/tickets` - Create new ticket
- `GET /api/tickets` - Get all tickets (admin)
- `GET /api/validate/:ticket_code` - Validate ticket by QR code
- `PUT /api/tickets/:id/paid` - Mark ticket as paid
- `PUT /api/tickets/:id/redeemed` - Mark ticket as redeemed

## 🎫 User Flow

1. **Landing Page**: Users view available events
2. **Seat Selection**: Interactive seat map with availability
3. **Booking**: User fills form and creates ticket
4. **QR Code**: System generates QR code for ticket
5. **Payment**: Ticket marked as pending payment
6. **Validation**: Admin scans QR code at event
7. **Completion**: Admin marks ticket as paid/redeemed

## 👨‍💼 Admin Features

### Dashboard
- View all tickets with status
- Search and filter tickets
- Update ticket status
- Statistics overview

### QR Scanner
- Real-time QR code scanning
- Ticket validation
- Status updates
- Camera controls

## 🔐 Admin Credentials

- **Username**: admin
- **Password**: admin123

## 🎨 Customization

### Styling
- Modify CSS in PHP files for custom styling
- Bootstrap classes can be customized
- Color scheme uses CSS custom properties

### Database
- Add more events in the database
- Modify seat layout in schema
- Add custom fields to tickets table

## 🐛 Troubleshooting

### Common Issues

1. **API Connection Error**
   - Ensure backend server is running on port 3000
   - Check database connection settings
   - Verify MySQL service is running

2. **QR Scanner Not Working**
   - Ensure HTTPS for camera access
   - Check browser permissions for camera
   - Try different browsers

3. **Database Connection**
   - Verify MySQL credentials
   - Check database exists
   - Ensure schema is imported

## 📱 Browser Support

- Chrome 60+
- Firefox 55+
- Safari 11+
- Edge 79+

## 🔒 Security Notes

- Change default admin credentials
- Use HTTPS in production
- Implement proper password hashing
- Add input validation and sanitization
- Use environment variables for sensitive data

## 📄 License

This project is open source and available under the MIT License.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📞 Support

For support and questions, please create an issue in the repository.

---

**TicketEase** - Making event ticketing simple and secure! 🎫
