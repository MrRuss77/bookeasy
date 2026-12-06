# Book Easy – Figma UI/UX Design Brief

This brief is your plan for Task 3. Work through the parts in order. Each one builds on the one before it.

**Screens to design (desktop, 1440 px wide):**
1. Homepage
2. Login
3. Register
4. Tour package listing
5. Package details

**Design goals:** modern, clean, easy to use, trustworthy (people are paying money), and consistent across every page.

---

## Part 1 – Set up the Figma file

1. Go to figma.com and sign up for a free account. The **Education plan** is free for students: apply with your college email.
2. Click **New design file** and rename it **Book Easy – UI Design**.
3. In the left panel, create these **pages**. Click **+** next to "Pages" for each one:
   - `01 Cover`: project name, your name, date
   - `02 Style Guide`: colours, fonts, spacing
   - `03 Components`: buttons, inputs, cards, navbar, footer
   - `04 Desktop Screens`: the 5 screens
   - `05 Prototype`: (optional) a copy of the screens with click-through links

**Why separate pages?** Your supervisor can see your *design system* (Parts 2–3) separately from the screens. That shows you designed deliberately, not randomly.

---

## Part 2 – Style Guide (page `02 Style Guide`)

Create these as **Figma Styles**, not just one-off colours, so every screen uses exactly the same values. To create one: select a shape, click the four-dots icon next to *Fill*, then **+**, and give the style a name.

### Colours

| Style name | Hex | Use it for |
|---|---|---|
| `Primary/600` | `#0F766E` | Main buttons, links, active menu item |
| `Primary/700` | `#115E59` | Button hover state |
| `Primary/50` | `#F0FDFA` | Light background sections, selected filters |
| `Accent/700` | `#C2410C` | **"Book Now"** button and price highlights only |
| `Text/Primary` | `#1F2937` | Headings and body text |
| `Text/Muted` | `#6B7280` | Helper text, labels, captions |
| `Border` | `#E5E7EB` | Input borders, card borders, dividers |
| `Background` | `#F9FAFB` | Page background |
| `White` | `#FFFFFF` | Cards, navbar, input backgrounds |
| `Success` | `#16A34A` | "Booking confirmed", success messages |
| `Error` | `#DC2626` | Form errors |

Teal suggests travel (sea, nature) and calm trust. Burnt orange is used *only* for booking actions, so the most important button always stands out. White text on both colours meets accessibility contrast rules (WCAG AA).

### Typography

Use two Google Fonts. Both are built into Figma.
- **Poppins** for headings (friendly, modern)
- **Inter** for body text and forms (very readable)

| Style name | Font | Size / Line height | Weight |
|---|---|---|---|
| `Heading/H1` | Poppins | 48 / 56 | SemiBold |
| `Heading/H2` | Poppins | 32 / 40 | SemiBold |
| `Heading/H3` | Poppins | 24 / 32 | Medium |
| `Body/Large` | Inter | 18 / 28 | Regular |
| `Body/Regular` | Inter | 16 / 24 | Regular |
| `Body/Small` | Inter | 14 / 20 | Regular |
| `Label` | Inter | 14 / 20 | Medium |
| `Caption` | Inter | 12 / 16 | Regular |

### Spacing, corners and shadows

- **8 px spacing rule:** every gap and padding is a multiple of 8 (8, 16, 24, 32, 48, 64, 96).
- **Corner radius:** 8 px for buttons and inputs, 12 px for cards, 999 px for pills and badges.
- **Card shadow (Effect style `Shadow/Card`):** Drop shadow, Y 4, Blur 12, colour `#000000` at 8%.

### Layout grid

On every desktop screen frame: Layout grid → **Columns**, Count **12**, Type **Center**, Width **80**, Gutter **24**. This gives a 1,200 px content area centred on the 1,440 px frame.

---

## Part 3 – Components (page `03 Components`)

Build each one with **Auto Layout** (Shift + A), then turn it into a component (Ctrl + Alt + K). Afterwards, changing the main component updates every copy across all screens.

| Component | Variants | Details |
|---|---|---|
| **Button** | Primary · Secondary (outline) · Book Now (accent) · Disabled | Height 48, padding 16 × 24, `Label` text, radius 8 |
| **Input field** | Default · Focus (teal border) · Error (red border + red message) | Label above, height 48, radius 8, 1 px `Border` |
| **Navbar** | Logged out · Logged in | Logo left · Home, Packages, About, Contact centre · Login + Sign Up (or user name + My Bookings) right. Height 72, white |
| **Package card** | – | Image (4:3) · destination badge · title (H3) · duration "5 Days" · price "From Rs 15,000 / person" · "View Details" button |
| **Footer** | – | Logo + short tagline · Quick links · Contact · social icons · © 2026 Book Easy |
| **Badge** | Destination · Duration · Status | Pill shape, `Caption` text |

Free Figma plugins worth installing: **Unsplash** (free travel photos), **Iconify** (icons), **Lorem ipsum** (placeholder text).

---

## Part 4 – Screens (page `04 Desktop Screens`)

Create a **Frame** (F), choose **Desktop 1440 × 1024**, and let the height grow as you add content. The wireframes below show *what goes where*. Your job in Figma is to make them look good.

### Screen 1 – Homepage

```
┌───────────────────────────────────────────────────────────────┐
│ NAVBAR  [Book Easy]   Home Packages About Contact  [Login][Sign Up] │
├───────────────────────────────────────────────────────────────┤
│ HERO (full-width travel photo, dark overlay so text is readable)│
│   H1: "Discover Nepal, Your Way"                                │
│   Body/Large: "Book tour packages and customise every day"      │
│   ┌ SEARCH BAR ───────────────────────────────────────────┐    │
│   │ Destination ▾ │ Travel date 📅 │ Travellers ▾ │ [Search] │   │
│   └────────────────────────────────────────────────────────┘    │
├───────────────────────────────────────────────────────────────┤
│ H2: Featured Packages                         View all →        │
│ [Package card] [Package card] [Package card]                    │
├───────────────────────────────────────────────────────────────┤
│ H2: How Book Easy Works  (3 steps with icons)                   │
│  ① Browse packages   ② Customise your itinerary   ③ Book & pay  │
├───────────────────────────────────────────────────────────────┤
│ H2: Why Choose Us  (4 small feature boxes)                      │
│  Secure payments · Live weather · Flexible itineraries · 24/7   │
├───────────────────────────────────────────────────────────────┤
│ CTA BANNER (Primary/600 bg): "Ready for your next trip?" [Explore] │
├───────────────────────────────────────────────────────────────┤
│ FOOTER                                                          │
└───────────────────────────────────────────────────────────────┘
```
"How it works" points out your unique feature, drag-and-drop customisation, on the very first page.

### Screen 2 – Login

```
┌──────────────────────────────┬────────────────────────────────┐
│                              │   [Book Easy logo]              │
│   Large travel photo         │   H2: Welcome back              │
│   with short quote:          │   Body/Small (muted):           │
│   "Your next adventure       │     "Log in to manage your      │
│    starts here"              │      bookings"                  │
│                              │   Email        [__________]     │
│   (left half, 720 px)        │   Password     [________ 👁]    │
│                              │   [ Log In  (Primary, full) ]   │
│                              │   Don't have an account? Sign up│
└──────────────────────────────┴────────────────────────────────┘
```
Also design **one error state**: a red banner reading "Incorrect email or password". Use this one message for both mistakes and never say which one was wrong; that's a security best practice.

### Screen 3 – Register

Same split layout as Login, so the two pages feel connected. The fields match the `users` table:

| Field | Required | Notes |
|---|---|---|
| Full name | ✅ | `full_name` |
| Email | ✅ | `email`, must be unique |
| Phone | optional | `phone` |
| Password | ✅ | Helper text: "At least 8 characters, including a number" |
| Confirm password | ✅ | Not stored, only checked |
| ☐ I agree to the Terms & Conditions | ✅ | |

Button: **Create Account**. Below it: "Already have an account? Log in".
Design **one error state**, for example "This email is already registered" shown under the Email field.

### Screen 4 – Package Listing

```
┌───────────────────────────────────────────────────────────────┐
│ NAVBAR                                                          │
├───────────────────────────────────────────────────────────────┤
│ H1: Tour Packages        Body: "24 packages found"              │
├──────────────┬────────────────────────────────────────────────┤
│ FILTERS      │  Sort by: [Price: Low to High ▾]                 │
│ (sidebar,    │                                                  │
│  3 columns)  │  [card] [card] [card]                            │
│ Destination  │  [card] [card] [card]                            │
│  ☐ Pokhara   │  [card] [card] [card]                            │
│  ☐ Chitwan   │                                                  │
│ Price range  │        « 1  2  3 »   (pagination)                │
│  [min]–[max] │                                                  │
│ Duration     │                                                  │
│  ○ 1–3 days  │                                                  │
│  ○ 4–7 days  │                                                  │
│ [Apply]      │                                                  │
├──────────────┴────────────────────────────────────────────────┤
│ FOOTER                                                          │
└───────────────────────────────────────────────────────────────┘
```
Filters match the database columns `destination`, `price` and `duration_days`, so they'll be easy to build in PHP later.

### Screen 5 – Package Details

```
┌───────────────────────────────────────────────────────────────┐
│ NAVBAR                                                          │
│ Breadcrumb: Home › Packages › Pokhara Getaway                  │
├───────────────────────────────────────────────────────────────┤
│ IMAGE GALLERY: 1 large photo + 4 small thumbnails              │
├────────────────────────────────────────┬──────────────────────┤
│ H1: Pokhara Getaway                    │ BOOKING CARD (sticky) │
│ 📍 Pokhara · 🕒 3 Days · 👥 Max 20     │ Rs 15,000 / person    │
│                                        │ Travel date [📅    ]  │
│ H2: Overview                           │ Travellers  [ - 2 + ] │
│ Description paragraph…                 │ ───────────────────── │
│                                        │ Total     Rs 30,000   │
│ H2: Day-by-Day Itinerary               │ [ BOOK NOW (Accent) ] │
│ ▼ Day 1 – Arrival                      │ Free cancellation…    │
│    09:00  Hotel check-in               ├──────────────────────┤
│    14:00  Phewa Lake boating           │ WEATHER WIDGET        │
│ ▶ Day 2 – Sarangkot sunrise            │ Pokhara ☀ 24°C        │
│ ▶ Day 3 – Departure                    │ Next 3 days forecast  │
│                                        │ (from Weather API)    │
│ H2: What's Included / Not Included     │                       │
│ ✔ Hotel  ✔ Transport  ✘ Flights        │                       │
├────────────────────────────────────────┴──────────────────────┤
│ FOOTER                                                          │
└───────────────────────────────────────────────────────────────┘
```
The itinerary accordion is built from `itinerary_days` → `activities`. The weather widget is a placeholder for the Weather API feature, so your supervisor can see where it will appear.

---

## Part 5 – Prototype (optional, but impressive)

On the **Prototype** tab (top right), drag connections between screens:
- Homepage "Sign Up" → Register; "Login" → Login
- Homepage package card → Package Details
- Navbar "Packages" → Package Listing
- Listing card → Package Details
- Register "Already have an account? Log in" → Login

Press **▶ Present** to click through it like a real website.

---

## Part 6 – Export and share

1. Select each screen frame. In the right panel's **Export** section, choose PNG at 1x and click **Export**.
2. Save the images in the project folder `docs/design/`, for example `01-homepage.png`.
3. Click **Share** → "Anyone with the link" → **can view**, and copy the link.
4. Paste the Figma link into `README.md` and the progress log.

---

## Checklist – Task 3 is done when…

- [ ] Colour styles and text styles are created (Style Guide page)
- [ ] Button, input, navbar, package card and footer components exist
- [ ] All 5 screens are designed using those styles and components
- [ ] Login and Register each show one error state
- [ ] (Optional) Prototype links work in Present mode
- [ ] PNG exports are in `docs/design/` and the Figma view link is shared
