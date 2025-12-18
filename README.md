Ang IAS102 Login System ay isang web application na ginawa para sa secure na pamamahala ng user accounts at records ng mga empleyado. Gamit ang Role-Based Access Control (RBAC), nag-iiba ang dashboard at features na makikita ng user depende kung sila ay Admin o Regular Employee.
1. Authentication & Security
Secure Login: Kinakailangan ng tamang username at password para makapasok sa system.

Password Policy: May mahigpit na requirement sa password (8 characters minimum, may uppercase, lowercase, at number) para sa seguridad.

Activity Logs: Tinatala ng system ang bawat login at updates na ginagawa para sa auditing.

2. Admin Portal (Full Access)
User Management: Ang Admin ay may kakayahang mag-add, edit, reset ng password, o mag-disable ng account.

Permission Control: Maaaring i-customize ng Admin ang specific permissions (Add, Edit, View) ng bawat user.

Employee Records: Pamamahala sa detalyadong impormasyon ng mga empleyado tulad ng Department at Position.

3. Employee Portal (Limited Access)
Personal Dashboard: View-only access sa sariling employee record at account status.

Self-Service Password: Kakayahan ng empleyado na palitan ang sariling password basta sumusunod sa security requirements.

🛠️ Database Setup
Database Name: ias_final_db

Tables:

users: Naglalaman ng account credentials, roles, at permissions.

employees: Listahan ng profile ng bawat empleyado.

activity_logs: Kasaysayan ng mga kaganapan sa loob ng system.

🔑 Login Credentials (Testing)
Role,Username,Password,Permissions
Admin,marymae_admin,Marymae@2025,"Add, Edit, View, Delete"
Regular,em_user,Employee#2025,View Only

