# 📊 DIAGRAM SYNTAX FOR DRAW.IO / LUCIDCHART
## Kostku.id - Rental Kos & Kontrakan Platform

---

## 🗄️ 1. ERD (Entity Relationship Diagram)

### Tables and Relationships

```
┌─────────────────┐
│     admins      │
├─────────────────┤
│ 🔑 id (PK)      │
│    username     │
│    password     │
└─────────────────┘

┌─────────────────┐
│      users      │ ⭐ NEW
├─────────────────┤
│ 🔑 id (PK)      │
│    name         │
│    email (UK)   │
│    password     │
│    phone        │
│    created_at   │
└─────────────────┘

┌──────────────────────┐
│     properties       │
├──────────────────────┤
│ 🔑 id (PK)           │
│    name              │
│    city              │
│    address           │
│    price_month       │
│    description       │
│    property_type     │
│    available_from    │
│    created_at        │
└──────────────────────┘
         │
         │ 1
         │
         │
         │ N
         ▼
┌──────────────────────┐
│   property_photos    │
├──────────────────────┤
│ 🔑 id (PK)           │
│ 🔗 property_id (FK)  │ ──ON DELETE CASCADE
│    filename          │
│    is_primary        │
│    created_at        │
└──────────────────────┘

┌─────────────────┐
│   facilities    │
├─────────────────┤
│ 🔑 id (PK)      │
│    name         │
└─────────────────┘
         ▲
         │ N
         │
┌──────────────────────┐
│  property_facility   │ ◄── Junction Table
├──────────────────────┤
│ 🔑🔗 property_id (FK)│ ──ON DELETE CASCADE
│ 🔑🔗 facility_id (FK)│ ──ON DELETE CASCADE
└──────────────────────┘
         │
         │ N
         ▼
┌──────────────────────┐
│     properties       │
└──────────────────────┘
```

### ERD Relationships Summary

**Notation:**
- 🔑 = Primary Key
- 🔗 = Foreign Key
- UK = Unique Key
- 1:N = One to Many
- N:N = Many to Many

**Relationships:**
1. `properties` (1) → (N) `property_photos`
   - One property has many photos
   - CASCADE DELETE

2. `properties` (N) ↔ (N) `facilities`
   - Many-to-many via `property_facility`
   - CASCADE DELETE

---

## 📈 2. CONTEXT DIAGRAM (Level 0)

```
┌─────────────┐
│             │
│    GUEST    │ ◄── Browse properties
│   (User)    │ ◄── Search & Filter
│             │
└─────┬───────┘
      │
      │ View properties
      │ Register account
      ▼
┌─────────────────────────────┐
│                             │
│   KOSTKU.ID SYSTEM          │ ◄── Login/Logout
│   (Rental Kos Platform)     │ ◄── Contact owner (WhatsApp)
│                             │
└─────────────┬───────────────┘
              │
              │ Manage properties
              │ Upload photos
              │ View dashboard
              ▼
      ┌───────────────┐
      │               │
      │     ADMIN     │
      │               │
      └───────────────┘

External Entities:
- GUEST/USER: Browse, search, register, login, contact
- ADMIN: Manage properties, photos, facilities
```

---

## 🔄 3. DFD LEVEL 0 (Data Flow Diagram)

```
           ┌──────────┐
           │  GUEST   │
           └────┬─────┘
                │
        Search  │  Property Data
        Request │
                ▼
    ┌───────────────────────────┐
    │                           │
    │   KOSTKU.ID SYSTEM        │
    │   (Main Application)      │
    │                           │
    └───────────┬───────────────┘
                │
    Login Data  │  User Info
    Property    │  Search Results
    Request     │
                ▼
          ┌──────────┐
          │ DATABASE │
          └──────────┘
                ▲
    Property    │  Photo Data
    Data        │  Facility Data
                │
    ┌───────────┴───────────────┐
    │                           │
    │   ADMIN PANEL             │
    │   (Management System)     │
    │                           │
    └───────────┬───────────────┘
                │
                │ CRUD Operations
                │
         ┌──────┴─────┐
         │   ADMIN    │
         └────────────┘
```

---

## 🔄 4. DFD LEVEL 1 (Detailed Data Flow)

### Process Breakdown:

```
┌─────────┐
│  USER   │
└────┬────┘
     │
     │ 1.1 Browse properties
     ▼
┌────────────────┐     Property    ┌──────────────┐
│ 1.0 SEARCH &   │ ──────────────► │ D1: Property │
│ FILTER PROCESS │                 │    Database  │
└────────────────┘                 └──────────────┘
     │                                     │
     │ Filtered Results                   │
     ▼                                     │
┌────────────────┐                        │
│ 2.0 DISPLAY    │ ◄──────────────────────┘
│ PROPERTIES     │
└────────────────┘
     │
     │ 2.1 View Detail
     ▼
┌────────────────┐     Photo Data  ┌──────────────┐
│ 3.0 PROPERTY   │ ◄───────────────│ D2: Photos   │
│ DETAIL         │                 │    Database  │
└────────────────┘                 └──────────────┘
     │
     │ 3.1 Contact Request
     ▼
┌────────────────┐
│ 4.0 AUTH       │     User Data   ┌──────────────┐
│ CHECK          │ ◄───────────────│ D3: Users    │
└────────────────┘                 │    Database  │
     │                             └──────────────┘
     │ 4.1 Authenticated
     ▼
┌────────────────┐
│ 5.0 CONTACT    │
│ OWNER (WA)     │
└────────────────┘

ADMIN SIDE:
┌──────────┐
│  ADMIN   │
└────┬─────┘
     │
     │ 6.1 Login
     ▼
┌────────────────┐     Admin Data  ┌──────────────┐
│ 6.0 ADMIN      │ ◄───────────────│ D4: Admins   │
│ AUTH           │                 │    Database  │
└────────────────┘                 └──────────────┘
     │
     │ 6.2 Authenticated
     ▼
┌────────────────┐
│ 7.0 PROPERTY   │     CRUD        ┌──────────────┐
│ MANAGEMENT     │ ◄──────────────►│ D1: Property │
└────────────────┘                 └──────────────┘
     │
     │ 7.1 Photo Upload
     ▼
┌────────────────┐     Upload      ┌──────────────┐
│ 8.0 PHOTO      │ ─────────────── │ D2: Photos   │
│ MANAGEMENT     │                 │    Database  │
└────────────────┘                 └──────────────┘

Data Stores:
- D1: Property Database (properties, property_facility)
- D2: Photos Database (property_photos)
- D3: Users Database (users)
- D4: Admins Database (admins)
- D5: Facilities Database (facilities)
```

---

## 🔀 5. USER FLOWCHART

### A. Guest User Flow

```
START
  │
  ▼
[Homepage]
  │
  ├─► [Search Properties]
  │        │
  │        ▼
  │   [Apply Filters]
  │        │
  │        ▼
  │   [View Results]
  │        │
  │        ▼
  ├──► [Click Property]
  │        │
  │        ▼
  │   [View Detail]
  │        │
  │        ▼
  │   [Contact Button]
  │        │
  │        ▼
  │   <Logged In?>
  │    /       \
  │  NO        YES
  │  │          │
  │  ▼          ▼
  └─[Go to Login] [Open WhatsApp]
       │              │
       ▼              │
  <Has Account?>      │
    /      \          │
  NO       YES        │
  │         │         │
  ▼         │         │
[Register]  │         │
  │         │         │
  └────┬────┘         │
       │              │
       ▼              │
  [Login Success] ────┘
       │
       ▼
  [Back to Property]
       │
       ▼
  [Contact Owner]
       │
       ▼
      END
```

### B. Admin Flow

```
START
  │
  ▼
[Admin URL: ?url=admin/login]
  │
  ▼
[Enter Credentials]
  │
  ▼
<Valid?>
 /    \
NO    YES
│      │
▼      ▼
[Error] [Dashboard]
│           │
└───────────┤
            ├─► [View Properties]
            │        │
            │        ▼
            │   [Property List]
            │        │
            │        ├─► [Add New]
            │        │        │
            │        │        ▼
            │        │   [Fill Form]
            │        │        │
            │        │        ▼
            │        │   [Upload Photos (3-5)]
            │        │        │
            │        │        ▼
            │        │   [Select Facilities]
            │        │        │
            │        │        ▼
            │        │   [Save]
            │        │        │
            │        │        └───┐
            │        │            │
            │        ├─► [Edit]   │
            │        │     │      │
            │        │     ▼      │
            │        │ [Update Form]
            │        │     │      │
            │        │     ▼      │
            │        │ [Manage Photos]
            │        │  ├─ Delete
            │        │  └─ Set Primary
            │        │     │      │
            │        │     └──────┤
            │        │            │
            │        ├─► [Delete] │
            │        │     │      │
            │        │     ▼      │
            │        │ [Confirm]  │
            │        │     │      │
            │        │     └──────┤
            │        │            │
            │        └────────────┘
            │             │
            ├─► [Logout] │
            │             │
            └─────────────┘
                   │
                   ▼
                  END
```

---

## 📝 6. PROCESS SPECIFICATIONS

### Process 1.0: Search & Filter
**Input:** Search criteria (location, price, type, facilities, date)
**Process:** Query database with filters, apply sorting
**Output:** Filtered property list

### Process 2.0: Display Properties
**Input:** Property data from database
**Process:** Format data, load primary photos, display in grid
**Output:** Property cards with image, name, price, location

### Process 3.0: Property Detail
**Input:** Property ID
**Process:** Load full property info, photos carousel, facilities
**Output:** Complete property information page

### Process 4.0: Authentication Check
**Input:** User session data
**Process:** Verify if user is logged in
**Output:** Boolean (authenticated/not)

### Process 5.0: Contact Owner
**Input:** Authenticated user, property WhatsApp number
**Process:** Generate WhatsApp link
**Output:** Redirect to WhatsApp web/app

### Process 6.0: Admin Authentication
**Input:** Username, password
**Process:** Verify credentials against admins table
**Output:** Admin session or error

### Process 7.0: Property Management
**Input:** Property data (name, city, price, etc.), facilities
**Process:** CRUD operations on properties table
**Output:** Success/error message

### Process 8.0: Photo Management
**Input:** Image files, property ID
**Process:** Validate files, upload to server, save to database
**Output:** Photo records with primary flag

---

## 🎨 7. DRAW.IO FORMATTING GUIDE

### Colors to Use:
- **Primary Keys**: `#14b8a6` (Teal)
- **Foreign Keys**: `#f59e0b` (Orange)
- **Entities/Tables**: `#ffffff` (White background, black border)
- **Processes**: `#dbeafe` (Light blue)
- **Data Stores**: `#f3f4f6` (Light gray)
- **External Entities**: `#fef3c7` (Light yellow)
- **Arrows**: `#374151` (Dark gray)

### Shapes:
- **Entities (ERD)**: Rectangle
- **Processes (DFD)**: Rounded rectangle
- **Data Stores (DFD)**: Open rectangle (right side open)
- **External Entities (Context)**: Rectangle with shadow
- **Decision (Flowchart)**: Diamond
- **Start/End (Flowchart)**: Rounded pill

### Line Styles:
- **1:N Relationship**: Solid line with crow's foot
- **N:N Relationship**: Solid line with crow's feet on both ends
- **Data Flow**: Arrow with label
- **Process Flow**: Thick arrow

---

## 📊 8. LUCIDCHART TEMPLATES

### ERD Template:
1. Select "Entity Relationship" template
2. Use "Chen" or "Crow's Foot" notation
3. Add tables as entities
4. Connect with relationships
5. Label cardinality (1:N, N:N)

### DFD Template:
1. Select "Data Flow Diagram" template
2. Use Gane-Sarson notation
3. Add processes (rounded rectangles)
4. Add data stores (open rectangles)
5. Add external entities (squares)
6. Connect with labeled arrows

### Flowchart Template:
1. Select "Flowchart" template
2. Use standard flowchart shapes
3. Start with "Start/End" ovals
4. Use diamonds for decisions
5. Rectangles for processes
6. Connect with directional arrows

---

## ✅ CHECKLIST FOR DIAGRAMS

### ERD:
- [ ] All 6 tables included
- [ ] Primary keys marked
- [ ] Foreign keys marked
- [ ] Cardinality labeled (1:N, N:N)
- [ ] CASCADE constraints noted

### Context Diagram:
- [ ] System boundary clear
- [ ] All external entities shown
- [ ] Data flows labeled
- [ ] Simple and high-level

### DFD Level 0:
- [ ] Main processes identified
- [ ] Data stores shown
- [ ] External entities included
- [ ] Data flows labeled

### DFD Level 1:
- [ ] Processes decomposed
- [ ] All data stores shown
- [ ] Process numbering correct
- [ ] Balanced with Level 0

### Flowchart:
- [ ] Clear start and end
- [ ] Decision points shown
- [ ] All paths covered
- [ ] Readable flow direction

---

**Ready to create diagrams in draw.io or Lucidchart! 🎨**
