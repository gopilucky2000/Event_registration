**Event Registration PortalProject Overview**


This project implements a full-stack Event Registration Portal to fulfill a core technical assessment. It demonstrates foundational skills in full-stack development, CRUD operations, PHP backend logic, MySQL data persistence, and modern containerization using Docker.

The goal is to provide a functional system for public users to view and register for events, alongside a secured administrative panel for managing event data.

**Mandatory Deliverables**

This submission strictly adheres to the following functional  requirements:

**User/Public Functionality (Read \& Register)**
**Event Listing:** A publicly accessible index.php page displays all available events.

**Event Details:** Each event lists its Name, Date, Location, and Description.


**User Registration:** A form (register.php) allows users to sign up for an event by collecting their Name and Email.


**Admin Functionality (CRUD Operations)**


**Secure Login:** A dedicated login page (admin\_login.php) authenticates users against the admins table using password hashing and PHP sessions.


**Event Management (CRUD):** The secure dashboard (admin\_dashboard.php) allows administrators to fully Create, Read, Update, and Delete event records from the database.


**Technical Compliance (Mandatory Stack)**


The entire environment is built using the mandated technology stack:

**Area:** Backend
**Requirement:** PHP 8.2
**Notes:** Handles all server-side logic, routing, and form processing.

**Area :** Database
**Requirement:**  MySQL 8.0
**Notes:** Stores all event, registration, and admin data. Accessed via PHP's mysqli extension.

**Area :** Containerization 
**Requirement :** Docker \& Docker Compose
**Notes :** The entire application environment (PHP application and MySQL database) is containerized.


**Area :** Version Control
**Requirement :** Git
**Notes :** The repository includes a clear, frequent, and logical commit history documenting the development lifecycle.

**Getting Started (Setup \& Installation)**

This environment is designed to be launched with a single command, fulfilling the technical assessment criteria.
Prerequisites
You must have Docker and Docker Compose installed on your system.
**1. Launch the Environment**
Navigate to the root directory of this project (event-registration-portal/) and run:
Bash
docker-compose up --build -d

This command builds the PHP image, starts the app and db services, and runs them in detached mode (-d).
**2. Initialize the Database**
The database containers start empty. Run the following command in your terminal (using Git Bash or CMD) to create the necessary tables (events, registrations, admins) and insert the default admin user:
Bash
docker exec -i event\_portal\_db mysql -u root -prootpassword event\_db< SQL\_Schema.sql


**3. Access the Portal**
The application is now live on port 80 of your local machine.

**Portal Section** 
Public Event Listing
**URL**
http://localhost
**Default Admin Credentials**
N/A

**Portal Section**
Admin Login
**URL**
http://localhost/admin\_login.php

**Default Admin Credentials**
Username: admin 
Password: gopi@123



**Gopi**
**name:**gopi
emial:Gopi@gmail.com

