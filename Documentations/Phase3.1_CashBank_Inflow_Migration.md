# Phase 3.1: Cash & Bank - Inflow Transactions Migration Documentation

**Version**: 1.0  
**Date**: 2025-12-26  
**Status**: 📋 Pre-Migration Analysis  
**Priority**: 🟠 HIGH  
**Estimated Time**: 2-3 weeks  

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Current System Analysis](#current-system-analysis)
3. [Business Requirements](#business-requirements)
4. [Database Schema](#database-schema)
5. [Current System Flow](#current-system-flow)
6. [API Design](#api-design)
7. [Migration Plan](#migration-plan)
8. [Testing Strategy](#testing-strategy)
9. [Risk Assessment](#risk-assessment)

---

## 📊 Overview

### Purpose
This document provides comprehensive documentation for migrating the Cash & Bank Inflow Transactions module from direct PHP database queries to a Go API-based architecture.

### Scope
- **Module**: Cash & Bank - Inflow Transactions
- **Route**: `?page=d230` (Inflow tab)
- **Location**: `Pages/Finance/CashBank/Inflow/`
- **Database Tables**: `tr_ncb_hd`, `tr_ncb_dt`, `tr_ncb_payment`, `tr_inv_hd`, `tr_vb_hd`

### Objectives
1. Migrate all inflow transaction CRUD operations to Go API
2. Implement payment processing with split payment capability
3. Integrate with outstanding invoices/bills
4. Generate journal entries on posting
5. Maintain all existing business logic and validations

---

## 🔍 Current System Analysis

### File Structure

```
Pages/Finance/CashBank/Inflow/
├── index.php                          # Main list view
├── AddNewInflow.php                   # Add/Edit form
├── AddNewInflow_View.php              # Form view components
├── SaveIndex.php                      # Save transaction details
├── Save_NewInflowOption.php           # Create new transaction header
├── SaveDelOther.php                   # Delete other income items
├── SaveDetailOther.php                # Save other income details
├── Form_NewInflowOption.php           # Modal for selecting inflow type
├── AjaxNewInflow.js                   # Frontend AJAX handlers
│
├── ViewFromCustomer.php               # Customer invoice view
├── ViewFromVendor.php                  # Vendor invoice view
├── ViewFromOther.php                  # Other income view
├── GetDataInflowOther.php             # AJAX data for other income
│
├── DetailCustomerInv.php              # Customer invoice detail modal
├── DetailVendorInv.php                 # Vendor invoice detail modal
├── DetailOtherInv.php                  # Other income detail modal
│
├── Payment/
│   ├── index.php                      # Payment list
│   ├── FormPayment.php                # Add payment modal
│   ├── FormDelPayment.php              # Delete payment modal
│   ├── FormPostPayment.php            # Post payment modal
│   ├── SaveAddPayment.php             # Add payment handler
│   ├── SaveDelPayment.php             # Delete payment handler
│   ├── SavePostPayment.php            # Post payment handler
│   ├── SavePostPayment_Jurnal.php     # Post with journal entry
│   └── SavePostPayment_Pecah.php     # Split payment handler
│
├── Fund/
│   ├── index.php                      # Fund source display
│   └── DetailFund.php                 # Fund detail modal
│
├── HeaderInfo/
│   └── index.php                      # Header information display
│
└── Setting/
    ├── index.php                      # Settings display
    ├── Form_RubahBank.php            # Change bank modal
    ├── Form_Reopen.php                # Reopen transaction modal
    ├── Form_ReopenComplete.php        # Reopen complete modal
    ├── Save_RubahBank.php             # Change bank handler
    ├── Save_Reopen.php                # Reopen handler
    └── Save_Comp_1.php                # Complete handler
```

### Current Technology Stack
- **Backend**: PHP with direct MySQL queries (`mysqli_query`)
- **Frontend**: PHP templates, jQuery, Bootstrap
- **Database**: MySQL
- **Session Management**: PHP sessions

### Key Features (Current Implementation)

1. **Transaction Types**
   - Customer Invoice (TipeTransHd = 'C')
   - Vendor Invoice (TipeTransHd = 'V')
   - Other Income (TipeTransHd = 'O')

2. **Status Workflow**
   - `a` = Draft (newly created)
   - `g` = In Progress (details added)
   - `c` = Completed (ready for payment)
   - `d` = Payment Added (payment records exist)
   - `e` = Posted (journal entries created)
   - `b` = Voided

3. **Payment Processing**
   - Multiple payments per transaction
   - Split payment capability
   - Bank fee handling
   - Rounding adjustments
   - Journal entry generation on posting

4. **Integration Points**
   - Outstanding invoices from `tr_inv_hd`
   - Outstanding bills from `tr_vb_hd`
   - Journal entries in `tr_gl_hd` and `tr_gl_dt`
   - Voucher management

---

## 💼 Business Requirements

### Functional Requirements

1. **Transaction Creation**
   - Create new inflow transaction header
   - Select transaction type (Customer/Vendor/Other)
   - Select receiving account (cash/bank)
   - Set transaction date
   - Add internal memo

2. **Transaction Details**
   - Add multiple invoice/bill items
   - Link to outstanding invoices/bills
   - Set payment amounts per item
   - Associate with projects
   - Set COA accounts

3. **Payment Processing**
   - Add multiple payments
   - Split payments across items
   - Handle bank fees
   - Apply rounding adjustments
   - Track payment dates and proof

4. **Posting & Journal**
   - Post transaction to accounting
   - Generate automatic journal entries
   - Update invoice/bill status
   - Create voucher entries

5. **Transaction Management**
   - Edit draft transactions
   - Reopen completed transactions
   - Change receiving account
   - Void posted transactions
   - View transaction history

### Non-Functional Requirements

1. **Performance**
   - List view should load within 2 seconds
   - Payment processing should complete within 1 second
   - Support up to 1000 transactions per page

2. **Security**
   - Authentication required for all operations
   - Authorization based on user roles
   - Input validation and sanitization
   - SQL injection prevention
   - XSS prevention

3. **Data Integrity**
   - Transaction consistency
   - Atomic operations
   - Rollback on errors
   - Audit trail

---

## 🗄️ Database Schema

### Primary Tables

#### `tr_ncb_hd` (Transaction Header)
```sql
CREATE TABLE tr_ncb_hd (
    IdNcbHd VARCHAR(50) PRIMARY KEY,        -- Transaction ID (e.g., "VUK/NCB/2025/00001")
    TglNcbHd DATE,                          -- Transaction date
    CashBank ENUM('cash', 'bank'),          -- Account type
    IdCashBankDetail INT,                   -- Account ID (ms_kas.IdMsKas or ms_bank.IdMsBank)
    KeluarMasuk ENUM('K', 'M'),             -- K=Outflow, M=Inflow
    TotalNcbHd DECIMAL(15,2),               -- Total amount
    KetNcbHd TEXT,                          -- Description
    InternalMemo TEXT,                      -- Internal memo
    StatusNcbHd ENUM('a','g','c','d','e','b'), -- Status
    TipeTransHd ENUM('C','V','O'),          -- C=Customer, V=Vendor, O=Other
    IdSupplier INT,                         -- Customer/Vendor ID
    IdMsVoucher VARCHAR(50),                -- Voucher number
    InputBy VARCHAR(50),                    -- Created by
    InputDate DATETIME,                     -- Created date
    LastUpdateBy VARCHAR(50),               -- Last updated by
    LastUpdateDate DATETIME,                -- Last updated date
    PostBy VARCHAR(50),                     -- Posted by
    PostDate DATETIME,                      -- Posted date
    INDEX idx_status (StatusNcbHd),
    INDEX idx_date (TglNcbHd),
    INDEX idx_cashbank (CashBank, IdCashBankDetail)
);
```

#### `tr_ncb_dt` (Transaction Detail)
```sql
CREATE TABLE tr_ncb_dt (
    IdNcbDt INT AUTO_INCREMENT PRIMARY KEY,
    IdNcbHd VARCHAR(50),                    -- Header reference
    TipeTrans ENUM('C','V','O'),           -- Transaction type
    NoDetailTrans VARCHAR(50),              -- Invoice/Bill ID
    KdCoaDetail VARCHAR(20),                -- COA code
    e_InvDate DATE,                         -- Invoice date
    e_amount DECIMAL(15,2),                 -- Amount
    e_IdProject INT,                        -- Project ID
    LastUpdateBy VARCHAR(50),
    LastUpdateDate DATETIME,
    FOREIGN KEY (IdNcbHd) REFERENCES tr_ncb_hd(IdNcbHd),
    INDEX idx_header (IdNcbHd),
    INDEX idx_trans (NoDetailTrans)
);
```

#### `tr_ncb_payment` (Payment Records)
```sql
CREATE TABLE tr_ncb_payment (
    IdNcbPayment INT AUTO_INCREMENT PRIMARY KEY,
    IdNcbHd VARCHAR(50),                    -- Header reference
    TglBayar DATE,                          -- Payment date
    TotalBayar DECIMAL(15,2),              -- Payment amount
    BiayaBank DECIMAL(15,2) DEFAULT 0,     -- Bank fee
    NilaiPembulatan DECIMAL(15,2) DEFAULT 0, -- Rounding
    KdCoaSumberDana VARCHAR(20),            -- Source COA
    IdMsVoucher VARCHAR(50),                -- Voucher number
    FotoBukti VARCHAR(255),                 -- Proof image path
    StatusNcbPayment ENUM('a','e'),        -- a=Draft, e=Posted
    InputBy VARCHAR(50),
    InputDate DATETIME,
    PostBy VARCHAR(50),
    PostDate DATETIME,
    FOREIGN KEY (IdNcbHd) REFERENCES tr_ncb_hd(IdNcbHd),
    INDEX idx_header (IdNcbHd),
    INDEX idx_status (StatusNcbPayment)
);
```

### Related Tables

- `tr_inv_hd` - Customer invoices
- `tr_vb_hd` - Vendor bills
- `tr_gl_hd` - Journal headers
- `tr_gl_dt` - Journal details
- `ms_kas` - Cash accounts
- `ms_bank` - Bank accounts
- `ms_coa` - Chart of accounts
- `tr_project` - Projects

---

## 🔄 Current System Flow

See [Flow Diagrams](./Phase3.1_FlowDiagrams.md) for detailed flowcharts.

### High-Level Flow

1. **Transaction Creation**
   ```
   User selects inflow type → Create header (Status='a')
   → Add invoice/bill items → Update header (Status='g')
   → Save details → Update header (Status='c')
   ```

2. **Payment Processing**
   ```
   Transaction Status='c' → Add payment → Status='d'
   → Post payment → Generate journal → Status='e'
   ```

3. **Transaction Management**
   ```
   Draft/In Progress → Edit allowed
   Completed → Reopen allowed
   Posted → Void only
   ```

---

## 🎯 API Design

### Endpoints

#### 1. List Inflow Transactions
```
GET /api/v1/finance/cashbank/inflow
Query Parameters:
  - page (int): Page number
  - limit (int): Items per page
  - status (string): Filter by status
  - date_from (date): Start date
  - date_to (date): End date
  - cashbank (string): Filter by account type
  - account_id (int): Filter by account ID
```

#### 2. Get Inflow Transaction Detail
```
GET /api/v1/finance/cashbank/inflow/:id
```

#### 3. Create Inflow Transaction
```
POST /api/v1/finance/cashbank/inflow
Body: CreateInflowRequest
```

#### 4. Update Inflow Transaction
```
PUT /api/v1/finance/cashbank/inflow/:id
Body: UpdateInflowRequest
```

#### 5. Delete Inflow Transaction
```
DELETE /api/v1/finance/cashbank/inflow/:id
```

#### 6. Post Inflow Transaction
```
POST /api/v1/finance/cashbank/inflow/:id/post
Body: PostInflowRequest
```

#### 7. Void Inflow Transaction
```
POST /api/v1/finance/cashbank/inflow/:id/void
Body: VoidInflowRequest
```

#### 8. Get Outstanding Invoices/Bills
```
GET /api/v1/finance/cashbank/inflow/outstanding
Query Parameters:
  - type (string): 'C'=Customer, 'V'=Vendor, 'O'=Other
  - project_id (int): Filter by project
```

### Data Transfer Objects (DTOs)

See [API Design Document](./Phase3.1_API_Design.md) for detailed DTO specifications.

---

## 📋 Migration Plan

### Phase 1: Backend API Development (Week 1-2)

1. **Entity Models** (Day 1-2)
   - Create GORM models for `tr_ncb_hd`, `tr_ncb_dt`, `tr_ncb_payment`
   - Define relationships and constraints

2. **Repository Layer** (Day 3-5)
   - Implement CRUD operations
   - Implement complex queries (outstanding items, payment calculations)
   - Add transaction handling

3. **Use Case Layer** (Day 6-8)
   - Implement business logic
   - Status workflow management
   - Validation rules
   - Journal entry generation

4. **Adaptor Layer** (Day 9-10)
   - HTTP handlers
   - Request/response mapping
   - Error handling

### Phase 2: Frontend Integration (Week 2-3)

1. **API Wrapper** (Day 1)
   - Create `FinanceApi.php` class
   - Implement authentication
   - Error handling

2. **List View Migration** (Day 2)
   - Migrate `index.php` to use API
   - Update AJAX calls

3. **Form Migration** (Day 3-4)
   - Migrate `AddNewInflow.php`
   - Migrate detail views
   - Update form submissions

4. **Payment Processing** (Day 5-6)
   - Migrate payment handlers
   - Update payment forms
   - Test split payments

5. **Settings & Management** (Day 7)
   - Migrate settings handlers
   - Update reopen/void functionality

### Phase 3: Testing & Refinement (Week 3)

1. **Unit Testing** (Day 1-2)
   - Test all API endpoints
   - Test business logic
   - Test edge cases

2. **Integration Testing** (Day 3-4)
   - Test end-to-end flows
   - Test payment processing
   - Test journal generation

3. **User Acceptance Testing** (Day 5)
   - Test with real data
   - Validate business rules
   - Performance testing

---

## 🧪 Testing Strategy

### Unit Tests
- Repository methods
- Use case business logic
- DTO validation

### Integration Tests
- API endpoints
- Database transactions
- Journal entry generation

### End-to-End Tests
- Complete transaction flow
- Payment processing
- Status transitions

### Test Cases

See [Test Cases Document](./Phase3.1_TestCases.md) for detailed test scenarios.

---

## ⚠️ Risk Assessment

### Technical Risks

1. **Data Migration**
   - Risk: Existing data compatibility
   - Mitigation: Comprehensive testing with production-like data

2. **Performance**
   - Risk: API response time
   - Mitigation: Query optimization, caching, pagination

3. **Transaction Integrity**
   - Risk: Data inconsistency during migration
   - Mitigation: Database transactions, rollback mechanisms

### Business Risks

1. **User Adoption**
   - Risk: Users unfamiliar with new interface
   - Mitigation: Maintain similar UI/UX, provide training

2. **Business Logic Changes**
   - Risk: Unintended behavior changes
   - Mitigation: Thorough testing, business user validation

---

## 📝 Notes

- All existing business rules must be preserved
- Journal entry generation logic is complex and needs careful migration
- Payment split functionality requires special attention
- Integration with outstanding invoices/bills must be maintained

---

**Next Steps**: Review this documentation, approve API design, begin Phase 1 implementation.

