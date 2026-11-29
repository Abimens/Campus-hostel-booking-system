# Software Requirements Specification (SRS)

## Campus Hostel Booking and Management System

# 1. Introduction

The Campus Hostel Booking and Management System is a web-based application designed to help students search for hostels, view room details, check room availability, book a room and pay the booking fee online. It will also help hostel managers manage rooms and student booking requests. Students receive SMS messages about their payment and booking status.

# 2. Problem Statement

Students often face difficulties finding suitable hostels, checking room availability and contacting hostel managers. Bookings and payments are usually handled by phone or in cash, with no reliable record, and students are not told promptly when a booking is decided. This system aims to make the hostel booking process easier, faster and more organized.

# 3. Objective

To develop a web-based system that simplifies hostel searching, room availability checking, booking and payment, keeps students informed by SMS, and gives hostel managers a record of bookings and occupancy.

# 4. Users of the System

- Students
- Hostel Managers

# 5. Functional Requirements

- Students can register and log in.
- Students can search and filter hostels and rooms by room type and price.
- Students can view hostel and room details and availability.
- Students can book an available room for chosen check-in and check-out dates, with one active booking at a time.
- Students can pay the booking fee online through Paystack.
- Students can view their bookings and payment status.
- Students receive an SMS when their payment is confirmed.
- Students receive an SMS when their booking is approved or rejected.
- Hostel managers can log in and add rooms.
- Hostel managers can manage rooms and availability.
- Hostel managers can approve or reject booking requests.
- Hostel managers can view the occupancy of their rooms.
- The system prevents a room from being booked by more than one student at a time.

# 6. Non-Functional Requirements

- The system should be easy to use.
- The system should protect users' information. Passwords are stored as hashes, database queries use prepared statements, pages are restricted by user role, and API keys are kept out of the public repository.
- The system should respond quickly to user requests.
- The system should be accessible through a web browser.
- The system should be reliable. Payments are confirmed with Paystack before they are recorded as successful, a rejected booking returns the room to Available, and a failed SMS does not stop a booking or payment from completing.

# 7. Proposed Technologies

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- GitHub

# 8. External Services

- **Payment:** the system uses Paystack (test mode) so students can pay the booking fee online.
- **SMS:** the system uses Africa's Talking (sandbox) to notify students about payment confirmations and booking approvals or rejections.

# 9. Database

The system uses a MySQL database with the tables Students, Managers, Hostels, Rooms, Bookings and Payments.

# 10. Out of Scope

- Refunds and cancellations after payment.
- Room swaps between students.
- More than one active booking per student.
- Email notifications.
