
📘 SoilSense – README (Remembered Structure)

1. System Introduction (Welcome / Landing Page)
	•	SoilSense is a smart soil analysis platform
	•	Purpose:
	•	Digitize soil analysis
	•	Help agricultural companies make data-driven decisions
	•	Improve productivity using soil scans, results, and recommendations
	•	Target users:
	•	Agricultural companies
	•	Soil analysis labs
	•	Field staff and managers
	•	Design requirements:
	•	Professional
	•	Green & white color scheme
	•	Clean, modern, enterprise-level UI

⸻

2. User Roles & Hierarchy

The system is role-based with strict access control:
	1.	Super Admin
	•	Full access to the entire system
	•	Manages all companies
	•	Creates and manages System Admins
	•	Views all scans, logs, and activities
	•	Controls system-wide settings
	2.	System Admin (Company Admin)
	•	Manages one company only
	•	Creates and manages staff for that company
	•	Views company scans and results
	•	Has fewer permissions than Super Admin
	3.	Staff
	•	Belongs to a specific company
	•	Can perform soil scans
	•	Can view scan results
	•	Has the least access

⸻

3. Main System Sections (Inside Dashboard)

Dashboard
	•	Overview cards (scans, staff, companies depending on role)
	•	Recent activities
	•	Statistics and summaries

Soil Scanning
	•	Create a new soil scan
	•	Capture soil data
	•	Save scan results
	•	View scan history

Scan Results
	•	Detailed soil analysis results
	•	Recommendations
	•	Export or view reports

Companies (Super Admin only)
	•	Company list
	•	Create company
	•	Edit / suspend / delete company

Staff
	•	View staff list per company
	•	Create staff
	•	Assign roles
	•	Manage staff access

Logs (Audit Trail)
	•	Login events
	•	Scan actions
	•	User activities
	•	Company-related actions

Settings
	•	Edit profile
	•	Change password
	•	System preferences

⸻

4. UI / UX Requirements
	•	Sidebar navigation
	•	Top-right profile section showing:
	•	Profile picture
	•	User name
	•	Role (Staff / Admin / Super Admin)
	•	Role-based menu visibility
	•	Loading animations
	•	Professional transitions
	•	Responsive layout

⸻

5. Security & Control
	•	Role-based access control (RBAC)
	•	Each role sees only what they are allowed to see
	•	Super Admin sees everything
	•	Logs record all critical actions

⸻

6. Technology (as implied)
	•	Laravel backend
	•	Tailwind CSS frontend
	•	Modern, scalable architecture
