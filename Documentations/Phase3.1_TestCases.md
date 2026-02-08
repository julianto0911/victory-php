# Phase 3.1: Cash & Bank Inflow - Test Cases

**Version**: 1.0  
**Date**: 2025-12-26  

---

## 📋 Table of Contents

1. [Test Strategy](#test-strategy)
2. [Unit Tests](#unit-tests)
3. [Integration Tests](#integration-tests)
4. [End-to-End Tests](#end-to-end-tests)
5. [Performance Tests](#performance-tests)
6. [Security Tests](#security-tests)

---

## 🧪 Test Strategy

### Test Levels
1. **Unit Tests**: Individual functions and methods
2. **Integration Tests**: API endpoints and database interactions
3. **End-to-End Tests**: Complete user workflows
4. **Performance Tests**: Load and stress testing
5. **Security Tests**: Authentication and authorization

### Test Coverage Target
- Code Coverage: ≥ 80%
- Critical Paths: 100%
- Business Logic: 100%

---

## 🔬 Unit Tests

### Repository Layer Tests

#### Test: Create Transaction Header
```go
Test: CreateInflowTransactionHeader
Given: Valid transaction data
When: Create header is called
Then: 
  - Header is created with status 'a'
  - Transaction ID is auto-generated
  - Input date is set to current time
  - Input by is set to current user
```

#### Test: Update Transaction Header
```go
Test: UpdateInflowTransactionHeader
Given: Existing draft transaction
When: Update header is called
Then:
  - Header fields are updated
  - Last update date is set
  - Status remains unchanged if valid
```

#### Test: Delete Transaction Header
```go
Test: DeleteInflowTransactionHeader
Given: Draft transaction with no details
When: Delete header is called
Then:
  - Header is deleted
  - Related details are deleted (cascade)
```

#### Test: Add Transaction Details
```go
Test: AddInflowTransactionDetails
Given: Draft transaction
When: Add details is called
Then:
  - Details are inserted
  - Header total is updated
  - Status changes to 'g' if first detail
```

#### Test: Calculate Transaction Total
```go
Test: CalculateTransactionTotal
Given: Multiple detail items
When: Calculate total is called
Then:
  - Total equals sum of all detail amounts
  - Returns correct decimal precision
```

### Use Case Layer Tests

#### Test: Validate Transaction Creation
```go
Test: ValidateTransactionCreation
Given: Transaction creation request
When: Validate is called
Then:
  - Date is not in future
  - Account exists and is active
  - Supplier exists (if type C or V)
  - Type is valid (C, V, or O)
```

#### Test: Validate Status Transition
```go
Test: ValidateStatusTransition
Given: Current status and target status
When: Validate transition is called
Then:
  - Valid transitions are allowed
  - Invalid transitions are rejected
  - Appropriate error message is returned
```

#### Test: Generate Journal Entries
```go
Test: GenerateJournalEntries
Given: Posted transaction with payments
When: Generate journal is called
Then:
  - Journal header is created
  - Debit entries equal credit entries
  - Correct COA codes are used
  - Project allocation is correct
```

#### Test: Calculate Payment Split
```go
Test: CalculatePaymentSplit
Given: Transaction with multiple items and payment
When: Calculate split is called
Then:
  - Split is proportional to item amounts
  - Total split equals payment amount
  - Bank fee and rounding are handled
```

---

## 🔗 Integration Tests

### API Endpoint Tests

#### Test: List Inflow Transactions
```http
GET /api/v1/finance/cashbank/inflow?page=1&limit=20
Headers: Authorization: Bearer <token>

Expected:
- Status: 200
- Response contains pagination data
- Items are filtered correctly
- Items are sorted by date (descending)
```

#### Test: Create Transaction
```http
POST /api/v1/finance/cashbank/inflow
Headers: Authorization: Bearer <token>
Body: {
  "date": "2025-12-26",
  "cashbank": "bank",
  "account_id": 1,
  "type": "C",
  "supplier_id": 10
}

Expected:
- Status: 201
- Transaction ID is returned
- Status is 'a' (Draft)
- Transaction exists in database
```

#### Test: Update Transaction
```http
PUT /api/v1/finance/cashbank/inflow/VUK/NCB/2025/00001
Headers: Authorization: Bearer <token>
Body: {
  "description": "Updated description"
}

Expected:
- Status: 200
- Description is updated
- Last update date is set
- Only draft/in-progress can be updated
```

#### Test: Delete Transaction
```http
DELETE /api/v1/finance/cashbank/inflow/VUK/NCB/2025/00001
Headers: Authorization: Bearer <token>

Expected:
- Status: 200
- Transaction is deleted
- Related details are deleted
- Cannot delete if posted
```

#### Test: Add Details
```http
POST /api/v1/finance/cashbank/inflow/VUK/NCB/2025/00001/details
Headers: Authorization: Bearer <token>
Body: {
  "details": [
    {
      "type": "C",
      "reference_id": "INV-001",
      "coa_code": "1101.001",
      "amount": 5000000.00
    }
  ]
}

Expected:
- Status: 200
- Details are added
- Header total is updated
- Status changes to 'g'
```

#### Test: Add Payment
```http
POST /api/v1/finance/cashbank/inflow/VUK/NCB/2025/00001/payments
Headers: Authorization: Bearer <token>
Body: {
  "payment_date": "2025-12-26",
  "amount": 5000000.00,
  "bank_fee": 5000.00
}

Expected:
- Status: 200
- Payment is added
- Transaction status changes to 'd'
- Payment amount is validated
```

#### Test: Post Payment
```http
POST /api/v1/finance/cashbank/inflow/VUK/NCB/2025/00001/post
Headers: Authorization: Bearer <token>
Body: {
  "payment_ids": [1]
}

Expected:
- Status: 200
- Transaction status changes to 'e'
- Journal entries are created
- Invoice/bill status is updated
- Payment status changes to 'e'
```

#### Test: Void Transaction
```http
POST /api/v1/finance/cashbank/inflow/VUK/NCB/2025/00001/void
Headers: Authorization: Bearer <token>
Body: {
  "reason": "Cancelled"
}

Expected:
- Status: 200
- Transaction status changes to 'b'
- Journal entries are reversed
- Invoice/bill status is updated
```

#### Test: Get Outstanding Invoices
```http
GET /api/v1/finance/cashbank/inflow/outstanding?type=C
Headers: Authorization: Bearer <token>

Expected:
- Status: 200
- Returns only outstanding invoices
- Outstanding amount is calculated correctly
- Filtered by project if specified
```

### Database Integration Tests

#### Test: Transaction Consistency
```go
Test: TransactionConsistency
Given: Create transaction with details
When: Transaction is rolled back
Then:
  - Header is not created
  - Details are not created
  - Database state is unchanged
```

#### Test: Cascade Delete
```go
Test: CascadeDelete
Given: Transaction with details and payments
When: Delete transaction
Then:
  - Header is deleted
  - Details are deleted
  - Payments are deleted
  - Journal entries remain (if posted)
```

---

## 🎯 End-to-End Tests

### Test Scenario 1: Complete Customer Invoice Payment Flow

**Steps:**
1. User creates new inflow transaction (type: Customer Invoice)
2. System creates header with status 'a'
3. User selects outstanding customer invoices
4. User sets payment amounts for each invoice
5. System saves details, status changes to 'g'
6. User completes transaction, status changes to 'c'
7. User adds payment
8. System adds payment, status changes to 'd'
9. User posts payment
10. System generates journal entries, status changes to 'e'
11. System updates invoice status

**Expected Result:**
- All steps complete successfully
- Status transitions are correct
- Journal entries are balanced
- Invoice status is updated

### Test Scenario 2: Vendor Invoice with Split Payment

**Steps:**
1. User creates vendor invoice transaction
2. User adds multiple bills
3. User completes transaction
4. User adds first payment (partial)
5. User adds second payment (remaining)
6. User posts both payments
7. System generates journal entries for each payment

**Expected Result:**
- Split payments are handled correctly
- Journal entries are created for each payment
- Bill status is updated correctly

### Test Scenario 3: Other Income Transaction

**Steps:**
1. User creates other income transaction
2. User manually enters income details
3. User sets COA and project
4. User completes transaction
5. User adds payment
6. User posts payment

**Expected Result:**
- Other income is recorded correctly
- Journal entries use correct COA
- Project allocation is correct

### Test Scenario 4: Transaction Reopen

**Steps:**
1. User creates and completes transaction
2. User adds payment
3. User reopens transaction
4. User modifies details
5. User completes again
6. User posts payment

**Expected Result:**
- Reopen is allowed for status 'c' or 'd'
- Details can be modified
- Payment remains if not posted
- Cannot reopen if payment is posted

### Test Scenario 5: Transaction Void

**Steps:**
1. User creates and posts transaction
2. User voids transaction
3. System reverses journal entries
4. System updates invoice/bill status

**Expected Result:**
- Void is only allowed for posted transactions
- Journal entries are reversed
- Invoice/bill status is updated
- Transaction status changes to 'b'

---

## ⚡ Performance Tests

### Test: List Performance
```go
Test: ListPerformance
Given: 10,000 transactions in database
When: List endpoint is called with pagination
Then:
  - Response time < 500ms
  - Memory usage < 100MB
  - Database queries are optimized
```

### Test: Create Performance
```go
Test: CreatePerformance
Given: Valid transaction data
When: Create endpoint is called
Then:
  - Response time < 200ms
  - Database insert is atomic
  - No N+1 query problems
```

### Test: Post Performance
```go
Test: PostPerformance
Given: Transaction with 10 details and 5 payments
When: Post endpoint is called
Then:
  - Response time < 1 second
  - All journal entries are created
  - Transaction is atomic
```

### Test: Concurrent Access
```go
Test: ConcurrentAccess
Given: Same transaction accessed by multiple users
When: Concurrent updates are attempted
Then:
  - Only one update succeeds
  - Others receive appropriate error
  - No data corruption
```

---

## 🔒 Security Tests

### Test: Authentication
```go
Test: AuthenticationRequired
Given: API endpoint without token
When: Request is made
Then:
  - Status: 401 Unauthorized
  - Error message indicates authentication required
```

### Test: Authorization
```go
Test: AuthorizationCheck
Given: User without finance access
When: Create transaction is attempted
Then:
  - Status: 403 Forbidden
  - Error message indicates insufficient permissions
```

### Test: Input Validation
```go
Test: InputValidation
Given: Invalid input data
When: Request is made
Then:
  - Status: 400 Bad Request
  - Error details indicate validation failures
  - No data is persisted
```

### Test: SQL Injection Prevention
```go
Test: SQLInjectionPrevention
Given: Malicious input with SQL code
When: Request is made
Then:
  - SQL code is escaped
  - No SQL injection occurs
  - Error is handled gracefully
```

### Test: XSS Prevention
```go
Test: XSSPrevention
Given: Input with JavaScript code
When: Data is stored and retrieved
Then:
  - JavaScript code is escaped
  - No XSS attack occurs
  - Data is sanitized
```

---

## 📊 Test Data Requirements

### Test Data Sets

1. **Minimal Data Set**
   - 1 transaction
   - 1 detail item
   - 1 payment

2. **Standard Data Set**
   - 100 transactions
   - Multiple detail items per transaction
   - Multiple payments per transaction

3. **Large Data Set**
   - 10,000 transactions
   - Various statuses
   - Various types

### Test Accounts

- Admin user (full access)
- Finance user (create, edit, post)
- Finance viewer (read only)
- Regular user (no access)

### Test Transactions

- Customer invoice transactions
- Vendor invoice transactions
- Other income transactions
- Posted transactions
- Voided transactions
- Transactions in various statuses

---

## ✅ Test Checklist

### Pre-Migration
- [ ] All unit tests pass
- [ ] All integration tests pass
- [ ] Code coverage ≥ 80%
- [ ] Performance benchmarks met
- [ ] Security tests pass

### Post-Migration
- [ ] End-to-end tests pass
- [ ] User acceptance testing complete
- [ ] Production data migration tested
- [ ] Rollback procedure tested
- [ ] Documentation updated

---

## 🐛 Known Issues & Edge Cases

### Edge Cases to Test

1. **Zero Amount Transaction**
   - Should transaction with zero amount be allowed?
   - How is it handled in journal entries?

2. **Negative Amounts**
   - Should negative amounts be allowed?
   - How are they handled?

3. **Future Dates**
   - Should future transaction dates be allowed?
   - How are they validated?

4. **Currency Precision**
   - How are rounding errors handled?
   - What precision is maintained?

5. **Concurrent Modifications**
   - What happens when two users edit same transaction?
   - How is conflict resolved?

---

**End of Test Cases Document**

