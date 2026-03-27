# System Architecture

Project: Hotel Reservation System

Framework: Laravel 12

Architecture: MVC

---

# System Modules

The system consists of two main modules.

Public Website  
Admin Panel

---

# Public Website

Responsibilities:

Display hotel information  
Display rooms  
Allow customers to book rooms

Pages:

Landing Page  
Room Listing  
Room Detail  
Booking Form  
Booking Confirmation

---

# Admin Panel

Responsibilities:

Manage rooms  
Manage bookings  
Monitor reservations

Pages:

Admin Login  
Dashboard  
Rooms Management  
Bookings Management

---

# Data Flow

User visits landing page

↓

User browses rooms

↓

User opens room detail

↓

User fills reservation form

↓

Booking stored in database

↓

Admin manages booking

---

# Controllers

Suggested controllers:

HomeController  
RoomController  
BookingController  
AdminDashboardController  
AdminRoomController  
AdminBookingController

---

# Models

User  
Room  
Booking  
BookingDetail

---

# Views

resources/views

layouts  
landing  
rooms  
booking  
admin

---

# Routing

Public routes:

/  
/rooms  
/rooms/{id}  
/booking  
/booking/confirmation

Admin routes:

/admin/login  
/admin/dashboard  
/admin/rooms  
/admin/bookings