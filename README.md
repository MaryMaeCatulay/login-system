IAS102 Login & Employee Management System
The IAS102 Login System is a web-based application designed for the secure management of user accounts and employee records. Utilizing Role-Based Access Control (RBAC), the system dynamically adjusts the dashboard and available features based on the user's role—either Admin or Regular Employee.

🛡️ Authentication & Security
Secure Login: Access is restricted to users with valid credentials stored in the database.

Strict Password Policy: To ensure high-level security, the system enforces a policy requiring a minimum of 8 characters, including uppercase letters, lowercase letters, and numbers.

Activity Logs (Audit Trail): The system automatically records every login attempt and data update, ensuring accountability and easy auditing.

👤 Admin Portal (Full Access)
User Management: Admins have the authority to add new users, edit existing profiles, reset passwords, or disable accounts as needed.

Granular Permission Control: Admins can specifically customize user permissions, such as the ability to Add, Edit, or View records.

Employee Records Management: A centralized hub for managing detailed employee information, including Department and Position.

👥 Employee Portal (Limited Access)
Personal Dashboard: Provides a view-only interface where employees can check their own record and account status.

Self-Service Password Update: Employees can update their own passwords at any time, provided the new password meets the system's security requirements.

🛠️ Database Architecture
The system is powered by a relational database named ias_final_db, consisting of the following key tables:

users: Stores account credentials, roles, and assigned permissions.

employees: Contains the comprehensive profile list for every staff member.

activity_logs: Maintains a chronological history of all system events and user actions.
