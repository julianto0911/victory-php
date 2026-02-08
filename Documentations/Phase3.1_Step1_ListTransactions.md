# Phase 3.1 - Step 1: List/View Inflow Transactions API

**Status**: 📋 **READY FOR IMPLEMENTATION**  
**Priority**: Step 1 of 12  
**Estimated Time**: 2-3 hours  

---

## 📋 What We're Building

### API Endpoint
```
GET /api/v1/finance/cashbank/inflow
```

### Features
- List all inflow transactions (KeluarMasuk = 'M')
- Filter by date (default: last 1 month)
- Filter by status, account type, account ID, transaction type
- Pagination support
- Search by transaction ID or description
- Join with ms_kas and ms_bank to get account names
- Join with ms_supplier or ms_customer to get vendor/customer names

---

## 🔍 Current PHP Implementation Analysis

### Current Query (from `index.php`)
```sql
SELECT
    tr_ncb_hd.IdNcbHd,
    tr_ncb_hd.TglNcbHd,
    tr_ncb_hd.TotalNcbHd,
    tr_ncb_hd.KetNcbHd,
    tr_ncb_hd.CashBank,
    tr_ncb_hd.IdCashBankDetail,
    tr_ncb_hd.StatusNcbHd,
    tr_ncb_hd.IdMsVoucher,
    tr_ncb_hd.TipeTransHd,
    tr_ncb_hd.IdSupplier,
    tr_ncb_hd.InputBy,
    tr_ncb_hd.InternalMemo
FROM tr_ncb_hd
WHERE
    tr_ncb_hd.KeluarMasuk = 'M' AND
    tr_ncb_hd.TglNcbHd >= '$tanggal_bulan_lalu'
```

### Additional Queries (N+1 Problem - needs optimization)
- For each transaction, separate query to get:
  - Cash account name (if CashBank = 'cash')
  - Bank account name (if CashBank = 'bank')
  - Supplier/Customer name

**Note**: We'll optimize this in Go by using JOINs instead of N+1 queries.

---

## 🎯 Implementation Plan

### 1. Create Entity Model
- File: `erp-api/internal/entity/tr_ncb_hd.go`
- GORM model for `tr_ncb_hd` table

### 2. Create DTOs
- File: `erp-api/internal/dto/request.go` (add InflowListRequest)
- File: `erp-api/internal/dto/response.go` (add InflowListResponse)

### 3. Create Repository
- File: `erp-api/internal/repository/repo_cashbank_inflow.go`
- Method: `Page(ctx, filter)` - List with pagination
- Method: `Count(ctx, filter)` - Count for pagination
- Optimize with JOINs to avoid N+1 queries

### 4. Create Usecase
- File: `erp-api/internal/usecase/uc_cashbank_inflow.go`
- Method: `Page(ctx, filter)` - Business logic

### 5. Create Adaptor
- File: `erp-api/internal/adaptor/adp_cashbank_inflow.go`
- Handler: `Page(c *gin.Context)` - HTTP handler

### 6. Wire Routes
- File: `erp-api/internal/wire/wire.go`
- Add route: `GET /api/v1/finance/cashbank/inflow`

---

## 📊 Response Structure

```json
{
  "success": true,
  "data": {
    "items": [
      {
        "id": "VUK/NCB/2025/00001",
        "date": "2025-12-26",
        "cashbank": "bank",
        "account_id": 1,
        "account_name": "Bank BCA - 1234567890",
        "account_detail": "1234567890<br><quote class=\"text-muted\">BCA Main Account</quote>",
        "type": "C",
        "type_name": "Customer Invoice",
        "supplier_id": 10,
        "supplier_name": "PT Customer ABC",
        "total": 5000000.00,
        "description": "Payment for Invoice INV-001",
        "internal_memo": "Urgent payment",
        "status": "c",
        "status_name": "Voucher Issued",
        "status_icon": "<i class=\"fa-solid fa-lock text-warning\"></i>",
        "voucher": "VCH-2025-001",
        "input_by": "user001",
        "input_date": "2025-12-26T10:00:00Z"
      }
    ],
    "pagination": {
      "page": 1,
      "limit": 20,
      "total": 150,
      "total_pages": 8
    }
  },
  "message": "Success"
}
```

---

## 🔧 Technical Details

### Query Optimization
Instead of N+1 queries, we'll use LEFT JOINs:
```sql
SELECT 
    tr_ncb_hd.*,
    CASE 
        WHEN tr_ncb_hd.CashBank = 'cash' THEN ms_kas.NmMsKas
        WHEN tr_ncb_hd.CashBank = 'bank' THEN ms_bank.NmMsBank
    END as account_name,
    CASE 
        WHEN tr_ncb_hd.CashBank = 'bank' THEN ms_bank.NoRekening
        ELSE NULL
    END as account_number,
    CASE 
        WHEN tr_ncb_hd.TipeTransHd = 'C' THEN ms_customer.NmCustomer
        WHEN tr_ncb_hd.TipeTransHd = 'V' THEN ms_supplier.NmSupplier
        ELSE NULL
    END as supplier_customer_name
FROM tr_ncb_hd
LEFT JOIN ms_kas ON tr_ncb_hd.CashBank = 'cash' AND ms_kas.IdMsKas = tr_ncb_hd.IdCashBankDetail
LEFT JOIN ms_bank ON tr_ncb_hd.CashBank = 'bank' AND ms_bank.IdMsBank = tr_ncb_hd.IdCashBankDetail
LEFT JOIN ms_customer ON tr_ncb_hd.TipeTransHd = 'C' AND ms_customer.IdCustomer = tr_ncb_hd.IdSupplier
LEFT JOIN ms_supplier ON tr_ncb_hd.TipeTransHd = 'V' AND ms_supplier.IdSupplier = tr_ncb_hd.IdSupplier
WHERE tr_ncb_hd.KeluarMasuk = 'M'
```

### Filter Parameters
- `page` (int): Page number (default: 1)
- `limit` (int): Items per page (default: 20, max: 100)
- `status` (string): Filter by status (a, g, c, d, e, b)
- `date_from` (date): Start date (YYYY-MM-DD)
- `date_to` (date): End date (YYYY-MM-DD)
- `cashbank` (string): Filter by account type (cash, bank)
- `account_id` (int): Filter by account ID
- `type` (string): Filter by transaction type (C, V, O)
- `search` (string): Search by transaction ID or description

---

## ✅ Acceptance Criteria

1. ✅ API returns list of inflow transactions
2. ✅ Default filter: last 1 month, KeluarMasuk = 'M'
3. ✅ Pagination works correctly
4. ✅ All filters work as expected
5. ✅ Account names are included (no N+1 queries)
6. ✅ Supplier/Customer names are included
7. ✅ Status names and icons match PHP version
8. ✅ Response format matches specification
9. ✅ Authentication required
10. ✅ Error handling works

---

## 🧪 Testing Plan

1. Test with no filters (default behavior)
2. Test with date filters
3. Test with status filter
4. Test with account type filter
5. Test pagination
6. Test search functionality
7. Test with empty results
8. Test authentication (should fail without token)

---

## ⚠️ Notes

- This is a **read-only** operation - no data modification
- Low risk - can't break existing functionality
- Good starting point to validate API setup
- Will help identify any database schema issues early

---

**Ready to proceed?** Please confirm and I'll start implementing Step 1! 🚀

