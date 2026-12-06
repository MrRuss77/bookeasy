# Book Easy – Database Design

Database name: `bookeasy`
Engine: MySQL (InnoDB, so foreign keys are enforced). Character set: `utf8mb4`, which supports all languages and emoji.

## 1. Tables at a glance

| Table | What it stores | Linked to |
|---|---|---|
| `users` | Customers and admins | – |
| `tour_packages` | The tours that can be booked | `users` (the admin who created it) |
| `itinerary_days` | Day 1, Day 2… of each package | `tour_packages` |
| `activities` | What happens on each day | `itinerary_days` |
| `bookings` | A customer booking a package | `users`, `tour_packages` |
| `booking_activities` | A customer's own (drag-and-drop) version of the itinerary | `bookings`, `activities` |
| `payments` | Money paid for a booking | `bookings` |

Weather and flight information comes live from external APIs, so it is **not** stored in the database.

## 2. Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ bookings : "makes"
    users |o--o{ tour_packages : "creates (admin)"
    tour_packages ||--o{ itinerary_days : "has"
    itinerary_days ||--o{ activities : "contains"
    tour_packages ||--o{ bookings : "is booked in"
    bookings ||--o{ payments : "is paid by"
    bookings ||--o{ booking_activities : "customises"
    activities ||--o{ booking_activities : "is placed in"

    users {
        int user_id PK
        varchar full_name
        varchar email UK
        varchar password_hash
        varchar phone
        enum role
        datetime created_at
        datetime updated_at
    }
    tour_packages {
        int package_id PK
        varchar title
        varchar destination
        text description
        int duration_days
        decimal price
        int max_people
        varchar image
        enum status
        int created_by FK
        datetime created_at
        datetime updated_at
    }
    itinerary_days {
        int day_id PK
        int package_id FK
        int day_number
        varchar title
        text description
    }
    activities {
        int activity_id PK
        int day_id FK
        varchar name
        text description
        time start_time
        varchar location
        int sort_order
    }
    bookings {
        int booking_id PK
        varchar booking_ref UK
        int user_id FK
        int package_id FK
        date travel_date
        int num_travellers
        decimal total_price
        enum status
        datetime created_at
        datetime updated_at
    }
    booking_activities {
        int booking_activity_id PK
        int booking_id FK
        int activity_id FK
        int day_number
        int sort_order
    }
    payments {
        int payment_id PK
        int booking_id FK
        decimal amount
        varchar method
        varchar transaction_id UK
        enum status
        datetime paid_at
        datetime created_at
    }
```

How to read the lines: `||--o{` means "one … to many". For example, one user can make many bookings, but each booking belongs to exactly one user.

## 3. Key design decisions

1. **Passwords are never stored as plain text.** `password_hash` holds the result of PHP's `password_hash()` function, which is why it is 255 characters long.
2. **`role` lives in `users`.** Customers and admins log in the same way, and the role decides which pages they can open.
3. **Itinerary is split into days and activities.** One package has many days, and one day has many activities. This makes day-by-day management straightforward.
4. **`sort_order` makes drag-and-drop possible.** When an activity is dragged to a new position, only its `sort_order` (and, in `booking_activities`, its `day_number`) changes.
5. **The package itinerary and the customer's version are kept apart.** `activities` is the admin's master copy. `booking_activities` is each customer's personalised copy, so one customer's changes never affect anyone else.
6. **`total_price` is copied into `bookings`.** If an admin later changes a package price, old bookings still show what the customer actually paid.
7. **Booking history is protected.** You cannot delete a user or package that still has bookings (`ON DELETE RESTRICT`), so records are never lost by accident.
8. **Child rows are cleaned up automatically.** Deleting a package also deletes its days and activities (`ON DELETE CASCADE`).
9. **One booking can have several payments.** This allows for a failed attempt followed by a successful one, or a deposit plus a final payment.
10. **Money uses `DECIMAL(10,2)`, not `FLOAT`.** Floating-point numbers can produce rounding errors such as 19.999999.

## 4. Foreign key rules

| Foreign key | On delete of parent | Reason |
|---|---|---|
| `tour_packages.created_by` → `users` | SET NULL | Keep the package even if the admin account is removed |
| `itinerary_days.package_id` → `tour_packages` | CASCADE | Days mean nothing without their package |
| `activities.day_id` → `itinerary_days` | CASCADE | Activities mean nothing without their day |
| `bookings.user_id` → `users` | RESTRICT | Protect booking history |
| `bookings.package_id` → `tour_packages` | RESTRICT | Protect booking history |
| `booking_activities.booking_id` → `bookings` | CASCADE | A customised plan belongs to its booking |
| `booking_activities.activity_id` → `activities` | RESTRICT | Don't silently remove an activity a customer has planned |
| `payments.booking_id` → `bookings` | RESTRICT | Never lose payment records |
