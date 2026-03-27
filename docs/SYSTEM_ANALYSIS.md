# System Analysis Document

Project: Hotel Reservation System

---

# Business Case

Hotels require an online reservation system to:

- simplify room booking
- reduce manual administration
- improve customer experience

The system enables customers to reserve rooms online and allows administrators to manage bookings efficiently.

---

# Actors

Customer  
Admin

---

# Use Cases

Customer:

View rooms  
View room details  
Make reservation  
View booking confirmation

Admin:

Login  
View dashboard  
Manage rooms  
Manage bookings

---

# Booking Algorithm

Step 1

Receive booking request.

Step 2

Validate required fields.

Step 3

Validate check-in date.

checkin_date must be greater than or equal to today.

Step 4

Validate checkout date.

checkout_date must be greater than checkin_date.

Step 5

Calculate number of nights.

nights = checkout_date - checkin_date

Step 6

Calculate total price.

total_price = nights * room_price

Step 7

Generate booking code.

Format:

BOOK-YYYYMMDD-RANDOM

Step 8

Save booking to database.

Step 9

Return confirmation page.

---

# Business Process

Customer opens website.

Customer selects room.

Customer fills booking form.

System validates input.

System stores booking.

Customer receives confirmation.

Admin manages bookings.

---

# Non Functional Requirements

The system must be:

Fast  
Secure  
Responsive  
Maintainable