# 🎨 ERD DRAW.IO - KOSTKU.ID PROJECT
## Copy-Paste Syntax untuk Draw.io dengan Style dari Gambar

---

## 📊 CARA PAKAI:

### **Metode 1: Mermaid (Recommended - Paling Mudah)**

1. Buka **draw.io** (https://app.diagrams.net)
2. Klik **Arrange** → **Insert** → **Advanced** → **Mermaid**
3. Copy syntax di bawah ini
4. Paste dan klik **Insert**

---

## 🔷 SYNTAX MERMAID - ERD KOSTKU.ID

```mermaid
erDiagram
    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
        varchar phone
        timestamp created_at
    }
    
    ADMINS {
        int id PK
        varchar username UK
        varchar password
        timestamp created_at
    }
    
    PROPERTIES {
        int id PK
        varchar name
        varchar city
        varchar address
        int price_month
        text description
        enum property_type
        date available_from
        timestamp created_at
    }
    
    FACILITIES {
        int id PK
        varchar name
    }
    
    PROPERTY_FACILITY {
        int property_id FK
        int facility_id FK
    }
    
    PROPERTY_PHOTOS {
        int id PK
        int property_id FK
        varchar filename
        tinyint is_primary
        timestamp created_at
    }
    
    PROPERTIES ||--o{ PROPERTY_PHOTOS : "memiliki"
    PROPERTIES ||--o{ PROPERTY_FACILITY : "memiliki"
    FACILITIES ||--o{ PROPERTY_FACILITY : "digunakan_oleh"

```

---

## 🎯 METODE 2: Draw.io Native (Manual - Sesuai Gambar)

Jika ingin style PERSIS seperti gambar (dengan ovals untuk attributes), ikuti langkah manual ini:

### **Step 1: Create Entities**

1. **Draw Rectangle** untuk setiap entity:
   - USERS
   - ADMINS
   - PROPERTIES
   - FACILITIES
   - PROPERTY_FACILITY
   - PROPERTY_PHOTOS

**Settings:**
- Shape: Rectangle
- Fill: White (#FFFFFF)
- Stroke: Black (#000000)
- Text: Bold, Uppercase

---

### **Step 2: Add Attributes (Ovals)**

Untuk setiap entity, tambahkan ovals di atas untuk attributes:

#### **USERS Entity:**
```
Ovals di atas (Orange untuk non-key, Blue untuk PK/UK):
┌────┐ ┌────┐ ┌─────┐ ┌──────┐ ┌─────┐ ┌──────────┐
│ id*│ │name│ │email│ │password│ │phone│ │created_at│
└─┬──┘ └─┬──┘ └──┬──┘ └───┬───┘ └──┬──┘ └─────┬────┘
  │      │       │        │        │          │
  └──────┴───────┴────────┴────────┴──────────┘
                      │
                  ┌───────┐
                  │ USERS │
                  └───────┘
```

**Attributes:**
- id (PK) → **Blue oval**
- name → Orange oval
- email (UK) → **Blue oval**
- password → Orange oval
- phone → Orange oval
- created_at → Orange oval

---

#### **ADMINS Entity:**
```
┌────┐ ┌────────┐ ┌────────┐ ┌──────────┐
│ id*│ │username│ │password│ │created_at│
└─┬──┘ └───┬────┘ └───┬────┘ └─────┬────┘
  │        │          │            │
  └────────┴──────────┴────────────┘
                │
            ┌───────┐
            │ADMINS │
            └───────┘
```

---

#### **PROPERTIES Entity:**
```
┌────┐ ┌────┐ ┌────┐ ┌───────┐ ┌──────────┐ ┌───────────┐ ┌──────────────┐ ┌────────────┐ ┌──────────┐
│ id*│ │name│ │city│ │address│ │price_month│ │description│ │property_type│ │available_from│ │created_at│
└─┬──┘ └─┬──┘ └─┬──┘ └───┬───┘ └─────┬─────┘ └─────┬─────┘ └──────┬──────┘ └──────┬──────┘ └─────┬────┘
  │      │      │        │            │             │              │               │              │
  └──────┴──────┴────────┴────────────┴─────────────┴──────────────┴───────────────┴──────────────┘
                                                     │
                                              ┌────────────┐
                                              │ PROPERTIES │
                                              └────────────┘
```

---

#### **FACILITIES Entity:**
```
┌────┐ ┌────┐
│ id*│ │name│
└─┬──┘ └─┬──┘
  │      │
  └──────┘
     │
┌───────────┐
│FACILITIES │
└───────────┘
```

---

#### **PROPERTY_FACILITY Junction Table:**
```
┌──────────┐ ┌───────────┐
│property_id│ │facility_id│
└─────┬────┘ └─────┬─────┘
      │            │
      └────────────┘
            │
   ┌──────────────────┐
   │PROPERTY_FACILITY │
   └──────────────────┘
```

---

#### **PROPERTY_PHOTOS Entity:**
```
┌────┐ ┌──────────┐ ┌────────┐ ┌──────────┐ ┌──────────┐
│ id*│ │property_id│ │filename│ │is_primary│ │created_at│
└─┬──┘ └─────┬────┘ └───┬────┘ └─────┬────┘ └─────┬────┘
  │          │          │            │            │
  └──────────┴──────────┴────────────┴────────────┘
                        │
                ┌───────────────┐
                │PROPERTY_PHOTOS│
                └───────────────┘
```

---

### **Step 3: Add Relationships (Diamonds)**

#### **1. PROPERTIES → PROPERTY_PHOTOS (1:N)**

```
┌────────────┐
│ PROPERTIES │
└─────┬──────┘
      │
      │ 1
      │
    ┌─▽─┐
    │Punya│ ← Diamond shape
    └─┬─┘
      │ N
      │
┌─────▽─────────┐
│PROPERTY_PHOTOS│
└───────────────┘
```

**Settings:**
- Diamond shape untuk "Punya"
- Label "1" di atas, "N" di bawah
- Line: Solid black

---

#### **2. PROPERTIES ↔ FACILITIES (M:N via PROPERTY_FACILITY)**

```
┌────────────┐                              ┌───────────┐
│ PROPERTIES │                              │FACILITIES │
└─────┬──────┘                              └─────┬─────┘
      │                                           │
      │ N                                         │ N
      │                                           │
      │     ┌──────────────────┐                  │
      └────▶│PROPERTY_FACILITY │◀─────────────────┘
            └──────────────────┘
```

**Settings:**
- Lines dari PROPERTIES → PROPERTY_FACILITY
- Lines dari FACILITIES → PROPERTY_FACILITY
- Label "N" di kedua sisi
- Dotted line optional untuk many-to-many

---

### **Step 4: Color Scheme**

Sesuai gambar Anda:

**Primary Keys (PK):**
- Shape: Oval
- Fill: Light Blue (#E3F2FD)
- Stroke: Blue (#2196F3)
- Label text: Bold

**Unique Keys (UK):**
- Shape: Oval
- Fill: Light Blue (#E3F2FD)
- Stroke: Blue (#2196F3)

**Regular Attributes:**
- Shape: Oval
- Fill: Light Orange (#FFE0B2)
- Stroke: Orange (#FF9800)

**Entities:**
- Shape: Rectangle
- Fill: White (#FFFFFF)
- Stroke: Black (#000000)
- Text: Bold, Uppercase

**Relationships:**
- Shape: Diamond
- Fill: White (#FFFFFF)
- Stroke: Black (#000000)
- Text: Italic

---

## 📋 COMPLETE ENTITY LIST

### 1. USERS
- **PK:** id (Blue)
- **UK:** email (Blue)
- **Attributes:** name, password, phone, created_at (Orange)

### 2. ADMINS
- **PK:** id (Blue)
- **UK:** username (Blue)
- **Attributes:** password, created_at (Orange)

### 3. PROPERTIES
- **PK:** id (Blue)
- **Attributes:** name, city, address, price_month, description, property_type, available_from, created_at (Orange)

### 4. FACILITIES
- **PK:** id (Blue)
- **Attributes:** name (Orange)

### 5. PROPERTY_FACILITY (Junction)
- **FK:** property_id (refer to PROPERTIES)
- **FK:** facility_id (refer to FACILITIES)
- Composite PK

### 6. PROPERTY_PHOTOS
- **PK:** id (Blue)
- **FK:** property_id (refer to PROPERTIES)
- **Attributes:** filename, is_primary, created_at (Orange)

---

## 🔗 RELATIONSHIPS

### One-to-Many (1:N):
```
PROPERTIES (1) ──Punya──▶ PROPERTY_PHOTOS (N)
```

### Many-to-Many (M:N):
```
PROPERTIES (N) ◀──Memiliki──▶ PROPERTY_FACILITY ◀──Digunakan_oleh──▶ FACILITIES (N)
```

---

## 🎨 LAYOUT SUGGESTION

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│  ┌───────┐                                  ┌────────┐         │
│  │ADMINS │                                  │ USERS  │         │
│  └───────┘                                  └────────┘         │
│                                                                 │
│                                                                 │
│          ┌─────────────────────────────────┐                  │
│          │        PROPERTIES               │                  │
│          └──────────┬──────────────────────┘                  │
│                     │                                          │
│         ┌───────────┴───────────┐                             │
│         │                       │                             │
│    ┌────▼───────┐        ┌─────▼─────────┐                   │
│    │  Punya     │        │   Memiliki    │                   │
│    └────┬───────┘        └─────┬─────────┘                   │
│         │                      │                             │
│  ┌──────▼──────────┐    ┌──────▼──────────┐  ┌───────────┐  │
│  │PROPERTY_PHOTOS  │    │PROPERTY_FACILITY│─▶│FACILITIES │  │
│  └─────────────────┘    └─────────────────┘  └───────────┘  │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## ✅ QUICK CHECKLIST

- [ ] Copy Mermaid syntax ke draw.io → Insert → Mermaid
- [ ] ATAU buat manual dengan ovals + rectangles + diamonds
- [ ] Color: Blue (PK/UK), Orange (regular attributes)
- [ ] Add relationship diamonds dengan labels "1", "N"
- [ ] Connect entities dengan lines
- [ ] Export as PNG/SVG untuk dokumentasi

---

**Syntax siap pakai! Untuk hasil paling cepat, gunakan Mermaid method. Untuk style PERSIS seperti gambar, gunakan manual method!** 🎨✨
