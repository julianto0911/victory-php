# DP Reconciliation Module

**Module**: DP (Down Payment) Reconciliation  
**Route**: `?page=d166`  
**Permission**: `166_y`  
**Status**: ✅ Migrated to Go API

---

## 📋 Overview

The DP Reconciliation module tracks and displays outstanding Down Payment (DP) amounts for Material Purchase Orders (MPO) and Equipment Rental/Lease orders (Sewa Alat). It shows how much of the original DP has been reconciled (matched) with subsequent payments and calculates the remaining outstanding balance.

---

## 🔄 What is DP Reconciliation?

### Business Process Flow

1. **Initial DP Payment** (TypePayment = 2 for MPO, TipePembayaran = 1 for Sewa Alat)
   - When a Purchase Order (PO) or SPK is created, a Down Payment is made
   - This initial DP is recorded in the system
   - Example: Pay Rp 10,000,000 as DP for a material purchase

2. **Subsequent Payments** (TypePayment = 100 = Matching/Reconciled)
   - Later payments can be marked as "Matching" (reconciled) against the original DP
   - These matching payments reduce the outstanding DP balance
   - Example: Pay Rp 3,000,000 and mark it as matching → reduces outstanding DP

3. **Reconciliation Calculation**
   ```
   Outstanding DP = Original DP Amount - Sum of All Reconciled Payments
   ```

### Example Scenario

| Step | Transaction | Amount | TypePayment | Result |
|------|------------|--------|-------------|--------|
| 1 | Initial DP Payment | Rp 10,000,000 | 2 (DP) | DP Amount: Rp 10,000,000 |
| 2 | Matching Payment #1 | Rp 3,000,000 | 100 (Matching) | Reconciled: Rp 3,000,000<br>Outstanding: Rp 7,000,000 |
| 3 | Matching Payment #2 | Rp 2,000,000 | 100 (Matching) | Reconciled: Rp 5,000,000<br>Outstanding: Rp 5,000,000 |
| 4 | Final Payment | Rp 5,000,000 | 100 (Matching) | Reconciled: Rp 10,000,000<br>Outstanding: Rp 0 (removed from list) |

---

## 📊 Data Sources

The module combines data from two payment types:

### 1. Material Payment Orders (MPO) - TypePayment = 2
- **Table**: `tr_material_payment`
- **Join**: `tr_po_hd`, `tr_finance_invtagihan`, `ms_supplier`, `tr_project`
- **Reconciled Amount**: Sum of payments where `TypePayment = 100` AND `StatusMaterialPay = 'd'`
- **Filter**: Only shows where `StatusMaterialPay = 'd'` (posted) AND `TypePayment = 2` (DP)

### 2. Equipment Rental Payments (Sewa Alat) - TipePembayaran = 1
- **Table**: `tr_sewaalat_payment`
- **Join**: `tr_finance_invtagihan`, `tr_spk_alatbeli_hd`, `tr_spk_maintainalat_hd`, `tr_spk_finalsewaalat_hd`, `ms_supplier`, `tr_project`
- **Types**: 
  - SBA (Beli Alat) - Equipment Purchase
  - SMA (Maintain Alat) - Equipment Maintenance
  - SSA (Sewa Alat) - Equipment Rental
- **Reconciled Amount**: Sum of payments where `TipePembayaran = 100` AND `StatusSewaPay = 'd'`
- **Filter**: Only shows where `StatusSewaPay = 'd'` (posted) AND `TipePembayaran = 1` (DP)

---

## 🔍 Query Logic

### Main Query Structure

```sql
-- MPO Payments (TypePayment = 2 = DP)
SELECT 
    mp.IdPoHd AS id_po_spk,
    mp.TotalTagihan AS total_tagihan_po_spk,
    -- ... other fields ...
    COALESCE(r.TotalTagihanSudahMatch, 0) AS total_tagihan_sudah_match
FROM tr_material_payment mp
WHERE mp.StatusMaterialPay = 'd' AND mp.TypePayment = 2
LEFT JOIN (
    SELECT IdPoHd, SUM(TotalTagihan) AS TotalTagihanSudahMatch
    FROM tr_material_payment
    WHERE StatusMaterialPay = 'd' AND TypePayment = 100  -- Reconciled payments
    GROUP BY IdPoHd
) r ON mp.IdPoHd = r.IdPoHd

UNION ALL

-- Sewa Alat Payments (TipePembayaran = 1 = DP)
SELECT 
    sp.IdSpkSewaHd AS id_po_spk,
    sp.TotalTagihan AS total_tagihan_po_spk,
    -- ... other fields ...
    COALESCE(r.TotalTagihanSudahMatch, 0) AS total_tagihan_sudah_match
FROM tr_sewaalat_payment sp
WHERE sp.StatusSewaPay = 'd' AND sp.TipePembayaran = 1
LEFT JOIN (
    SELECT IdSpkSewaHd, SUM(TotalTagihan) AS TotalTagihanSudahMatch
    FROM tr_sewaalat_payment
    WHERE StatusSewaPay = 'd' AND TipePembayaran = 100  -- Reconciled payments
    GROUP BY IdSpkSewaHd
) r ON sp.IdSpkSewaHd = r.IdSpkSewaHd
```

### Filtering

- Only shows records where `Outstanding > 0`
- Only shows posted payments (`StatusMaterialPay = 'd'` or `StatusSewaPay = 'd'`)
- Only shows DP payments (not regular payments)

---

## 📁 File Structure

```
Pages/Finance/DpRekon/
├── index.php              # Main entry point (permission check, includes view)
├── View_DpRekon.php       # DataTables view with server-side processing
├── backend.php            # API bridge for DataTables AJAX requests
├── AjaxDpRekon.js        # Frontend JavaScript (minimal - mostly DataTables)
└── README.md             # This file
```

---

## 🔌 API Integration

### Go API Endpoint
- **URL**: `GET /api/v1/finance/dp-reconciliation`
- **Authentication**: Required (JWT token)
- **Response**: Array of `DpReconciliationResponse` objects

### PHP API Wrapper
- **Class**: `FinanceApi`
- **Method**: `apiGetDpReconciliationList()`
- **Location**: `API/FinanceApi.php`

### Backend Bridge
- **File**: `backend.php`
- **Action**: `?action=list`
- **Format**: DataTables server-side processing format

---

## 📊 Display Columns

| Column | Description | Source |
|--------|-------------|--------|
| No | Row number | Calculated |
| PO | PO/SPK ID | `id_po_spk` |
| Vendor | Supplier ID and Name | `id_supplier_po_spk` + `nm_supplier_po_spk` |
| Project | Project ID and Name | `id_project_po_spk` + `nm_project_po_spk` |
| Type | Transaction type | `tipe_transaksi_kata` (Material, Beli Alat, Sewa Alat, Maintain Alat) |
| Doc No | Invoice/Document Number | `inv_no_po_spk` |
| DP Amount | Original DP amount | `total_tagihan_po_spk` |
| Reconciled | Amount already reconciled | `total_tagihan_sudah_match` |
| Outstanding | Remaining DP balance | `outstanding` (calculated) |
| Action | Link to detail page | Generated based on transaction type |

---

## 🔗 Detail Links

The module generates detail links based on transaction type:

### MPO (Material Payment Orders)
- **Link**: `media?page=J201&[encrypted_params]`
- **Params**: `detail_1={project_id}&detail_2={po_id}&detail_3=Finance&detail_4=0`

### Sewa Alat (Equipment Rental)
- **SBA (Beli Alat)**: `media?page=c297&[encrypted_params]`
- **SMA (Maintain Alat)**: `media?page=c293&[encrypted_params]`
- **SSA (Sewa Alat)**: `media?page=C287&[encrypted_params]`
- **Params**: `detail_2={project_id}&detail_1={spk_id}&detail_3=Finance&detail_4=0`

---

## 💡 Key Concepts

### TypePayment Values (for MPO)
- **2** = Down Payment (DP) - Initial payment
- **100** = Matching/Reconciled - Payment that offsets the DP
- **1, 3** = Single Payment / Partial Payment - Regular payments (not shown here)
- **5** = Retensi (Retention) - Retention payment

### TipePembayaran Values (for Sewa Alat)
- **1** = Down Payment (DP) - Initial payment
- **100** = Matching/Reconciled - Payment that offsets the DP
- **2, 3** = Termin Payment - Regular installment payments (not shown here)
- **5** = Retensi (Retention) - Retention payment

### Status Values
- **'d'** = Posted/Completed - Only posted payments are shown
- **'a'** = Draft/New
- **'b'** = Submitted
- **'c'** = Wait for Payment

---

## 🎯 Business Rules

1. **Only Posted Payments**: Only shows DP payments that have been posted (`StatusMaterialPay = 'd'` or `StatusSewaPay = 'd'`)

2. **Only DP Payments**: Only shows initial DP payments, not regular payments
   - MPO: `TypePayment = 2`
   - Sewa Alat: `TipePembayaran = 1`

3. **Only Outstanding**: Only shows records where `Outstanding > 0`
   - If all DP has been reconciled, the record disappears from the list

4. **Reconciliation Calculation**: 
   - Reconciled amount = Sum of all matching payments (`TypePayment = 100` or `TipePembayaran = 100`)
   - Outstanding = Original DP - Reconciled Amount

5. **Invoice Requirement**: DP must be linked to a posted invoice in `tr_finance_invtagihan`
   - Status: `StatusFinInvTag = 'c'` (completed)
   - Type: `TypeTransaksiFinInvTag = 'MPO'` (for MPO) or `IN('SW1','BL1','MA1')` (for Sewa Alat)

---

## 🔧 Technical Details

### DataTables Configuration
- **Server-side processing**: Yes
- **Pagination**: Disabled (shows all records)
- **Search**: Enabled
- **Sorting**: Enabled
- **Scroll**: Fixed header with vertical scroll (600px)
- **Fixed columns**: First 3 columns fixed on left
- **Export**: Excel and Print buttons

### API Response Format
```json
{
  "code": 200,
  "message": "Success",
  "data": [
    {
      "id_po_spk": "MPO/2024/001",
      "total_tagihan_po_spk": 10000000,
      "id_project_po_spk": 1,
      "nm_project_po_spk": "Project ABC",
      "id_supplier_po_spk": 10,
      "nm_supplier_po_spk": "Supplier XYZ",
      "inv_no_po_spk": "INV-001",
      "total_tagihan_sudah_match": 5000000,
      "jenis": "MPO",
      "tipe_transaksi": "MPO",
      "tipe_transaksi_kata": "Material",
      "outstanding": 5000000
    }
  ]
}
```

---

## 📝 Notes

- **Data Source**: The module only shows DP for transactions created through SPK/PO (as indicated by the warning message)
- **Real-time**: Data is fetched from the API in real-time, so reconciliation status is always current
- **Performance**: Server-side processing ensures good performance even with large datasets
- **Last Click Highlight**: The module remembers the last clicked row using localStorage

---

## 🚀 Migration Status

- ✅ Go API Backend (Repository, Usecase, Adaptor)
- ✅ PHP API Wrapper (`FinanceApi.php`)
- ✅ Backend Bridge (`backend.php`)
- ✅ Frontend View (`View_DpRekon.php`) - Migrated to DataTables
- ✅ Routes wired in `wire.go`

---

**Last Updated**: 2025-01-XX  
**Version**: 1.0  
**Maintained By**: Development Team

