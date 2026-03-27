# Database Design

Database: MySQL

---

# Entity Relationship Overview

Entities:

users  
rooms  
bookings  
booking_details

---

# Table: users

Fields:

id  
name  
email  
password  
role  
created_at  
updated_at

Role values:

admin  
customer

---

# Table: rooms

Fields:

id  
name  
description  
price_per_night  
capacity  
image  
created_at  
updated_at

---

# Table: bookings

Fields:

id  
booking_code  
user_id  
checkin_date  
checkout_date  
total_price  
status  
created_at  
updated_at

Status values:

pending  
confirmed  
cancelled

---

# Table: booking_details

Fields:

id  
booking_id  
room_id  
price  
nights

---

# Relationships

User

1 user  
can have many bookings

Booking

1 booking  
can contain multiple rooms

Room

1 room  
can appear in many booking_details