# Phase 3.1: Cash & Bank Inflow - API Design Document

**Version**: 1.0  
**Date**: 2025-12-26  
**Base URL**: `/api/v1/finance/cashbank/inflow`

---

## 📋 Table of Contents

1. [API Overview](#api-overview)
2. [Authentication](#authentication)
3. [Endpoints](#endpoints)
4. [Data Transfer Objects](#data-transfer-objects)
5. [Error Handling](#error-handling)
6. [Response Codes](#response-codes)

---

## 🔐 API Overview

### Base Information
- **Base Path**: `/api/v1/finance/cashbank/inflow`
- **Protocol**: HTTP/HTTPS
- **Content-Type**: `application/json`
- **Authentication**: Bearer Token (JWT)

### API Versioning
- Current Version: `v1`
- Version included in URL path
- Backward compatibility maintained

---

## 🔑 Authentication

All endpoints require authentication via Bearer token in the Authorization header:

```
Authorization: Bearer <token>
```

Token is obtained from the authentication service and should be included in all requests.

---

## 📡 Endpoints

### 1. List Inflow Transactions

**GET** `/api/v1/finance/cashbank/inflow`

List all inflow transactions with pagination and filtering.

#### Query Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `page` | integer | No | Page number (default: 1) |
| `limit` | integer | No | Items per page (default: 20, max: 100) |
| `status` | string | No | Filter by status: `a`, `g`, `c`, `d`, `e`, `b` |
| `date_from` | date | No | Start date (YYYY-MM-DD) |
| `date_to` | date | No | End date (YYYY-MM-DD) |
| `cashbank` | string | No | Filter by account type: `cash`, `bank` |
| `account_id` | integer | No | Filter by account ID |
| `type` | string | No | Filter by transaction type: `C`, `V`, `O` |
| `search` | string | No | Search by transaction ID or description |

#### Response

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
        "type": "C",
        "type_name": "Customer Invoice",
        "supplier_id": 10,
        "supplier_name": "PT Customer ABC",
        "total": 5000000.00,
        "description": "Payment for Invoice INV-001",
        "internal_memo": "Urgent payment",
        "status": "c",
        "status_name": "Completed",
        "voucher": "VCH-2025-001",
        "input_by": "user001",
        "input_date": "2025-12-26T10:00:00Z",
        "post_by": null,
        "post_date": null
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

### 2. Get Inflow Transaction Detail

**GET** `/api/v1/finance/cashbank/inflow/:id`

Get detailed information about a specific inflow transaction.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID (e.g., "VUK/NCB/2025/00001") |

#### Response

```json
{
  "success": true,
  "data": {
    "header": {
      "id": "VUK/NCB/2025/00001",
      "date": "2025-12-26",
      "cashbank": "bank",
      "account_id": 1,
      "account_name": "Bank BCA - 1234567890",
      "type": "C",
      "type_name": "Customer Invoice",
      "supplier_id": 10,
      "supplier_name": "PT Customer ABC",
      "total": 5000000.00,
      "description": "Payment for Invoice INV-001",
      "internal_memo": "Urgent payment",
      "status": "c",
      "status_name": "Completed",
      "voucher": "VCH-2025-001",
      "input_by": "user001",
      "input_date": "2025-12-26T10:00:00Z",
      "post_by": null,
      "post_date": null
    },
    "details": [
      {
        "id": 1,
        "transaction_id": "VUK/NCB/2025/00001",
        "type": "C",
        "reference_id": "INV-001",
        "reference_date": "2025-12-20",
        "coa_code": "1101.001",
        "coa_name": "Accounts Receivable - Customer ABC",
        "project_id": 5,
        "project_name": "Project XYZ",
        "amount": 5000000.00,
        "invoice_date": "2025-12-20"
      }
    ],
    "payments": [
      {
        "id": 1,
        "transaction_id": "VUK/NCB/2025/00001",
        "payment_date": "2025-12-26",
        "amount": 5000000.00,
        "bank_fee": 5000.00,
        "rounding": 0.00,
        "source_coa": "1101.001",
        "voucher": "VCH-2025-001",
        "proof_image": "/uploads/payment/proof_001.jpg",
        "status": "a",
        "status_name": "Draft",
        "input_by": "user001",
        "input_date": "2025-12-26T14:00:00Z"
      }
    ]
  },
  "message": "Success"
}
```

---

### 3. Create Inflow Transaction

**POST** `/api/v1/finance/cashbank/inflow`

Create a new inflow transaction header.

#### Request Body

```json
{
  "date": "2025-12-26",
  "cashbank": "bank",
  "account_id": 1,
  "type": "C",
  "supplier_id": 10,
  "description": "Payment for Invoice INV-001",
  "internal_memo": "Urgent payment"
}
```

#### Request Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `date` | date | Yes | Transaction date (YYYY-MM-DD) |
| `cashbank` | string | Yes | Account type: `cash` or `bank` |
| `account_id` | integer | Yes | Account ID (ms_kas.IdMsKas or ms_bank.IdMsBank) |
| `type` | string | Yes | Transaction type: `C` (Customer), `V` (Vendor), `O` (Other) |
| `supplier_id` | integer | Conditional | Required for type `C` or `V` |
| `description` | string | No | Transaction description |
| `internal_memo` | string | No | Internal memo |

#### Response

```json
{
  "success": true,
  "data": {
    "id": "VUK/NCB/2025/00001",
    "status": "a",
    "status_name": "Draft"
  },
  "message": "Transaction created successfully"
}
```

---

### 4. Update Inflow Transaction

**PUT** `/api/v1/finance/cashbank/inflow/:id`

Update an existing inflow transaction header.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Request Body

```json
{
  "date": "2025-12-27",
  "cashbank": "bank",
  "account_id": 2,
  "supplier_id": 11,
  "description": "Updated description",
  "internal_memo": "Updated memo"
}
```

#### Validation Rules

- Can only update if status is `a` (Draft) or `g` (In Progress)
- Cannot change `type` after creation
- Cannot update if status is `e` (Posted) or `b` (Voided)

#### Response

```json
{
  "success": true,
  "data": {
    "id": "VUK/NCB/2025/00001",
    "status": "g"
  },
  "message": "Transaction updated successfully"
}
```

---

### 5. Delete Inflow Transaction

**DELETE** `/api/v1/finance/cashbank/inflow/:id`

Delete an inflow transaction.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Validation Rules

- Can only delete if status is `a` (Draft), `g` (In Progress), or `c` (Completed)
- Cannot delete if status is `d` (Payment Added) with posted payments
- Cannot delete if status is `e` (Posted) or `b` (Voided)

#### Response

```json
{
  "success": true,
  "message": "Transaction deleted successfully"
}
```

---

### 6. Add Transaction Details

**POST** `/api/v1/finance/cashbank/inflow/:id/details`

Add detail items to a transaction.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Request Body

```json
{
  "details": [
    {
      "type": "C",
      "reference_id": "INV-001",
      "coa_code": "1101.001",
      "project_id": 5,
      "amount": 3000000.00,
      "invoice_date": "2025-12-20"
    },
    {
      "type": "C",
      "reference_id": "INV-002",
      "coa_code": "1101.002",
      "project_id": 6,
      "amount": 2000000.00,
      "invoice_date": "2025-12-21"
    }
  ]
}
```

#### Request Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `details` | array | Yes | Array of detail items |
| `details[].type` | string | Yes | `C`, `V`, or `O` |
| `details[].reference_id` | string | Conditional | Required for `C` or `V` |
| `details[].coa_code` | string | Yes | Chart of accounts code |
| `details[].project_id` | integer | No | Project ID |
| `details[].amount` | decimal | Yes | Amount |
| `details[].invoice_date` | date | Conditional | Required for `C` or `V` |

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "total": 5000000.00,
    "status": "g",
    "status_name": "In Progress",
    "details_added": 2
  },
  "message": "Details added successfully"
}
```

---

### 7. Update Transaction Details

**PUT** `/api/v1/finance/cashbank/inflow/:id/details`

Update detail items of a transaction.

#### Request Body

```json
{
  "details": [
    {
      "id": 1,
      "amount": 3500000.00
    },
    {
      "id": 2,
      "amount": 1500000.00
    }
  ]
}
```

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "total": 5000000.00,
    "status": "g"
  },
  "message": "Details updated successfully"
}
```

---

### 8. Delete Transaction Detail

**DELETE** `/api/v1/finance/cashbank/inflow/:id/details/:detail_id`

Delete a specific detail item.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |
| `detail_id` | integer | Yes | Detail ID |

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "total": 3000000.00,
    "status": "g"
  },
  "message": "Detail deleted successfully"
}
```

---

### 9. Complete Transaction

**POST** `/api/v1/finance/cashbank/inflow/:id/complete`

Mark transaction as completed (ready for payment).

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Validation Rules

- Must have at least one detail item
- Total detail amounts must match header total
- Status must be `g` (In Progress)

#### Response

```json
{
  "success": true,
  "data": {
    "id": "VUK/NCB/2025/00001",
    "status": "c",
    "status_name": "Completed",
    "total": 5000000.00
  },
  "message": "Transaction completed successfully"
}
```

---

### 10. Add Payment

**POST** `/api/v1/finance/cashbank/inflow/:id/payments`

Add a payment to a transaction.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Request Body

```json
{
  "payment_date": "2025-12-26",
  "amount": 5000000.00,
  "bank_fee": 5000.00,
  "rounding": 0.00,
  "source_coa": "1101.001",
  "voucher": "VCH-2025-001",
  "proof_image": "/uploads/payment/proof_001.jpg"
}
```

#### Request Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `payment_date` | date | Yes | Payment date |
| `amount` | decimal | Yes | Payment amount |
| `bank_fee` | decimal | No | Bank fee (default: 0) |
| `rounding` | decimal | No | Rounding adjustment (default: 0) |
| `source_coa` | string | No | Source COA code |
| `voucher` | string | No | Voucher number |
| `proof_image` | string | No | Proof image path |

#### Validation Rules

- Transaction status must be `c` (Completed)
- Payment amount + bank_fee + rounding ≤ Transaction total
- Payment date ≥ Transaction date

#### Response

```json
{
  "success": true,
  "data": {
    "payment_id": 1,
    "transaction_id": "VUK/NCB/2025/00001",
    "status": "d",
    "status_name": "Payment Added",
    "total_paid": 5000000.00,
    "remaining": 0.00
  },
  "message": "Payment added successfully"
}
```

---

### 11. Update Payment

**PUT** `/api/v1/finance/cashbank/inflow/:id/payments/:payment_id`

Update an existing payment.

#### Request Body

```json
{
  "payment_date": "2025-12-27",
  "amount": 5500000.00,
  "bank_fee": 5500.00,
  "rounding": 0.00
}
```

#### Response

```json
{
  "success": true,
  "data": {
    "payment_id": 1,
    "total_paid": 5500000.00
  },
  "message": "Payment updated successfully"
}
```

---

### 12. Delete Payment

**DELETE** `/api/v1/finance/cashbank/inflow/:id/payments/:payment_id`

Delete a payment.

#### Validation Rules

- Can only delete if payment status is `a` (Draft)
- Cannot delete if payment is already posted

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "status": "c",
    "total_paid": 0.00
  },
  "message": "Payment deleted successfully"
}
```

---

### 13. Post Payment

**POST** `/api/v1/finance/cashbank/inflow/:id/post`

Post a payment and generate journal entries.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Request Body

```json
{
  "payment_ids": [1, 2],
  "post_date": "2025-12-26"
}
```

#### Request Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `payment_ids` | array | No | Specific payment IDs to post (if empty, post all) |
| `post_date` | date | No | Posting date (default: today) |

#### Validation Rules

- Transaction status must be `d` (Payment Added)
- All payments must be in draft status
- Total payments must equal transaction total
- Journal entries must balance

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "status": "e",
    "status_name": "Posted",
    "journal_entries": [
      {
        "journal_id": "JRN-2025-001",
        "date": "2025-12-26"
      }
    ],
    "post_date": "2025-12-26T15:00:00Z"
  },
  "message": "Payment posted successfully"
}
```

---

### 14. Void Transaction

**POST** `/api/v1/finance/cashbank/inflow/:id/void`

Void a posted transaction.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Request Body

```json
{
  "reason": "Transaction cancelled by customer",
  "void_date": "2025-12-27"
}
```

#### Validation Rules

- Transaction status must be `e` (Posted)
- Must reverse all journal entries
- Must update invoice/bill status

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "status": "b",
    "status_name": "Voided"
  },
  "message": "Transaction voided successfully"
}
```

---

### 15. Reopen Transaction

**POST** `/api/v1/finance/cashbank/inflow/:id/reopen`

Reopen a completed or payment-added transaction for editing.

#### Path Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | string | Yes | Transaction ID |

#### Validation Rules

- Status must be `c` (Completed) or `d` (Payment Added)
- Cannot reopen if any payments are posted
- Status changes to `g` (In Progress)

#### Response

```json
{
  "success": true,
  "data": {
    "transaction_id": "VUK/NCB/2025/00001",
    "status": "g",
    "status_name": "In Progress"
  },
  "message": "Transaction reopened successfully"
}
```

---

### 16. Get Outstanding Invoices/Bills

**GET** `/api/v1/finance/cashbank/inflow/outstanding`

Get list of outstanding invoices or bills for selection.

#### Query Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `type` | string | Yes | `C` (Customer Invoice) or `V` (Vendor Bill) |
| `project_id` | integer | No | Filter by project |
| `supplier_id` | integer | No | Filter by supplier/customer |
| `date_from` | date | No | Start date |
| `date_to` | date | No | End date |

#### Response

```json
{
  "success": true,
  "data": {
    "items": [
      {
        "id": "INV-001",
        "date": "2025-12-20",
        "supplier_id": 10,
        "supplier_name": "PT Customer ABC",
        "project_id": 5,
        "project_name": "Project XYZ",
        "total": 5000000.00,
        "paid": 0.00,
        "outstanding": 5000000.00,
        "due_date": "2025-12-30",
        "coa_code": "1101.001",
        "coa_name": "Accounts Receivable - Customer ABC"
      }
    ],
    "total_outstanding": 15000000.00
  },
  "message": "Success"
}
```

---

## 📦 Data Transfer Objects

### Common DTOs

#### InflowTransactionHeader
```go
type InflowTransactionHeader struct {
    ID            string    `json:"id"`
    Date          time.Time `json:"date"`
    CashBank      string    `json:"cashbank"`      // "cash" or "bank"
    AccountID     int       `json:"account_id"`
    AccountName   string    `json:"account_name"`
    Type          string    `json:"type"`          // "C", "V", "O"
    TypeName      string    `json:"type_name"`
    SupplierID    int       `json:"supplier_id"`
    SupplierName  string    `json:"supplier_name"`
    Total         float64   `json:"total"`
    Description   string    `json:"description"`
    InternalMemo  string    `json:"internal_memo"`
    Status        string    `json:"status"`        // "a", "g", "c", "d", "e", "b"
    StatusName    string    `json:"status_name"`
    Voucher       string    `json:"voucher"`
    InputBy       string    `json:"input_by"`
    InputDate     time.Time `json:"input_date"`
    PostBy        *string   `json:"post_by"`
    PostDate      *time.Time `json:"post_date"`
}
```

#### InflowTransactionDetail
```go
type InflowTransactionDetail struct {
    ID            int       `json:"id"`
    TransactionID string   `json:"transaction_id"`
    Type          string   `json:"type"`
    ReferenceID   string   `json:"reference_id"`
    ReferenceDate time.Time `json:"reference_date"`
    COACode       string   `json:"coa_code"`
    COAName       string   `json:"coa_name"`
    ProjectID     *int     `json:"project_id"`
    ProjectName   string   `json:"project_name"`
    Amount        float64  `json:"amount"`
    InvoiceDate   time.Time `json:"invoice_date"`
}
```

#### InflowPayment
```go
type InflowPayment struct {
    ID            int        `json:"id"`
    TransactionID string     `json:"transaction_id"`
    PaymentDate   time.Time  `json:"payment_date"`
    Amount        float64    `json:"amount"`
    BankFee       float64    `json:"bank_fee"`
    Rounding      float64    `json:"rounding"`
    SourceCOA     string     `json:"source_coa"`
    Voucher       string     `json:"voucher"`
    ProofImage    string     `json:"proof_image"`
    Status        string     `json:"status"`        // "a", "e"
    StatusName    string     `json:"status_name"`
    InputBy       string     `json:"input_by"`
    InputDate     time.Time  `json:"input_date"`
    PostBy        *string    `json:"post_by"`
    PostDate      *time.Time `json:"post_date"`
}
```

---

## ⚠️ Error Handling

### Error Response Format

```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Invalid request data",
    "details": [
      {
        "field": "amount",
        "message": "Amount must be greater than 0"
      }
    ]
  }
}
```

### Error Codes

| Code | HTTP Status | Description |
|------|-------------|-------------|
| `VALIDATION_ERROR` | 400 | Request validation failed |
| `NOT_FOUND` | 404 | Resource not found |
| `UNAUTHORIZED` | 401 | Authentication required |
| `FORBIDDEN` | 403 | Insufficient permissions |
| `INVALID_STATUS` | 400 | Invalid status transition |
| `BUSINESS_RULE_VIOLATION` | 400 | Business rule violation |
| `INTERNAL_ERROR` | 500 | Internal server error |

---

## 📊 Response Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 500 | Internal Server Error |

---

**End of API Design Document**

