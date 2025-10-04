# Student Registration System (PHP & MySQL)

A **simple, interactive web application** for managing student registrations using **PHP, MySQL, HTML, and CSS**.  
The project features a professional and modern design with a fixed navigation bar, student icons, and a clean layout.

---

## **Features**

- **Student Registration**: Add new students with name and email.  
- **View Students**: See all registered students in a responsive table.  
- **Edit / Delete**: Update or remove student records.  
- **Search Students**: Search by name or email.  
- **Dashboard**: View total number of registered students.  
- **Export CSV**: Export all student data as a CSV file.  
- **Professional UI**: Fixed top navigation, icons, and clean cards.

---

## **Screenshots**
Registration Page <img width="1915" height="903" alt="Screenshot 2025-10-04 234619" src="https://github.com/user-attachments/assets/1d8d47af-2f2d-4522-85a7-43e68bf456b4" />
View Students  <img width="1907" height="899" alt="Screenshot 2025-10-04 234641" src="https://github.com/user-attachments/assets/b2cf91bc-77d9-41e5-a6f0-bc3acccb0b82" />
Dashboard<img width="1715" height="874" alt="Screenshot 2025-10-04 234712" src="https://github.com/user-attachments/assets/2e5a2deb-a1a0-4692-9fab-3d476e5abf82" />




---

## **Installation**

1. Install **XAMPP** or any local server.  
2. Place the project folder in `htdocs` (e.g., `C:\xampp\htdocs\student_project`).  
3. Start **Apache** and **MySQL** from XAMPP Control Panel.  
4. Create a MySQL database named `student_db`.  
5. Import the `students` table (SQL example):

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
