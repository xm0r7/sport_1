# Final Testing Checklist — Sports Club Management System

> Manual testing checklist covering all 4 role panels, permissions, ownership, and edge cases.
> Date: Generated during Final Review & Cleanup phase.

---

## 1. Authentication & Login

### 1.1 Login Flow
- [ ] Admin login → redirects to `/admin/dashboard`
- [ ] Employee login → redirects to `/employee/dashboard`
- [ ] Coach login → redirects to `/coach/dashboard`
- [ ] Member login → redirects to `/member/dashboard`
- [ ] Inactive user login → shows "حسابك موقوف" error, no redirect
- [ ] Invalid credentials → shows error, stays on login page
- [ ] Login creates activity log entry for all 4 roles

### 1.2 Logout
- [ ] Logout from any role → redirects to `/`, session destroyed
- [ ] Logout creates activity log entry

### 1.3 Route Protection
- [ ] Unauthenticated user → all `/admin/*`, `/employee/*`, `/coach/*`, `/member/*` redirect to login
- [ ] Admin cannot access `/employee/*`, `/coach/*`, `/member/*` routes (403)
- [ ] Employee cannot access `/admin/*`, `/coach/*`, `/member/*` routes (403)
- [ ] Coach cannot access `/admin/*`, `/employee/*`, `/member/*` routes (403)
- [ ] Member cannot access `/admin/*`, `/employee/*`, `/coach/*` routes (403)

---

## 2. Admin Panel (`/admin/*`) — Purple/Indigo Theme

### 2.1 Dashboard
- [ ] Dashboard loads without errors
- [ ] Statistics cards show correct counts: Users, Employees, Coaches, Members, Active/Expired Subscriptions, Payments, Today's Attendance, Programs, Sessions
- [ ] Quick action links work (Add Employee, Add Coach, Add Member, View Reports)
- [ ] Recent activities list loads correctly

### 2.2 Employees
- [ ] List all employees with search and pagination
- [ ] Create new employee with all fields (name, email, phone, position, salary, etc.)
- [ ] Edit existing employee
- [ ] Delete employee (with confirmation)
- [ ] Export employees (Excel)
- [ ] Employee creation also creates a User account with 'employee' role

### 2.3 Coaches
- [ ] List all coaches with search and pagination
- [ ] Create new coach (name, email, phone, specialization, etc.)
- [ ] Edit existing coach
- [ ] Delete coach (with confirmation)
- [ ] Export coaches (Excel)
- [ ] Coach creation also creates a User account with 'coach' role

### 2.4 Members
- [ ] List all members with search, status filter, and pagination
- [ ] Create new member (name, email, phone, gender, etc.)
- [ ] Edit existing member
- [ ] Delete member (with confirmation)
- [ ] Export members (Excel)
- [ ] Member creation also creates a User account with 'member' role
- [ ] Show member details page

### 2.5 Subscription Types
- [ ] List all subscription types with search and status filter
- [ ] Create new subscription type (name, duration_days, price, status, description)
- [ ] Edit existing subscription type
- [ ] Toggle status (active/inactive)
- [ ] Delete subscription type (with confirmation)

### 2.6 Subscriptions
- [ ] List all subscriptions with filters (member, type, status)
- [ ] Create new subscription (select member, type, start_date)
- [ ] End date auto-calculated from type duration
- [ ] Edit existing subscription
- [ ] Delete subscription
- [ ] Status correctly shows: active, expired, cancelled
- [ ] `effective_status` accessor works (expired if end_date < today even if DB says 'active')

### 2.7 Payments
- [ ] List all payments with filters
- [ ] Create new payment (select subscription, amount, method, date)
- [ ] `receipt_number` auto-generated and saved correctly (PAY-YYYY-XXXX format)
- [ ] Edit payment
- [ ] Delete payment
- [ ] Payment linked to correct subscription

### 2.8 Attendance
- [ ] List attendance records with date/member filters
- [ ] Record new attendance (select member, date, check-in/check-out)
- [ ] Edit attendance record
- [ ] Delete attendance record

### 2.9 Training Programs
- [ ] List all programs
- [ ] Create program (name, description, coach, max_members, etc.)
- [ ] Edit program
- [ ] Delete program
- [ ] Assign/remove members to/from programs
- [ ] View program details with enrolled members

### 2.10 Training Sessions
- [ ] List all sessions
- [ ] Create session (select program, date, time, location)
- [ ] Edit session
- [ ] Delete session
- [ ] View session details

### 2.11 Reports
- [ ] Members report loads with correct data and filters
- [ ] Subscriptions report loads with correct data and filters
- [ ] Payments report loads with correct data and filters
- [ ] Attendance report loads with correct data and filters
- [ ] Coaches report loads with correct data and filters
- [ ] PDF/Excel export works for each report

### 2.12 Users
- [ ] List all users with role filter
- [ ] Create new user with role assignment
- [ ] Edit user (name, email, role, status)
- [ ] Toggle user active/inactive status
- [ ] Delete user

### 2.13 Activity Logs
- [ ] View all activity logs with pagination
- [ ] Logs show action type, description, user, timestamp
- [ ] Filter/search logs

### 2.14 Settings
- [ ] View current settings
- [ ] Update club name, currency symbol, and other settings
- [ ] Settings persist after update

### 2.15 Admin Layout & Navigation
- [ ] Sidebar shows all admin links (Dashboard, Employees, Coaches, Members, Subscription Types, Subscriptions, Payments, Attendance, Training Programs, Training Sessions, Reports, Users, Activity Logs, Settings)
- [ ] Active page highlighted in sidebar (purple)
- [ ] User profile section at bottom of sidebar shows name/email
- [ ] Profile Settings link works
- [ ] Sign Out works
- [ ] Mobile hamburger menu toggles sidebar
- [ ] No layout leakage — all admin pages use purple/indigo theme

---

## 3. Employee Panel (`/employee/*`) — Green/Teal Theme

### 3.1 Dashboard
- [ ] Dashboard loads with correct stats (members count, subscriptions, payments, today's attendance)
- [ ] Recent activities shown
- [ ] Quick action links work

### 3.2 Members Management
- [ ] List all members with search and pagination
- [ ] Create new member
- [ ] Edit existing member
- [ ] View member details

### 3.3 Subscriptions Management
- [ ] List all subscriptions
- [ ] Create new subscription for a member
- [ ] Edit subscription
- [ ] View subscription details

### 3.4 Payments Management
- [ ] List all payments
- [ ] Record new payment
- [ ] `receipt_number` auto-generated and saved
- [ ] View payment details

### 3.5 Attendance Management
- [ ] List attendance records
- [ ] Record new attendance
- [ ] Edit attendance

### 3.6 Employee Profile
- [ ] View own profile
- [ ] Edit own profile (name, email, password)
- [ ] Cannot see other employees' profiles

### 3.7 Employee Layout
- [ ] Sidebar shows: Dashboard, Members, Subscriptions, Payments, Attendance, Profile
- [ ] Active page highlighted in sidebar (green/teal)
- [ ] All pages use green/teal theme — no purple admin layout leakage
- [ ] Mobile menu works

---

## 4. Coach Panel (`/coach/*`) — Orange/Amber Theme

### 4.1 Dashboard
- [ ] Dashboard loads with coach-specific stats (my programs, my sessions, my members)
- [ ] Only shows data belonging to the logged-in coach

### 4.2 Programs (Own Only)
- [ ] List only programs assigned to this coach
- [ ] View program details (enrolled members)
- [ ] Cannot see other coaches' programs

### 4.3 Sessions (Own Only)
- [ ] List only sessions for this coach's programs
- [ ] Create new session for own program
- [ ] Edit own session
- [ ] Cannot see or edit other coaches' sessions

### 4.4 Members (Through Programs Only)
- [ ] View only members enrolled in coach's own programs
- [ ] Cannot see members not in coach's programs
- [ ] View member details (limited info)

### 4.5 Attendance (Own Sessions Only)
- [ ] Record attendance for own sessions only
- [ ] View attendance history for own sessions
- [ ] Cannot record attendance for other coaches' sessions

### 4.6 Coaching Notes
- [ ] Create coaching notes for members in own programs
- [ ] View own coaching notes
- [ ] Edit/delete own notes
- [ ] Cannot create notes for members not in own programs

### 4.7 Coach Profile
- [ ] View own profile
- [ ] Edit own profile (name, email, password)

### 4.8 Coach Layout
- [ ] Sidebar shows: Dashboard, Programs, Sessions, Members, Attendance, Notes, Profile
- [ ] Active page highlighted (orange/amber)
- [ ] All pages use orange/amber theme — no layout leakage
- [ ] Mobile menu works

### 4.9 Ownership Security (Critical)
- [ ] Accessing another coach's program by URL manipulation → 403/404
- [ ] Accessing another coach's session by URL manipulation → 403/404
- [ ] Accessing a member not in own programs → 403/404
- [ ] Recording attendance for another coach's session → 403/404

---

## 5. Member Panel (`/member/*`) — Cyan/Blue Theme

### 5.1 Dashboard
- [ ] Dashboard loads with member-specific data (my subscription, my payments, my attendance, my programs)
- [ ] Only shows data for the logged-in member

### 5.2 My Subscription
- [ ] View current subscription details (type, start/end date, status)
- [ ] Shows "No active subscription" if none exists
- [ ] Cannot view other members' subscriptions

### 5.3 My Payments
- [ ] View own payment history
- [ ] Payment details: amount, date, method, receipt number
- [ ] Cannot view other members' payments

### 5.4 My Attendance
- [ ] View own attendance history
- [ ] Shows check-in/check-out times
- [ ] Cannot view other members' attendance records

### 5.5 My Programs
- [ ] View programs the member is enrolled in
- [ ] See program details (coach, schedule, description)
- [ ] Cannot see programs they're not enrolled in

### 5.6 My Sessions
- [ ] View upcoming/past sessions for enrolled programs
- [ ] See session details (date, time, location)

### 5.7 Member Profile
- [ ] View own profile
- [ ] Edit own profile (name, email, password)

### 5.8 Member Layout
- [ ] Sidebar shows: Dashboard, My Subscription, My Payments, My Attendance, My Programs, My Sessions, Profile
- [ ] Active page highlighted (cyan/blue)
- [ ] All pages use cyan/blue theme — no layout leakage
- [ ] Mobile menu works

### 5.9 Ownership Security (Critical)
- [ ] Accessing another member's subscription by URL manipulation → 403/404
- [ ] Accessing another member's payments by URL manipulation → 403/404
- [ ] Cannot modify own data (view-only for subscriptions/payments/attendance)

---

## 6. Cross-Cutting Concerns

### 6.1 Generic Routes (Fallback)
- [ ] `/dashboard` (generic) — accessible but all roles redirect to their specific dashboards on login
- [ ] `/profile` (generic) — accessible, shows profile edit page

### 6.2 Activity Logging
- [ ] Login logged for all 4 roles
- [ ] Logout logged
- [ ] CRUD operations logged (admin/employee actions)

### 6.3 RBAC / Permissions
- [ ] Admin: has ALL permissions
- [ ] Employee: has members.view/create/update, subscriptions.view/create/update, payments.view/create, attendance.view/create
- [ ] Coach: has members.view, attendance.view/create
- [ ] Member: no admin permissions (views own data only through ownership checks)

### 6.4 UI Consistency
- [ ] All admin views use English text consistently
- [ ] All subscription-types views now use English (not Arabic)
- [ ] Button styles consistent within each panel
- [ ] Table layouts consistent within each panel
- [ ] Flash messages (success/error) display correctly after CRUD operations

### 6.5 Responsive Design
- [ ] All 4 panels render correctly on mobile
- [ ] Sidebars collapse on mobile with hamburger menu
- [ ] Tables scroll horizontally on small screens
- [ ] Forms are usable on mobile devices

---

## 7. Edge Cases

- [ ] Creating a subscription with start_date in the past
- [ ] Subscription auto-expiry: `effective_status` shows 'expired' when end_date < today
- [ ] Payment for an expired subscription
- [ ] Deleting a member who has subscriptions/payments/attendance
- [ ] Deleting a coach who has programs/sessions
- [ ] Deleting a program with enrolled members
- [ ] Empty states: each list page shows appropriate message when no records exist
- [ ] Pagination: works correctly with filters applied

---

## 8. Dead Code / Cleanup Notes

> These items were identified during the audit. They are NOT blocking issues.

- [ ] `resources/views/layouts/admin.blade.php` — Legacy Arabic admin layout, 0 views reference it. Safe to delete.
- [ ] `resources/views/layouts/navigation.blade.php` — Old Breeze navigation, 0 references. Safe to delete.
- [ ] Generic `/dashboard` route shows stats (Members, Employees, etc.) to any authenticated user via inline Eloquent queries — consider wrapping stats in `@role('admin')` or restricting the route.

---

## Status Key

- [ ] = Not Tested
- [x] = Passed
- [!] = Failed — needs fix
