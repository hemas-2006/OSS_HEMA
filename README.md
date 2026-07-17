# Eco Points - Smart Recycling Reward System

A simple PHP + MySQL web application built for a microproject.
Citizens drop off recyclable waste (plastic, paper, metal, glass,
e-waste) and earn **eco points** based on the type and quantity of
waste. The system tracks users, waste categories, and recycling
records, and shows a leaderboard of top recyclers.

---

## 1. Requirements

- XAMPP / WAMP / MAMP (or any Apache + PHP + MySQL stack)
- PHP 7.4 or higher
- MySQL / MariaDB

---

## 2. Setup Instructions

1. Copy the folder `eco_points_recycling_system` into your server's
   web root:
   - XAMPP (Windows): `C:\xampp\htdocs\`
   - XAMPP (Mac/Linux): `/opt/lampp/htdocs/`
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Click **Import**, choose the file `schema.sql` from this project,
   and click **Go**.
   - This creates the database `eco_points_db`, its 3 tables, and
     inserts a few sample rows so the demo isn't empty.
5. Open your browser and go to:
   `http://localhost/eco_points_recycling_system/index.php`

That's it — the dashboard should load with sample data.

If your MySQL username/password is different from the default
(`root` / no password), edit the top of **config.php** and change
`$db_user` and `$db_pass`.

---

## 3. Project Structure

```
eco_points_recycling_system/
│
├── config.php              -> database connection (single source of truth)
├── schema.sql               -> creates database + tables + sample data
├── index.php                 -> dashboard (stats + leaderboard)
│
├── css/
│   └── style.css             -> all styling (green "eco" theme)
│
├── includes/
│   ├── header.php            -> navigation bar (shared across pages)
│   └── footer.php             -> page footer (shared across pages)
│
├── users/                    -> CRUD for citizens
│   ├── list.php    (Read)
│   ├── add.php     (Create)
│   ├── edit.php    (Update)
│   └── delete.php  (Delete)
│
├── categories/               -> CRUD for waste types & their point rate
│   ├── list.php    (Read)
│   ├── add.php     (Create)
│   ├── edit.php    (Update)
│   └── delete.php  (Delete)
│
└── records/                  -> CRUD for recycling submissions (MAIN module)
    ├── list.php    (Read)
    ├── add.php     (Create)
    ├── edit.php    (Update)
    └── delete.php  (Delete)
```

---

## 4. Database Design (for your report / viva)

**users** — id, name, email (unique), phone, join_date
**waste_categories** — id, category_name (unique), points_per_kg
**recycling_records** — id, user_id (FK), category_id (FK),
quantity_kg, points_earned, date_submitted

- `recycling_records.user_id` → references `users.id`
- `recycling_records.category_id` → references `waste_categories.id`
- Both foreign keys use `ON DELETE CASCADE`, so deleting a user or
  category automatically removes their related recycling records
  (keeps the database consistent, no orphan rows).
- A user's **total points are never stored directly** — they are
  calculated on the fly with `SUM()` + `GROUP BY` in `index.php`.
  This is good practice: it avoids the stored value going "out of
  sync" with the actual records (a common DB design talking point).

---

## 5. How Each Evaluation Point Is Covered

| Requirement | Where to show it |
|---|---|
| PHP–MySQL connectivity | `config.php` — uses `mysqli_connect()` with error handling |
| CRUD operations | `users/`, `categories/`, `records/` folders — each has list/add/edit/delete |
| Input validation | Every `add.php` / `edit.php` checks empty fields, email format (`filter_var`), phone digits (`preg_match`), positive numbers (`is_numeric`) |
| Error handling | `config.php` (connection failure), and every query checks `if (!$result)` / `mysqli_error($conn)` before proceeding |
| SQL Injection protection | All queries that use user input use **prepared statements** (`mysqli_prepare` + `mysqli_stmt_bind_param`) |
| UI Design | `css/style.css` — clean card-based layout, consistent nav bar, color-coded buttons |
| Real-world logic | `records/add.php` auto-calculates `points_earned = quantity_kg × points_per_kg` from the chosen category |

---

## 6. Suggested Demo Flow (for presentation)

1. Show the **Dashboard** — explain the 3 stat boxes and leaderboard.
2. Go to **Waste Categories** → show the point rates, add a new
   category (e.g. "Cardboard", 6 pts/kg) to demonstrate CREATE.
3. Go to **Users** → add a new user, show email/phone validation by
   submitting an invalid email or 5-digit phone first.
4. Go to **Recycling Records** → add a new record, pick the new
   user + new category, enter quantity, and show how the points
   preview updates live, then submit and show it appear in the list
   and update the Dashboard leaderboard.
5. Edit a record's quantity → show the points recalculate.
6. Delete a record → confirm dialog → row disappears.
7. (Optional) Delete a user → mention that their records are
   auto-removed via `ON DELETE CASCADE` — good DB design point.

---

## 7. Notes

- This project intentionally uses plain **procedural PHP with
  mysqli** (not OOP or a framework) and heavy comments, so it is
  easy to read line-by-line and explain confidently in a viva.
- No login/authentication system is included, since it wasn't part
  of the requirements — this keeps the project focused on CRUD,
  validation, and DB connectivity as asked.
