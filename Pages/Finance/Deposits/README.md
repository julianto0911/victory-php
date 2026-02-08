# Deposits Module

**Module**: Deposits Management  
**Route**: `?page=d256`  
**Permission**: `168_y` (Input: `168_y`, Post: `168_y`)  
**Status**: ✅ Migrated to Go API

---

## 📋 Overview

The Deposits module manages vendor deposits (down payments to suppliers). It tracks deposit transactions from creation through submission, posting, and completion. When a deposit is posted, it generates a transaction number and creates a corresponding record in the finance invoice/tagihan system.

---

## 🔄 Business Process Flow

### Deposit Workflow States

The deposit follows a state machine workflow:

```
[a] New (Draft)
    ↓ (Submit)
[b] Submitted
    ↓ (Post)
[c] Wait for Payment
    ↓ (Payment Processed)
[d] Completed
```

### State Descriptions

| Status | Code | Description | Allowed Actions |
|--------|------|-------------|-----------------|
| **New** | `a` | Draft deposit, can be edited/deleted | Edit, Delete, Submit |
| **Submitted** | `b` | Deposit submitted, locked for editing | Unsubmit, Post |
| **Wait for Payment** | `c` | Deposit posted, waiting for payment processing | None (read-only) |
| **Completed** | `d` | Payment completed | None (read-only) |

---

## 📊 Database Schema

### Main Table: `tr_deposit_hd`

```sql
CREATE TABLE `tr_deposit_hd` (
  `IdTrDepoHd` int NOT NULL AUTO_INCREMENT,
  `DateDepo` date NOT NULL,
  `IdSupplier` int NOT NULL,
  `IdProject` int NOT NULL,
  `KdCoaAcc` varchar(10) NOT NULL,
  `TotalDepo` double NOT NULL,
  `KetDepo` varchar(255) NOT NULL,
  `StatusDepo` char(1) NOT NULL,
  `LastUpdateBy` varchar(10) NOT NULL,
  `LastUpdateDate` datetime NOT NULL,
  `PostBy` varchar(10) DEFAULT NULL,
  `PostDate` datetime DEFAULT NULL,
  `NoTransaksi` varchar(18) DEFAULT NULL,
  `TipeDeposit` char(1) NOT NULL COMMENT 'a:vendor depo',
  `InvNo` varchar(255) NOT NULL,
  PRIMARY KEY (`IdTrDepoHd`)
);
```

### Related Table: `tr_finance_invtagihan`

When a deposit is posted, a record is created in `tr_finance_invtagihan`:
- **Link**: `tr_deposit_hd.NoTransaksi = tr_finance_invtagihan.IdTransaksi`
- **Type**: `TypeTransaksiFinInvTag = 'DPS'`
- **Status**: `StatusFinInvTag = 'b'` (initial status)

---

## 🔄 Operations

### 1. Create Deposit

**Endpoint**: `POST /api/v1/finance/deposits`

**Required Fields**:
- `date_depo` - Deposit date
- `id_supplier` - Supplier ID
- `id_project` - Project ID
- `kd_coa_acc` - COA Account code
- `total_depo` - Deposit amount (must be > 0)
- `ket_depo` - Description
- `tipe_deposit` - Deposit type (default: 'a' = Vendor deposit)
- `inv_no` - Invoice/Document number

**Business Rules**:
- All fields are required
- `total_depo` must be greater than 0
- Initial status is automatically set to 'a' (New)
- `last_update_by` is automatically set from session

### 2. Update Deposit

**Endpoint**: `PUT /api/v1/finance/deposits`

**Restrictions**:
- Only deposits with status 'a' (New) can be updated
- Once submitted, deposits cannot be edited

**Validation**:
- Checks if deposit exists
- Validates status is 'a'
- Updates all fields except status

### 3. Delete Deposit

**Endpoint**: `DELETE /api/v1/finance/deposits/:id`

**Restrictions**:
- Only deposits with status 'a' (New) can be deleted
- Deposits that have been posted (exist in `tr_finance_invtagihan`) cannot be deleted

**Validation**:
- Checks if deposit exists
- Validates status is 'a'
- Checks if deposit has been posted (prevents deletion if linked to finance system)

### 4. Submit Deposit

**Endpoint**: `POST /api/v1/finance/deposits/:id/submit`

**Action**: Changes status from 'a' (New) → 'b' (Submitted)

**Business Rules**:
- Only deposits with status 'a' can be submitted
- Locks the deposit for editing
- Updates `LastUpdateBy` and `LastUpdateDate`

### 5. Unsubmit Deposit

**Endpoint**: `POST /api/v1/finance/deposits/:id/unsubmit`

**Action**: Changes status from 'b' (Submitted) → 'a' (New)

**Business Rules**:
- Only deposits with status 'b' can be unsubmitted
- Allows editing again
- Updates `LastUpdateBy` and `LastUpdateDate`

### 6. Post Deposit

**Endpoint**: `POST /api/v1/finance/deposits/:id/post`

**Action**: Changes status from 'b' (Submitted) → 'c' (Wait for Payment)

**Process**:
1. Validates deposit status is 'b' (Submitted)
2. Generates transaction number: `VUK/DPS/YY/MM/XXXX`
   - Format: `VUK/DPS/24/01/0001`
   - Auto-increments based on month/year
3. Updates deposit:
   - Sets `StatusDepo = 'c'`
   - Sets `NoTransaksi` to generated number
   - Sets `PostBy` and `PostDate`
4. Creates record in `tr_finance_invtagihan`:
   - `IdTransaksi` = Generated `NoTransaksi`
   - `InvNo` = Deposit's `InvNo`
   - `InvDate`, `InvDueDate`, `PaySchDate` = Deposit's `DateDepo`
   - `TotalInv` = Deposit's `TotalDepo`
   - `StatusFinInvTag` = 'b'
   - `TypeTransaksiFinInvTag` = 'DPS'
   - `IdSupplier`, `IdProject` = From deposit

**Transaction Safety**:
- All operations are wrapped in a database transaction
- If any step fails, entire operation is rolled back

---

## 🔢 Transaction Number Generation

### Format
```
VUK/DPS/YY/MM/XXXX
```

### Example
- `VUK/DPS/24/01/0001` - First deposit in January 2024
- `VUK/DPS/24/01/0002` - Second deposit in January 2024
- `VUK/DPS/24/02/0001` - First deposit in February 2024

### Logic
1. Extract current year/month: `YY/MM` (e.g., `24/01`)
2. Find maximum existing number for the month: `SELECT MAX(NoTransaksi) WHERE NoTransaksi LIKE 'VUK/DPS/24/01/%'`
3. Extract last 4 digits and increment
4. Format as 4-digit zero-padded number: `%04d`

---

## 🔗 Integration with Finance System

### Link to `tr_finance_invtagihan`

When a deposit is posted:
- **Link Column**: `tr_deposit_hd.NoTransaksi = tr_finance_invtagihan.IdTransaksi`
- **Type Identifier**: `tr_finance_invtagihan.TypeTransaksiFinInvTag = 'DPS'`

This allows the finance system to:
- Track deposits as payable items
- Process payments against deposits
- Generate reports including deposits
- Reconcile deposit payments

### Deletion Protection

Deposits that have been posted cannot be deleted because:
1. They have a `NoTransaksi` generated
2. A record exists in `tr_finance_invtagihan`
3. The finance system may have processed payments against it

The system checks for this relationship before allowing deletion.

---

## 📁 File Structure

```
Pages/Finance/Deposits/
├── index.php                    # Main entry point (permission check, includes forms and view)
├── view_deposits.php           # DataTables view with server-side processing
├── backend.php                 # API bridge for all CRUD and workflow operations
├── Form_AddNewDepo.php        # Add new deposit form modal
├── Form_EditDepo.php          # Edit deposit form modal
├── Form_DelDepo.php           # Delete confirmation form modal
├── Form_SubmitDepo.php        # Submit deposit form modal
├── Form_UnsubmitDepo.php      # Unsubmit deposit form modal
├── Form_PostDepo.php          # Post deposit form modal
├── Ajax_Deposits.js           # Frontend AJAX handlers
└── README.md                  # This file
```

---

## 🔌 API Integration

### Go API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/v1/finance/deposits` | Get paginated deposits list |
| `POST` | `/api/v1/finance/deposits` | Create new deposit |
| `PUT` | `/api/v1/finance/deposits` | Update existing deposit |
| `DELETE` | `/api/v1/finance/deposits/:id` | Delete deposit |
| `POST` | `/api/v1/finance/deposits/:id/submit` | Submit deposit |
| `POST` | `/api/v1/finance/deposits/:id/unsubmit` | Unsubmit deposit |
| `POST` | `/api/v1/finance/deposits/:id/post` | Post deposit |

### PHP API Wrapper

**Class**: `FinanceApi`  
**Location**: `API/FinanceApi.php`

**Methods**:
- `apiGetDepositList($page, $size, $keyword, $sort, $order)`
- `apiCreateDeposit($dateDepo, $idSupplier, $idProject, $kdCoaAcc, $totalDepo, $ketDepo, $tipeDeposit, $invNo)`
- `apiUpdateDeposit($idTrDepoHd, $dateDepo, $idSupplier, $idProject, $kdCoaAcc, $totalDepo, $ketDepo, $tipeDeposit, $invNo)`
- `apiDeleteDeposit($idTrDepoHd)`
- `apiSubmitDeposit($idTrDepoHd)`
- `apiUnsubmitDeposit($idTrDepoHd)`
- `apiPostDeposit($idTrDepoHd)`

### Backend Bridge

**File**: `backend.php`  
**Actions**:
- `?action=list` - Get deposits list (DataTables format)
- `?action=add` - Create deposit
- `?action=edit` - Update deposit
- `?action=delete` - Delete deposit
- `?action=submit` - Submit deposit
- `?action=unsubmit` - Unsubmit deposit
- `?action=post` - Post deposit

---

## 📊 Display Columns

| Column | Description | Source |
|--------|-------------|--------|
| Draft ID | Internal deposit ID | `id_tr_depo_hd` |
| Transaction ID | Generated transaction number (after posting) | `no_transaksi` (or "Pending ..") |
| Type | Deposit type | `tipe_deposit_kata` (e.g., "Depo to Vendor") |
| Accounting Date | Deposit date | `date_depo` (formatted) |
| Counterparty | Supplier ID and Name | `id_supplier` + `nm_supplier` |
| Project | Project ID and Name | `id_project` + `nm_project` |
| Account | COA code and name | `kd_coa_acc` + `nm_coa_acc` |
| Amount | Deposit amount | `total_depo` (formatted) |
| Desc | Description | `ket_depo` |
| Status | Current status with icon | `status_depo` (formatted with HTML) |
| Action | Action buttons based on status | Generated dynamically |

---

## 🎨 Status Display

| Status | Icon | Color | Display Text |
|--------|------|-------|--------------|
| `a` (New) | 🔓 | Info (blue) | New |
| `b` (Submitted) | 🔒 | Warning (yellow) | Submitted |
| `c` (Wait for Payment) | 🔒 | Purple | Wait for Payment |
| `d` (Completed) | 🔒 | Danger (red) | Completed |

---

## 🔐 Permission Control

### Access Control
- **Page Access**: `in_array('168_y', $ValidasiAccess)`
- **Input Permission**: `in_array('168_y', $ValidasiInput)` - Required for Create, Edit, Delete, Submit, Unsubmit
- **Post Permission**: `in_array('168_y', $ValidasiPost)` - Required for Post operation

### Action Button Visibility

**Status 'a' (New)**:
- Delete button (if has Input permission)
- Edit button (if has Input permission)
- Submit button (if has Input permission)

**Status 'b' (Submitted)**:
- Unsubmit button (if has Input permission)
- Post button (if has Post permission)

**Status 'c' or 'd'**:
- No action buttons (read-only)

---

## 💡 Key Concepts

### Deposit Types (`TipeDeposit`)
- **'a'** = Deposit to Vendor (most common)
- Other types may be added in the future

### Status Flow
```
New (a) → Submit → Submitted (b) → Post → Wait for Payment (c) → [Payment Process] → Completed (d)
         ↑                                                              ↓
         └────────────────────── Unsubmit ───────────────────────────┘
```

### Transaction Number
- Generated only when deposit is posted
- Format: `VUK/DPS/YY/MM/XXXX`
- Unique per month/year
- Auto-increments sequentially

### Date Handling
- **Input Format**: DD-MM-YYYY (from datepicker)
- **Storage Format**: YYYY-MM-DD (MySQL DATE)
- **Display Format**: DD-MMM-YYYY (e.g., "15-Jan-2024")

---

## 🔧 Technical Details

### DataTables Configuration
- **Server-side processing**: Yes
- **Pagination**: Enabled (default 25 per page)
- **Search**: Enabled (searches across multiple fields)
- **Sorting**: Enabled (all columns sortable except Action)
- **Export**: Copy, CSV, Excel, PDF, Print buttons

### Searchable Fields (Wildcards)
- `tr_deposit_hd.IdTrDepoHd`
- `tr_deposit_hd.NoTransaksi`
- `ms_supplier.NmSupplier`
- `tr_project.NmProject`
- `mscoa4_detail.NmCoaDetail`
- `tr_deposit_hd.KetDepo`
- `tr_deposit_hd.InvNo`

### API Response Format
```json
{
  "code": 200,
  "message": "Success",
  "data": [
    {
      "id_tr_depo_hd": 1,
      "date_depo": "2024-01-15",
      "id_supplier": 10,
      "nm_supplier": "Supplier ABC",
      "id_project": 1,
      "nm_project": "Project XYZ",
      "kd_coa_acc": "1101.01",
      "nm_coa_acc": "Cash Account",
      "total_depo": 10000000,
      "ket_depo": "Deposit for material purchase",
      "status_depo": "a",
      "tipe_deposit": "a",
      "tipe_deposit_kata": "Depo to Vendor",
      "inv_no": "INV-001",
      "no_transaksi": null,
      "last_update_by": "USER001",
      "last_update_date": "2024-01-15T10:30:00Z",
      "post_by": null,
      "post_date": null
    }
  ],
  "meta_data": {
    "pagination": {
      "current_page": 1,
      "limit": 25,
      "total_pages": 1,
      "total_records": 10
    }
  }
}
```

---

## 🚨 Business Rules & Validations

### Create Deposit
- ✅ All fields required
- ✅ `total_depo` must be > 0
- ✅ `date_depo` must be valid date
- ✅ Supplier, Project, and COA must exist

### Update Deposit
- ✅ Deposit must exist
- ✅ Status must be 'a' (New)
- ✅ All fields required
- ✅ `total_depo` must be > 0

### Delete Deposit
- ✅ Deposit must exist
- ✅ Status must be 'a' (New)
- ✅ Deposit must not have been posted (no record in `tr_finance_invtagihan`)

### Submit Deposit
- ✅ Deposit must exist
- ✅ Status must be 'a' (New)

### Unsubmit Deposit
- ✅ Deposit must exist
- ✅ Status must be 'b' (Submitted)

### Post Deposit
- ✅ Deposit must exist
- ✅ Status must be 'b' (Submitted)
- ✅ Transaction number is auto-generated
- ✅ Record created in `tr_finance_invtagihan`

---

## 🔄 Transaction Safety

### Database Transactions
All multi-step operations use database transactions:

1. **Post Operation**:
   - Begin transaction
   - Generate transaction number
   - Update deposit record
   - Insert into `tr_finance_invtagihan`
   - Commit (or rollback on error)

2. **Delete Operation**:
   - Checks if posted before allowing deletion
   - Single table operation (no transaction needed)

### Error Handling
- All API errors are caught and returned with appropriate messages
- Database errors trigger rollback
- Validation errors prevent operation execution

---

## 📝 Notes

- **Date Format**: The system handles date conversion between frontend (DD-MM-YYYY) and backend (YYYY-MM-DD) formats
- **Amount Formatting**: Amounts are displayed with thousand separators (e.g., "10,000,000")
- **Transaction Number**: Once generated, the transaction number cannot be changed
- **Posting**: Once posted, the deposit becomes part of the finance system and cannot be deleted
- **Status Progression**: Status can only move forward (or backward one step via Unsubmit)

---

## 🚀 Migration Status

- ✅ Go API Backend
  - ✅ Entity (`tr_deposit_hd.go`)
  - ✅ DTOs (Request/Response)
  - ✅ Repository (CRUD + Workflow methods)
  - ✅ Usecase (Business logic + Validation)
  - ✅ Adaptor (HTTP handlers)
  - ✅ Routes wired in `wire.go`
- ✅ PHP API Wrapper (`FinanceApi.php`)
- ✅ Backend Bridge (`backend.php`)
- ✅ Frontend View (`view_deposits.php`) - Migrated to DataTables
- ✅ All Form Modals (Add, Edit, Delete, Submit, Unsubmit, Post)
- ✅ AJAX Handlers (`Ajax_Deposits.js`)
- ✅ Legacy `Save_*.php` files removed

---

## 🔍 Related Modules

- **Finance Dashboard** - May show deposit statistics
- **Cash & Bank** - Deposits may be processed through cash/bank transactions
- **Vendor Bills** - Deposits are linked to vendor invoices
- **Accounting Journal** - Posted deposits generate journal entries

---

**Last Updated**: 2025-01-XX  
**Version**: 1.0  
**Maintained By**: Development Team

