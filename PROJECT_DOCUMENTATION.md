# HopeBridge Project Documentation

This document provides a comprehensive, simplified breakdown of your graduation project's structure, files, and code logic. You can use this guide to confidently explain the inner workings of your application to professors or evaluators.

---

## 🏗️ 1. Project Overview & Architecture
Your project is built using **Laravel**, a powerful PHP framework that strictly follows the **MVC (Model-View-Controller)** design pattern. This means the code is separated into three logical groups:
1. **Models:** Handles communication with the Database.
2. **Views:** The HTML/CSS screens the user actually sees.
3. **Controllers:** The "brain" that receives user input, talks to the Models, and sends data back to the Views.

---

## 🗄️ 2. The Database (Migrations & Models)
Located in `database/migrations` and `app/Models`. These files define the structure of your database tables and how they link together.

*   **`User.php`**: The central account system. Every person logs in through a User account. Users have a specific **role** (`admin`, `requester`, `donor`, `organization`) which dictates what they are allowed to do.
*   **`Organization.php`**: Represents a charity group. A User can be permanently tied to an Organization via an `organization_id`.
*   **`HelpRequest.php`**: This is the "Case" (e.g., someone asking for food or money). It belongs to a Requester, but is also strictly affiliated with an Organization for verification.
*   **`Donation.php`**: Records pledges made by Donors. We recently updated this table to track whether a pledge is `one-time` or a `monthly` subscription.
*   **`Feedback.php`**: Stores the testimonials written by donors that dynamically appear on the public landing page.

---

## 🧠 3. The Controllers (The Logic)
Located in `app/Http/Controllers`. These files execute the core business logic of the platform.

*   **`Auth/RegisteredUserController.php`**
    *   *What it does:* Handles new user signups. 
    *   *Key Detail:* We customized this to intercept users during registration. If they sign up as a "Requester", it forces them to select an affiliated Organization from a dropdown and sets their account immediately to `is_approved_by_org = false` (locking them out to prevent fraud).
*   **`RequestController.php`**
    *   *What it does:* Manages the `HelpRequests` (Cases).
    *   *Key Detail:* The `store()` method validates form submissions. It automatically pulls the user's `organization_id` behind the scenes and attaches it to the case so the correct organization can review it. It also fetches the public, approved cases to display on the landing page via the `index()` method.
*   **`OrganizationController.php`**
    *   *What it does:* The dedicated engine for the Organization Dashboard.
    *   *Key Detail:* It pulls unverified requesters and unverified cases, displaying them to the organization manager. It contains `approveRequester()` and `approveCase()` functions, placing the power of verification locally in the hands of organizations rather than relying solely on the Admin.
*   **`DonationController.php`**
    *   *What it does:* Processes incoming pledges. 
    *   *Key Detail:* Validates whether a donor is giving Money or In-Kind items, records their exact monetary value and `frequency` (One-Time vs Monthly), and increments the `monetary_collected` counter on the associated Case.

---

## 🖥️ 4. The Views (The User Interface)
Located in `resources/views/`. These files use Laravel "Blade", which allows us to mix PHP logic smoothly into HTML code.

*   **`auth/register.blade.php`**
    *   *What it does:* The signup screen. It uses **JavaScript** to dynamically hide and show specific fields. For example, if you click "Applicant", the Organization Dropdown appears. If you select "Organization", an Organization Name text box appears.
*   **`requester/dashboard.blade.php`**
    *   *What it does:* The Applicant's personal portal. It features a security lockout: If the applicant hasn't been approved yet, Blade uses an `@if` statement to render a grey, disabled button and a yellow warning banner, preventing case submission.
*   **`organization/dashboard.blade.php`**
    *   *What it does:* A tabulated interface with "Pending Accounts", "Pending Cases", and "Approved Cases". Organizations use this to securely review and approve operations tied strictly to their name.
*   **`cases/show.blade.php`**
    *   *What it does:* The detailed public page for a specific Case. 
    *   *Key Detail:* This contains the highly customized **Donation Panel**. We used JavaScript here to create interactive "Pills" for toggling between Money and Clothes, quick-select amount buttons ($10, $25, etc.), and Frequency toggles (One-time vs Monthly). It updates the hidden HTML form fields dynamically right before the user submits their payment intent.

---

## 🚦 5. Security and Routing (`routes/web.php`)
This file maps every URL (like `/dashboard` or `/donate`) to the specific Controller that should handle it.

*   **Middleware (`RoleMiddleware.php`)**: We implemented "bouncer" logic. In `web.php`, groups of URLs are protected by `middleware(['role:admin'])` or `role:organization`. If a Donor attempts to hack the URL and visit `/organization/dashboard`, the Middleware automatically blocks them and throws an error, ensuring data boundaries are perfectly respected.

---

### In Summary (Your "Elevator Pitch")
*"HopeBridge is a secure, role-based charity platform. It uniquely shifts verification power away from a single Admin by introducing a decentralized 'Organization' hierarchy. Requesters must affiliate with an Organization, whose managers act as localized gatekeepers verifying both the Requester's identity and their specific cases. Once verified, cases are published for Donors, who can engage through a modern, interactive checkout interface supporting both one-time and recurring monthly pledges."*
