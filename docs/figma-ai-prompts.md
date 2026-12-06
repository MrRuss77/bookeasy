# Book Easy – Figma AI Prompt Pack

Figma AI gives much better results with **one screen per prompt** than with one huge prompt.
For each screen: paste the **Style block** first, then that screen's prompt.
Generate the screens in this order, so the later ones copy the look of the earlier ones.

> Academic note: record in your report and progress log that the first drafts were generated with Figma AI and then edited by you. Most universities require you to declare AI-assisted work.

---

## Style block (paste before EVERY screen prompt)

```
Act as a senior UI/UX designer. This is one screen of "Book Easy", a tour package booking and travel management website for tours in Nepal. Desktop frame 1440px wide, 12-column grid, 1200px content width. Clean, modern, professional, like a real commercial travel platform.
Colours: Navy #0B2545 (headings, navbar text, primary buttons), Sky blue #0EA5E9 (links, icons, highlights, active states), Light sky #E0F2FE (section backgrounds, selected filters), White #FFFFFF (cards, page), Text #1F2937, Muted text #6B7280, Border #E5E7EB, Success #16A34A, Error #DC2626. White text only on navy, never on sky blue.
Fonts: Poppins SemiBold for headings (H1 48, H2 32, H3 24), Inter Regular for body (16) and labels (14).
Spacing on an 8px grid. Buttons 48px high, 8px radius. Cards 12px radius with a soft shadow. Use auto layout and named, reusable components (Navbar, Button, Input, Package Card, Footer).
Navbar: "Book Easy" logo left; Home, Destinations, Tour Packages, About Us, Contact centre; Login (outline) and Register (navy) buttons right.
Use realistic Nepal travel photos and sample data: Pokhara, Chitwan, Kathmandu, Lumbini, Everest Base Camp, Mustang. Prices in Nepali rupees, e.g. "Rs 15,000 / person".
```

---

## Prompt 1 – Homepage

```
Design the Homepage:
1. Navbar.
2. Full-width hero with a mountain/lake photo and dark overlay. Heading "Discover Your Next Adventure". Subtitle "Plan, customise and book your perfect journey in one place." A white search bar: Destination dropdown, Travel date picker, Travellers dropdown, navy "Search" button.
3. "Popular Destinations": 4 rounded image tiles with destination name and "12 packages".
4. "Featured Tour Packages": 3 package cards (image, destination badge, title, duration "3 Days", price "From Rs 15,000 / person", "View Details" button).
5. "How It Works": 3 steps with icons: Choose a package, Customise your itinerary, Book and pay securely.
6. "Why Choose Book Easy": 4 features: Flexible day-by-day itineraries, Live weather updates, Secure online payment, Flight information.
7. "What Our Travellers Say": 3 testimonial cards with photo, name, star rating, short quote.
8. Navy footer: logo and tagline, Quick Links, Contact (phone, email, Kathmandu address), social icons, "© 2026 Book Easy".
```

## Prompt 2 – Login

```
Design the Login page. Split layout: left half a large travel photo with the quote "Your next adventure starts here"; right half a centred form.
Form: Book Easy logo, heading "Welcome back", muted subtitle "Log in to manage your bookings". Email field. Password field with show/hide eye icon. Row with "Remember me" checkbox on the left and "Forgot password?" link on the right. Full-width navy "Log In" button. Text "Don't have an account? Register" with Register as a sky-blue link.
Also show a second version of the form with a red error banner: "Incorrect email or password."
```

## Prompt 3 – Register

```
Design the Register page using the same split layout as the Login page.
Heading "Create your account". Fields: Full name, Email address, Phone number (marked optional), Password with show/hide icon and helper text "At least 8 characters, including a number", Confirm password. Checkbox "I agree to the Terms & Conditions". Full-width navy "Create Account" button. Text "Already have an account? Log in".
Also show the Email field in an error state with red text: "This email is already registered."
```

## Prompt 4 – Tour Package Listing

```
Design the Tour Packages listing page.
Navbar. Page heading "Tour Packages" with "24 packages found". Search box "Search packages or destinations".
Left filter sidebar (white card): Destination checkboxes, Price range (min and max inputs), Duration radio buttons (1-3 days, 4-7 days, 8+ days), navy "Apply Filters" button and "Clear all" link.
Right side: "Sort by" dropdown (Price low to high, Price high to low, Duration) and a 3-column grid of 9 package cards: image, destination badge, package name, one-line description, duration, price per person, "View Details" button.
Pagination at the bottom. Footer.
```

## Prompt 5 – Package Details

```
Design the Tour Package Details page for "Pokhara Getaway – 3 Days".
Breadcrumb: Home > Tour Packages > Pokhara Getaway. Image gallery: 1 large image plus 4 thumbnails.
Left column: title, info row (location pin "Pokhara", clock "3 Days", people "Max 20 people"), "Overview" paragraph. "Day-by-Day Itinerary" as an accordion: Day 1 Arrival (09:00 Hotel check-in, 14:00 Phewa Lake boating) expanded; Day 2 Sarangkot Sunrise and Day 3 Departure collapsed. "What's Included" with green ticks (Hotel, Transport, Guide, Breakfast) and "Not Included" with red crosses (Flights, Lunch, Personal expenses).
Right column, sticky booking card: "Rs 15,000 / person", Travel date picker, Travellers stepper (- 2 +), Total "Rs 30,000", navy "Book Now" button, outline "Customise Itinerary" button. Below it a weather card: "Pokhara, Sunny 24°C" with a 3-day forecast.
```

## Prompt 6 – Itinerary Customisation (key feature)

```
Design the Itinerary Customisation page for a booked trip "Pokhara Getaway – 3 Days, 10 Jan 2027".
Heading "Customise Your Itinerary" and helper text "Drag activities to reorder them or move them to another day."
Three columns side by side: Day 1, Day 2, Day 3. Each has a header (day number and title) and a list of activity cards. Each card shows a drag handle (6 dots), activity name, time, a one-line description and a location pin.
Show one card being dragged: slightly rotated, with a shadow, and a sky-blue dashed drop placeholder where it will land.
Locked activities (e.g. "Hotel check-in", "Airport transfer") show a lock icon and a grey background and cannot be moved.
Top-right: "Reset to original" link, outline "Cancel" button and navy "Save Itinerary" button. Show a small yellow "Unsaved changes" pill next to the heading.
Keep it simple and uncluttered.
```

## Prompt 7 – User Dashboard

```
Design the customer dashboard. Left sidebar menu: Dashboard, My Bookings, Saved Itineraries, Payment History, Profile, Logout.
Main area: "Welcome back, Russ" heading. Profile card (photo, name, email, phone, "Edit Profile").
"Upcoming Trips": 2 cards with image, package name, travel date, status badge (Confirmed green, Pending amber), and "View Itinerary" link.
"My Bookings" table: Booking Ref (e.g. BE-2026-00012), Package, Travel Date, Travellers, Total, Status badge, Action.
"Payment History" table: Date, Booking Ref, Amount, Method, Status (Paid, Failed, Refunded badges).
```

## Prompt 8 – Admin Dashboard

```
Design the admin dashboard. Navy left sidebar: Overview, Tour Packages, Itineraries, Bookings, Users, Payments, Logout.
Top: 4 stat cards (Total Users 1,248; Total Bookings 356; Active Packages 24; Revenue Rs 4,250,000) with small trend arrows.
Below: a "Bookings per month" bar chart and a "Recent Bookings" table (Ref, Customer, Package, Date, Status badge, View/Edit actions).
Also design a "Manage Tour Packages" table view: thumbnail, title, destination, duration, price, status toggle (Active/Inactive), Edit and Delete icon buttons, with a navy "+ Add Package" button at the top right.
```

---

## After generating each screen
1. Check the colours and fonts match the Style block. AI often drifts, so fix them by hand.
2. Replace any fake brand logos or copyrighted images with free Unsplash photos.
3. Rename the frame (e.g. `01 Homepage`) and move it to the `04 Desktop Screens` page.
4. Export it as PNG into `docs/design/`.

## Things to tell your supervisor (design ↔ database)
- "Remember me" and "Forgot password" need **one extra table** later (`password_resets`, plus a remember-me token). These are planned for the authentication sprint.
- "Saved Itineraries" uses the `booking_activities` table. Locked activities will need a small extra column (`is_movable` on `activities`), which we'll add when building drag-and-drop.
- The weather card uses the Weather API and stores nothing. Flight information (Prompt 1 feature list) will get its own screen in a later sprint.
