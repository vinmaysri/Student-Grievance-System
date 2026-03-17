# 🎓 Student Grievance System

A web-based application that enables students to submit, track, and manage grievances efficiently while allowing administrators to monitor and resolve complaints in a structured and transparent manner.

---

## 🚀 Project Overview

Handling student grievances manually is often inefficient, leading to delays, lack of transparency, and poor communication between students and administration.

The **Student Grievance System** solves this problem by:

- Digitizing grievance submission and management  
- Generating unique tracking IDs for each complaint  
- Allowing real-time grievance tracking  
- Providing an admin dashboard for status updates  
- Enabling downloadable grievance records  

The system demonstrates how a simple web application can improve **communication, accountability, and efficiency** in institutional grievance handling.

---

## 🎯 Key Objectives

- Develop a web-based grievance management system  
- Enable students to submit complaints online  
- Generate unique tracking IDs for grievances  
- Provide search-based grievance tracking  
- Allow administrators to update grievance status  
- Ensure transparency between students and administration  
- Create a clean and user-friendly interface  

---

## 🧠 System Architecture

The system follows a simple modular architecture:

### 🔹 Presentation Layer
- User interface for students and admins  
- Login pages, dashboards, forms, and tracking pages  

### 🔹 Application Layer (PHP Backend)
- Handles authentication  
- Processes grievance submissions  
- Generates tracking IDs  
- Manages search and status updates  

### 🔹 Data Storage Layer
- JSON file used as a lightweight database  
- Stores grievance records (ID, name, subject, status, etc.)  

This architecture ensures simplicity, clarity, and ease of development.

---

## ⚙️ System Workflow

1. User opens the grievance portal  
2. Selects Student or Admin login  
3. Student submits a grievance  
4. System generates a unique tracking ID  
5. Grievance is stored in the system  
6. Student tracks grievance using tracking ID  
7. Admin views all grievances  
8. Admin updates status (Pending / In Progress / Resolved)  
9. Updated status is reflected in tracking  

---

## 📊 Features

| Feature | Description |
|--------|------------|
| Student Login | Access grievance system |
| Admin Login | Manage grievances |
| Submit Grievance | Add complaint details |
| Tracking ID | Unique identifier for each grievance |
| Search by ID | Track specific grievance |
| Status Updates | Admin updates complaint status |
| Download | Export grievance details |
| Dashboard UI | Clean and user-friendly interface |

---

## 🛠️ Technologies Used

- PHP (Backend logic)
- CSS (User Interface styling)
- HTML (Page structure within PHP)
- JSON (Data storage)
- VS Code (Development environment)

---

## 📌 Key Contributions

- Developed a complete grievance management workflow  
- Implemented tracking ID-based complaint monitoring  
- Designed admin dashboard for centralized control  
- Created search-based tracking functionality  
- Built a lightweight system without database dependency  

---

## 🔮 Future Enhancements

- Integration with MySQL database  
- Email/SMS notifications for status updates  
- Role-based authentication system  
- File upload support for grievances  
- Mobile-responsive UI improvements  
- Analytics dashboard for grievance trends  
- Deployment on cloud platforms  

---

## 🔑 Demo Credentials

### 👨‍🎓 Student Login
- Username: `student`
- Password: `123`

### 👨‍🏫 Admin Login
- Username: `admin`
- Password: `admin123`

> ⚠️ These credentials are for demo purposes only.

```bash
php -S localhost:8000
