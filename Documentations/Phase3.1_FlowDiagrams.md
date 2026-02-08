# Phase 3.1: Cash & Bank Inflow - Flow Diagrams

**Version**: 1.0  
**Date**: 2025-12-26  

---

## 📊 Table of Contents

1. [Transaction Creation Flow](#transaction-creation-flow)
2. [Payment Processing Flow](#payment-processing-flow)
3. [Posting & Journal Generation Flow](#posting--journal-generation-flow)
4. [Status Workflow Diagram](#status-workflow-diagram)
5. [System Architecture Flow](#system-architecture-flow)

---

## 🔄 Transaction Creation Flow

### High-Level Flow

```mermaid
flowchart TD
    A[User Opens Inflow Tab] --> B[Click Add Inflow]
    B --> C{Select Inflow Type}
    C -->|Customer Invoice| D[Create Header<br/>TipeTransHd='C'<br/>Status='a']
    C -->|Vendor Invoice| E[Create Header<br/>TipeTransHd='V'<br/>Status='a']
    C -->|Other Income| F[Create Header<br/>TipeTransHd='O'<br/>Status='a']
    
    D --> G[Load Outstanding<br/>Customer Invoices]
    E --> H[Load Outstanding<br/>Vendor Bills]
    F --> I[Show Other Income<br/>Entry Form]
    
    G --> J[Select Invoices<br/>Set Payment Amounts]
    H --> K[Select Bills<br/>Set Payment Amounts]
    I --> L[Enter Income Details<br/>Amount, COA, Project]
    
    J --> M[Save Details<br/>Status='g']
    K --> M
    L --> M
    
    M --> N{All Items<br/>Saved?}
    N -->|Yes| O[Update Header<br/>Status='c'<br/>Calculate Total]
    N -->|No| P[Continue Adding Items]
    P --> M
    
    O --> Q[Transaction Ready<br/>for Payment]
```

### Detailed Transaction Creation

```mermaid
sequenceDiagram
    participant U as User
    participant F as Frontend
    participant API as Go API
    participant DB as Database
    
    U->>F: Click "Add Inflow"
    F->>F: Show Type Selection Modal
    U->>F: Select Type (C/V/O)
    F->>API: POST /inflow (Create Header)
    API->>DB: INSERT tr_ncb_hd (Status='a')
    DB-->>API: Return IdNcbHd
    API-->>F: Return Transaction ID
    
    alt Customer Invoice (C)
        F->>API: GET /inflow/outstanding?type=C
        API->>DB: SELECT outstanding invoices
        DB-->>API: Return invoice list
        API-->>F: Return invoices
        F->>U: Display invoice list
        U->>F: Select invoices, set amounts
        F->>API: PUT /inflow/:id (Add Details)
        API->>DB: INSERT tr_ncb_dt records
        DB-->>API: Success
        API->>DB: UPDATE tr_ncb_hd (Status='g', Total)
        API-->>F: Success
    else Vendor Invoice (V)
        F->>API: GET /inflow/outstanding?type=V
        API->>DB: SELECT outstanding bills
        DB-->>API: Return bill list
        API-->>F: Return bills
        F->>U: Display bill list
        U->>F: Select bills, set amounts
        F->>API: PUT /inflow/:id (Add Details)
        API->>DB: INSERT tr_ncb_dt records
        DB-->>API: Success
        API->>DB: UPDATE tr_ncb_hd (Status='g', Total)
        API-->>F: Success
    else Other Income (O)
        U->>F: Enter income details
        F->>API: PUT /inflow/:id (Add Details)
        API->>DB: INSERT tr_ncb_dt record
        DB-->>API: Success
        API->>DB: UPDATE tr_ncb_hd (Status='g', Total)
        API-->>F: Success
    end
    
    F->>API: PUT /inflow/:id (Complete)
    API->>DB: UPDATE tr_ncb_hd (Status='c')
    API-->>F: Transaction Ready
    F->>U: Show "Add Payment" option
```

---

## 💰 Payment Processing Flow

### Payment Addition Flow

```mermaid
flowchart TD
    A[Transaction Status='c'] --> B[User Clicks Add Payment]
    B --> C[Open Payment Form]
    C --> D[Enter Payment Details]
    D --> E{Payment Type}
    E -->|Single Payment| F[Enter Amount, Date,<br/>Bank Fee, Rounding]
    E -->|Split Payment| G[Enter Multiple Payments]
    
    F --> H[Save Payment<br/>Status='d']
    G --> I[Calculate Split Ratios]
    I --> H
    
    H --> J[Update Transaction<br/>Status='d']
    J --> K{More Payments?}
    K -->|Yes| B
    K -->|No| L[Ready to Post]
```

### Payment Posting Flow

```mermaid
sequenceDiagram
    participant U as User
    participant F as Frontend
    participant API as Go API
    participant DB as Database
    participant J as Journal Service
    
    U->>F: Click "Post Payment"
    F->>API: POST /inflow/:id/post
    API->>DB: BEGIN TRANSACTION
    
    API->>DB: SELECT tr_ncb_hd, tr_ncb_dt, tr_ncb_payment
    DB-->>API: Transaction data
    
    API->>API: Calculate journal entries
    API->>API: Validate amounts
    
    API->>DB: INSERT tr_gl_hd (Journal Header)
    DB-->>API: Journal ID
    
    loop For each payment
        API->>DB: INSERT tr_gl_dt (Debit: Cash/Bank)
        API->>DB: INSERT tr_gl_dt (Credit: AR/AP/Income)
    end
    
    loop For each detail item
        API->>DB: UPDATE tr_inv_hd or tr_vb_hd (Status)
        API->>DB: UPDATE payment status
    end
    
    API->>DB: UPDATE tr_ncb_hd (Status='e', PostDate)
    API->>DB: UPDATE tr_ncb_payment (Status='e', PostDate)
    
    API->>DB: COMMIT TRANSACTION
    DB-->>API: Success
    
    API-->>F: Posting successful
    F->>U: Show success message
```

### Split Payment Flow

```mermaid
flowchart TD
    A[Transaction with Multiple Items] --> B[User Adds Payment]
    B --> C[Enter Total Payment Amount]
    C --> D[System Calculates Ratios]
    D --> E{Payment Method}
    E -->|Proportional| F[Split by Item Amount Ratio]
    E -->|Equal| G[Split Equally]
    E -->|Manual| H[User Sets Each Amount]
    
    F --> I[Calculate per Item:<br/>ItemAmount / TotalAmount * Payment]
    G --> J[Calculate per Item:<br/>Payment / ItemCount]
    H --> K[User Enters Amounts]
    
    I --> L[Apply Bank Fee & Rounding]
    J --> L
    K --> L
    
    L --> M[Save Payment Records]
    M --> N[Update Transaction Status]
```

---

## 📝 Posting & Journal Generation Flow

### Journal Entry Generation

```mermaid
flowchart TD
    A[Post Transaction] --> B[Get Transaction Data]
    B --> C[Get Payment Records]
    C --> D[Get Detail Items]
    
    D --> E{For Each Payment}
    E --> F[Create Journal Header]
    F --> G[Calculate Debit Entry:<br/>Cash/Bank Account]
    G --> H[Calculate Credit Entries]
    
    H --> I{Transaction Type}
    I -->|Customer Invoice| J[Credit: Accounts Receivable<br/>Per Invoice COA]
    I -->|Vendor Invoice| K[Credit: Accounts Payable<br/>Per Bill COA]
    I -->|Other Income| L[Credit: Income Account<br/>Per Item COA]
    
    J --> M[Apply Project Allocation]
    K --> M
    L --> M
    
    M --> N[Handle Bank Fee<br/>Debit: Bank Fee Expense]
    N --> O[Handle Rounding<br/>Debit/Credit: Rounding Account]
    
    O --> P[Save Journal Entries]
    P --> Q[Update Invoice/Bill Status]
    Q --> R[Update Transaction Status='e']
```

### Detailed Journal Generation

```mermaid
sequenceDiagram
    participant API as API Service
    participant DB as Database
    participant Calc as Calculator
    
    API->>DB: SELECT tr_ncb_hd WHERE IdNcbHd=?
    DB-->>API: Header data
    
    API->>DB: SELECT tr_ncb_dt WHERE IdNcbHd=?
    DB-->>API: Detail items
    
    API->>DB: SELECT tr_ncb_payment WHERE IdNcbHd=? AND Status='a'
    DB-->>API: Payment records
    
    loop For each payment
        API->>Calc: Calculate journal entries
        Calc->>Calc: Determine debit account (cash/bank)
        Calc->>Calc: Determine credit accounts (per item)
        Calc->>Calc: Calculate bank fee entry
        Calc->>Calc: Calculate rounding entry
        Calc-->>API: Journal entry structure
        
        API->>DB: INSERT tr_gl_hd
        DB-->>API: Journal header ID
        
        API->>DB: INSERT tr_gl_dt (Debit: Cash/Bank)
        API->>DB: INSERT tr_gl_dt (Credit: AR/AP/Income)
        API->>DB: INSERT tr_gl_dt (Bank Fee if exists)
        API->>DB: INSERT tr_gl_dt (Rounding if exists)
    end
    
    loop For each detail item
        API->>DB: UPDATE tr_inv_hd or tr_vb_hd<br/>(Update paid amount, status)
    end
    
    API->>DB: UPDATE tr_ncb_hd (Status='e')
    API->>DB: UPDATE tr_ncb_payment (Status='e')
```

---

## 🔀 Status Workflow Diagram

### Status State Machine

```mermaid
stateDiagram-v2
    [*] --> Draft: Create Transaction
    
    Draft --> InProgress: Add Details
    InProgress --> InProgress: Add More Details
    InProgress --> Completed: Save All Details
    
    Completed --> PaymentAdded: Add Payment
    PaymentAdded --> PaymentAdded: Add More Payments
    PaymentAdded --> Posted: Post Payment
    
    Posted --> Voided: Void Transaction
    
    Draft --> [*]: Delete
    InProgress --> [*]: Delete
    Completed --> [*]: Delete
    PaymentAdded --> [*]: Delete (if no posted payments)
    
    Completed --> InProgress: Reopen
    PaymentAdded --> Completed: Reopen (if no posted payments)
    
    note right of Draft
        Status: 'a'
        Can edit all fields
    end note
    
    note right of InProgress
        Status: 'g'
        Details being added
    end note
    
    note right of Completed
        Status: 'c'
        Ready for payment
    end note
    
    note right of PaymentAdded
        Status: 'd'
        Payments added, not posted
    end note
    
    note right of Posted
        Status: 'e'
        Journal entries created
        Cannot edit
    end note
    
    note right of Voided
        Status: 'b'
        Transaction cancelled
    end note
```

### Status Transition Rules

| From Status | To Status | Condition | Action |
|------------|-----------|-----------|--------|
| `a` (Draft) | `g` (In Progress) | Details added | Update header |
| `g` (In Progress) | `c` (Completed) | All details saved | Calculate total |
| `c` (Completed) | `d` (Payment Added) | Payment added | Update status |
| `d` (Payment Added) | `e` (Posted) | Payment posted | Generate journal |
| `e` (Posted) | `b` (Voided) | User voids | Reverse journal |
| `c` (Completed) | `g` (In Progress) | User reopens | Allow editing |
| `d` (Payment Added) | `c` (Completed) | User reopens (no posted) | Remove payments |

---

## 🏗️ System Architecture Flow

### Current System Architecture

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[PHP Pages]
        B[jQuery/AJAX]
        C[HTML Forms]
    end
    
    subgraph "Application Layer"
        D[PHP Business Logic]
        E[Session Management]
    end
    
    subgraph "Data Layer"
        F[MySQL Database]
        G[mysqli Queries]
    end
    
    A --> B
    B --> D
    C --> D
    D --> E
    D --> G
    G --> F
```

### Target System Architecture

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[PHP Pages]
        B[jQuery/AJAX]
        C[HTML Forms]
        D[FinanceApi.php Wrapper]
    end
    
    subgraph "API Layer"
        E[Go HTTP Server]
        F[Adaptor Handlers]
        G[Use Case Layer]
        H[Repository Layer]
    end
    
    subgraph "Data Layer"
        I[MySQL Database]
        J[GORM ORM]
    end
    
    A --> B
    B --> D
    C --> D
    D -->|HTTP/REST| E
    E --> F
    F --> G
    G --> H
    H --> J
    J --> I
```

### Request Flow (After Migration)

```mermaid
sequenceDiagram
    participant U as User Browser
    participant P as PHP Frontend
    participant API as FinanceApi.php
    participant G as Go API Server
    participant UC as Use Case
    participant R as Repository
    participant DB as Database
    
    U->>P: User Action
    P->>API: API Call Method
    API->>API: Add Auth Token
    API->>G: HTTP Request
    G->>G: Validate Auth
    G->>UC: Call Use Case
    UC->>UC: Business Logic
    UC->>R: Repository Method
    R->>DB: SQL Query
    DB-->>R: Result
    R-->>UC: Entity
    UC-->>G: DTO
    G-->>API: JSON Response
    API-->>P: PHP Array
    P->>U: Update UI
```

---

## 📋 Key Business Rules

### Transaction Creation Rules

1. **Header Creation**
   - Must select inflow type (C/V/O)
   - Must select receiving account (cash/bank)
   - Transaction date cannot be future date
   - Auto-generate transaction ID: `VUK/NCB/YYYY/NNNNN`

2. **Detail Addition Rules**
   - Customer Invoice: Must link to outstanding invoice
   - Vendor Invoice: Must link to outstanding bill
   - Other Income: Must specify COA and amount
   - Total detail amounts = Header total
   - Cannot exceed outstanding invoice/bill amount

3. **Payment Rules**
   - Can add multiple payments
   - Payment amount ≤ Transaction total
   - Bank fee and rounding must be specified
   - Payment date cannot be before transaction date
   - Cannot post if total payments < transaction total

4. **Posting Rules**
   - All details must be saved
   - At least one payment must be added
   - Cannot post if already posted
   - Journal entries must balance (debit = credit)
   - Invoice/bill status must be updated

5. **Void Rules**
   - Can only void posted transactions
   - Must reverse journal entries
   - Must update invoice/bill status
   - Cannot void if already voided

---

**End of Flow Diagrams**

