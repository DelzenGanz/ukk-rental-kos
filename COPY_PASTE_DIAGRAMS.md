# 🎯 READY-TO-COPY DIAGRAM SYNTAX
## Langsung Copy-Paste ke dbdiagram.io atau draw.io

---

## 📊 1. ERD - FOR DBDIAGRAM.IO
**Copy-paste syntax ini ke: https://dbdiagram.io/d**

```dbml
// Kostku.id - ERD Database Schema
// Copy semua syntax ini ke dbdiagram.io

Table admins {
  id int [pk, increment]
  username varchar(50) [unique, not null]
  password varchar(100) [not null]
}

Table users {
  id int [pk, increment]
  name varchar(100) [not null]
  email varchar(100) [unique, not null]
  password varchar(255) [not null]
  phone varchar(20)
  created_at timestamp [default: `now()`]
  
  Indexes {
    email
  }
}

Table properties {
  id int [pk, increment]
  name varchar(150) [not null]
  city varchar(100) [not null]
  address varchar(255) [not null]
  price_month int [not null]
  description text
  property_type varchar(20) [not null, note: 'kos or kontrakan']
  available_from date
  created_at timestamp [default: `now()`]
  
  Indexes {
    city
    price_month
    property_type
  }
}

Table facilities {
  id int [pk, increment]
  name varchar(100) [not null]
}

Table property_facility {
  property_id int [pk, ref: > properties.id, note: 'ON DELETE CASCADE']
  facility_id int [pk, ref: > facilities.id, note: 'ON DELETE CASCADE']
}

Table property_photos {
  id int [pk, increment]
  property_id int [ref: > properties.id, not null, note: 'ON DELETE CASCADE']
  filename varchar(255) [not null]
  is_primary tinyint [default: 0]
  created_at timestamp [default: `now()`]
  
  Indexes {
    property_id
    is_primary
  }
}

// Relationships are defined by 'ref:' above
// > means one-to-many
// - means one-to-one
// <> means many-to-many
```

**Cara pakai:**
1. Buka https://dbdiagram.io/d
2. Copy SEMUA kode di atas (dari `Table admins` sampai akhir)
3. Paste di editor dbdiagram.io
4. Diagram ERD otomatis ter-generate! ✨

---

## 🔀 2. USER FLOWCHART - FOR DRAW.IO (MERMAID)
**Copy-paste syntax ini ke draw.io → Insert → Advanced → Mermaid**

```mermaid
flowchart TD
    Start([START]) --> Homepage[Homepage]
    Homepage --> Search{Search Properties?}
    Search -->|Yes| Filter[Apply Filters]
    Search -->|No| Browse[Browse All]
    Filter --> Results[View Results]
    Browse --> Results
    Results --> Click[Click Property]
    Click --> Detail[Property Detail Page]
    Detail --> Contact{Want to Contact?}
    Contact -->|Yes| LoggedIn{Is Logged In?}
    Contact -->|No| End([END])
    LoggedIn -->|No| HasAccount{Has Account?}
    LoggedIn -->|Yes| WhatsApp[Open WhatsApp]
    HasAccount -->|No| Register[Register Form]
    HasAccount -->|Yes| Login[Login Form]
    Register --> LoginSuccess[Login Success]
    Login --> LoginSuccess
    LoginSuccess --> BackToProperty[Back to Property Detail]
    BackToProperty --> WhatsApp
    WhatsApp --> End

    style Start fill:#14b8a6,stroke:#0d9488,color:#fff
    style End fill:#14b8a6,stroke:#0d9488,color:#fff
    style WhatsApp fill:#10b981,stroke:#059669,color:#fff
    style Register fill:#f59e0b,stroke:#d97706,color:#fff
    style Login fill:#f59e0b,stroke:#d97706,color:#fff
```

**Cara pakai:**
1. Buka draw.io (app.diagrams.net)
2. Klik menu **Arrange** → **Insert** → **Advanced** → **Mermaid**
3. Copy-paste kode di atas
4. Klik **Insert**
5. Flowchart ter-generate otomatis! 🎨

---

## 🔀 3. ADMIN FLOWCHART - FOR DRAW.IO (MERMAID)

```mermaid
flowchart TD
    Start([START]) --> TypeURL[Type Admin URL]
    TypeURL --> LoginPage[Admin Login Page]
    LoginPage --> EnterCred[Enter Username & Password]
    EnterCred --> ValidCred{Valid Credentials?}
    ValidCred -->|No| Error[Show Error Message]
    Error --> LoginPage
    ValidCred -->|Yes| Dashboard[Admin Dashboard]
    Dashboard --> Action{Choose Action}
    Action -->|Add| AddForm[Property Form]
    Action -->|Edit| EditForm[Edit Property Form]
    Action -->|Delete| Confirm{Confirm Delete?}
    Action -->|View| ViewList[View Property List]
    Action -->|Logout| Logout[Logout]
    
    AddForm --> FillForm[Fill Form Data]
    FillForm --> UploadPhotos[Upload 3-5 Photos]
    UploadPhotos --> SelectFacilities[Select Facilities]
    SelectFacilities --> SaveNew[Save Property]
    SaveNew --> Dashboard
    
    EditForm --> UpdateForm[Update Form Data]
    UpdateForm --> ManagePhotos[Manage Photos]
    ManagePhotos --> PhotoAction{Photo Action}
    PhotoAction -->|Delete| DeletePhoto[Delete Photo]
    PhotoAction -->|Set Primary| SetPrimary[Set as Primary]
    PhotoAction -->|Add New| UploadNew[Upload New Photos]
    DeletePhoto --> UpdateForm
    SetPrimary --> UpdateForm
    UploadNew --> UpdateForm
    UpdateForm --> SaveEdit[Save Changes]
    SaveEdit --> Dashboard
    
    Confirm -->|Yes| DeleteData[Delete Property & Photos]
    Confirm -->|No| Dashboard
    DeleteData --> Dashboard
    
    ViewList --> Dashboard
    Logout --> End([END])

    style Start fill:#14b8a6,stroke:#0d9488,color:#fff
    style End fill:#14b8a6,stroke:#0d9488,color:#fff
    style Dashboard fill:#3b82f6,stroke:#2563eb,color:#fff
    style SaveNew fill:#10b981,stroke:#059669,color:#fff
    style SaveEdit fill:#10b981,stroke:#059669,color:#fff
    style DeleteData fill:#ef4444,stroke:#dc2626,color:#fff
```

---

## 📊 4. CONTEXT DIAGRAM - FOR DRAW.IO (MERMAID)

```mermaid
graph TB
    subgraph External
        Guest[👤 GUEST/USER<br/>Browse, Search, Register]
        Admin[👨‍💼 ADMIN<br/>Manage Properties]
    end
    
    subgraph System["KOSTKU.ID SYSTEM"]
        Core[🏠 Main Application<br/>Property Listing & Search]
        Auth[🔐 Authentication<br/>User & Admin Login]
        Property[📝 Property Management<br/>CRUD Operations]
        Photo[📸 Photo Management<br/>Upload & Display]
    end
    
    subgraph Database
        DB[(🗄️ MySQL Database<br/>6 Tables)]
    end
    
    Guest -->|Search Request| Core
    Guest -->|Register/Login| Auth
    Core -->|Property Data| Guest
    Core -->|Query| DB
    
    Admin -->|Login| Auth
    Admin -->|Manage Data| Property
    Admin -->|Upload Photos| Photo
    Property -->|Store| DB
    Photo -->|Store| DB
    Auth -->|Verify| DB

    style Guest fill:#fef3c7,stroke:#f59e0b
    style Admin fill:#fef3c7,stroke:#f59e0b
    style Core fill:#dbeafe,stroke:#3b82f6
    style Auth fill:#dbeafe,stroke:#3b82f6
    style Property fill:#dbeafe,stroke:#3b82f6
    style Photo fill:#dbeafe,stroke:#3b82f6
    style DB fill:#f3f4f6,stroke:#374151
```

---

## 🔄 5. DFD LEVEL 0 - FOR DRAW.IO (MERMAID)

```mermaid
graph LR
    User([👤 USER])
    Admin([👨‍💼 ADMIN])
    
    User -->|Search Request| Process[⚙️ KOSTKU.ID<br/>SYSTEM]
    Process -->|Property Results| User
    User -->|Login/Register| Process
    Process -->|Contact Info| User
    
    Admin -->|Login| Process
    Admin -->|CRUD Operations| Process
    Process -->|Dashboard Data| Admin
    
    Process <-->|Read/Write| DB[(🗄️ DATABASE<br/>6 Tables)]

    style User fill:#fef3c7,stroke:#f59e0b
    style Admin fill:#fef3c7,stroke:#f59e0b
    style Process fill:#dbeafe,stroke:#3b82f6
    style DB fill:#f3f4f6,stroke:#374151
```

---

## 🔄 6. DFD LEVEL 1 - FOR DRAW.IO (MERMAID)

```mermaid
graph TB
    User([👤 USER])
    Admin([👨‍💼 ADMIN])
    
    User -->|Search Criteria| P1[1.0<br/>Search & Filter]
    P1 -->|Query| D1[(D1: Properties)]
    D1 -->|Filtered Data| P1
    P1 -->|Results| P2[2.0<br/>Display Properties]
    P2 -->|Property List| User
    
    User -->|Click Property| P3[3.0<br/>Property Detail]
    P3 -->|Query Photos| D2[(D2: Photos)]
    P3 -->|Query Facilities| D5[(D5: Facilities)]
    D2 -->|Photo Data| P3
    D5 -->|Facility Data| P3
    P3 -->|Detail Page| User
    
    User -->|Contact Request| P4[4.0<br/>Auth Check]
    P4 -->|Verify| D3[(D3: Users)]
    D3 -->|User Status| P4
    P4 -->|Authorized| P5[5.0<br/>Contact Owner]
    P5 -->|WhatsApp Link| User
    
    Admin -->|Login| P6[6.0<br/>Admin Auth]
    P6 -->|Verify| D4[(D4: Admins)]
    D4 -->|Admin Status| P6
    P6 -->|Authenticated| P7[7.0<br/>Property Management]
    
    P7 -->|CRUD| D1
    D1 -->|Property Data| P7
    P7 -->|Dashboard| Admin
    
    P7 -->|Upload Request| P8[8.0<br/>Photo Management]
    P8 -->|Store Photos| D2
    D2 -->|Photo List| P8
    P8 -->|Upload Result| Admin

    style User fill:#fef3c7,stroke:#f59e0b
    style Admin fill:#fef3c7,stroke:#f59e0b
    style P1 fill:#dbeafe,stroke:#3b82f6
    style P2 fill:#dbeafe,stroke:#3b82f6
    style P3 fill:#dbeafe,stroke:#3b82f6
    style P4 fill:#dbeafe,stroke:#3b82f6
    style P5 fill:#10b981,stroke:#059669
    style P6 fill:#dbeafe,stroke:#3b82f6
    style P7 fill:#dbeafe,stroke:#3b82f6
    style P8 fill:#dbeafe,stroke:#3b82f6
    style D1 fill:#f3f4f6,stroke:#374151
    style D2 fill:#f3f4f6,stroke:#374151
    style D3 fill:#f3f4f6,stroke:#374151
    style D4 fill:#f3f4f6,stroke:#374151
    style D5 fill:#f3f4f6,stroke:#374151
```

---

## 🎨 CARA PAKAI MERMAID DI DRAW.IO

### Step-by-step:

1. **Buka draw.io**: https://app.diagrams.net/
2. **Create New Diagram**
3. **Insert Mermaid**:
   - Menu: **Arrange** → **Insert** → **Advanced** → **Mermaid**
   - ATAU: Menu: **+** (Plus icon) → **Advanced** → **Mermaid**
4. **Copy-Paste** salah satu syntax di atas
5. **Click "Insert"**
6. **Diagram ter-generate otomatis!** ✨

### Tips:
- Bisa edit warna dengan mengubah `style` di akhir syntax
- Bisa export ke PNG, PDF, atau SVG
- Untuk edit, klik diagram → klik ikon pensil → edit syntax

---

## 📋 QUICK REFERENCE

### Untuk ERD:
✅ **dbdiagram.io** - Gunakan syntax DBML (Section 1)

### Untuk Flowchart, Context, DFD:
✅ **draw.io** - Gunakan syntax Mermaid (Section 2-6)

### Alternative untuk DFD (Manual):
Jika Mermaid tidak work, bisa buat manual di draw.io dengan:
- **Rectangle** untuk Process
- **Open Rectangle** (right side open) untuk Data Store
- **Rectangle with shadow** untuk External Entity
- **Arrow** untuk Data Flow

---

## 🎯 SEMUA SYNTAX READY!

1. ✅ **ERD** → dbdiagram.io
2. ✅ **User Flowchart** → draw.io (Mermaid)
3. ✅ **Admin Flowchart** → draw.io (Mermaid)
4. ✅ **Context Diagram** → draw.io (Mermaid)
5. ✅ **DFD Level 0** → draw.io (Mermaid)
6. ✅ **DFD Level 1** → draw.io (Mermaid)

**Tinggal copy-paste aja!** 🚀
