# Inflow Process Flowchart

## Status Flow
- **a** = Open (Initial state)
- **g** = Saved
- **b** = Submitted
- **c** = Voucher Issued
- **d** = On Payment
- **e** = Completed

## Transaction Types
- **C** = From Customer
- **V** = From Vendor/Supplier
- **O** = From Other

---

```mermaid
flowchart TD
    Start([Start: Create New Inflow]) --> SelectType{Select Transaction Type}
    
    SelectType -->|Customer| TypeC[C: From Customer]
    SelectType -->|Vendor| TypeV[V: From Vendor]
    SelectType -->|Other| TypeO[O: From Other]
    
    TypeC --> CreateHeader[Create tr_ncb_hd<br/>Status: 'a' Open]
    TypeV --> CreateHeader
    TypeO --> CreateHeader
    
    CreateHeader --> SelectSource[Select Source:<br/>- Cash/Bank Account<br/>- Vendor/Customer<br/>- Transaction Date<br/>- Internal Memo]
    
    SelectSource --> LoadInvoices[Load Available Invoices<br/>Based on Selected Vendor/Customer]
    
    LoadInvoices --> SelectInvoices{Select Invoices<br/>to Pay}
    
    SelectInvoices --> EnterAmounts[Enter Payment Amounts<br/>for Each Invoice]
    
    EnterAmounts --> CalculateTotal[Calculate Total Amount]
    
    CalculateTotal --> CheckTotal{Total > 0?}
    
    CheckTotal -->|No| Error1[Error: Total must be > 0]
    Error1 --> EnterAmounts
    
    CheckTotal -->|Yes| SaveAction{User Action}
    
    SaveAction -->|Save| SaveProcess[SAVE Process]
    SaveAction -->|Submit| SubmitProcess[SUBMIT Process]
    SaveAction -->|Reset| ResetProcess[RESET Process]
    
    %% SAVE Process
    SaveProcess --> SaveValidate{Status = 'a' or 'g'?}
    SaveValidate -->|No| Error2[Error: Invalid Status]
    SaveValidate -->|Yes| SaveDetails[Save Invoice Details<br/>to tr_ncb_dt]
    
    SaveDetails --> SaveHeader{Current Status?}
    SaveHeader -->|'a' Open| UpdateToSaved[Update tr_ncb_hd<br/>Status: 'a' → 'g' Saved<br/>Save: CashBank, Supplier,<br/>Total, Date, Memo]
    SaveHeader -->|'g' Saved| UpdateSaved[Update tr_ncb_hd<br/>Status: 'g' Saved<br/>Update: CashBank, Supplier,<br/>Total, Date, Memo]
    
    UpdateToSaved --> SaveSuccess[Save Success<br/>Status: 'g' Saved]
    UpdateSaved --> SaveSuccess
    SaveSuccess --> ViewPage[Return to View Page]
    
    %% RESET Process
    ResetProcess --> ResetValidate{Status = 'g'?}
    ResetValidate -->|No| Error3[Error: Can only reset<br/>when Saved]
    ResetValidate -->|Yes| DeleteDetails[Delete all tr_ncb_dt<br/>records]
    
    DeleteDetails --> ResetHeader[Update tr_ncb_hd<br/>Status: 'g' → 'a' Open<br/>Clear: Total, CashBank,<br/>Supplier, Memo]
    
    ResetHeader --> ResetSuccess[Reset Success<br/>Status: 'a' Open]
    ResetSuccess --> ViewPage
    
    %% SUBMIT Process
    SubmitProcess --> SubmitValidate{Status = 'g'?}
    SubmitValidate -->|No| Error4[Error: Must be Saved<br/>before Submit]
    SubmitValidate -->|Yes| UpdateDetails[Update Invoice Details<br/>in tr_ncb_dt]
    
    UpdateDetails --> SubmitHeader[Update tr_ncb_hd<br/>Status: 'g' → 'b' Submitted<br/>Update: Total, CashBank,<br/>Supplier, Date, Memo]
    
    SubmitHeader --> SubmitSuccess[Submit Success<br/>Status: 'b' Submitted]
    SubmitSuccess --> ViewPage
    
    %% After Submission
    ViewPage --> CheckStatus{Check Status}
    
    CheckStatus -->|'a' Open| EditMode[Edit Mode:<br/>- Can modify all fields<br/>- Can Save or Reset]
    CheckStatus -->|'g' Saved| EditMode2[Edit Mode:<br/>- Can modify all fields<br/>- Can Save, Submit, or Reset]
    CheckStatus -->|'b' Submitted| SubmittedMode[Submitted Mode:<br/>- Read-only<br/>- Can Unsubmit<br/>- Can Issue Voucher]
    CheckStatus -->|'c' Voucher Issued| VoucherMode[Voucher Issued Mode:<br/>- Read-only<br/>- Can Add Payment<br/>- Can Reopen]
    CheckStatus -->|'d' On Payment| PaymentMode[Payment Mode:<br/>- Can Add Payment<br/>- Can Post Payment<br/>- Can Delete Payment]
    CheckStatus -->|'e' Completed| CompletedMode[Completed Mode:<br/>- Read-only<br/>- Final State]
    
    EditMode --> SaveAction
    EditMode2 --> SaveAction
    
    %% Unsubmit Process
    SubmittedMode --> UnsubmitAction{User Action}
    UnsubmitAction -->|Unsubmit| UnsubmitProcess[UNSUBMIT Process]
    UnsubmitAction -->|Issue Voucher| IssueVoucher[Issue Voucher]
    
    UnsubmitProcess --> UnsubmitValidate{Status = 'b'?}
    UnsubmitValidate -->|No| Error5[Error: Invalid Status]
    UnsubmitValidate -->|Yes| UnsubmitUpdate[Update tr_ncb_hd<br/>Status: 'b' → 'g' Saved]
    
    UnsubmitUpdate --> UnsubmitSuccess[Unsubmit Success<br/>Status: 'g' Saved]
    UnsubmitSuccess --> ViewPage
    
    %% Voucher Issuance
    IssueVoucher --> VoucherProcess[Generate Voucher Number<br/>Update tr_ncb_hd<br/>Status: 'b' → 'c' Voucher Issued]
    
    VoucherProcess --> VoucherSuccess[Voucher Issued<br/>Status: 'c' Voucher Issued]
    VoucherSuccess --> ViewPage
    
    %% Payment Process
    VoucherMode --> AddPayment[Add Payment Record<br/>to tr_ncb_payment<br/>Status: 'c' → 'd' On Payment]
    PaymentMode --> AddPayment
    
    AddPayment --> PaymentDetails[Enter Payment Details:<br/>- Payment Date<br/>- Reference Number<br/>- Payment Amount<br/>- Bank Charges<br/>- Rounding]
    
    PaymentDetails --> PostPayment{Post Payment?}
    
    PostPayment -->|Yes| PostPaymentProcess[POST PAYMENT Process]
    PostPayment -->|No| ViewPage
    PostPayment -->|Delete| DeletePayment[Delete Payment<br/>Update Status if needed]
    
    DeletePayment --> ViewPage
    
    PostPaymentProcess --> CheckFullPayment{Full Payment<br/>Completed?}
    
    CheckFullPayment -->|Yes| CompletePayment[Update tr_ncb_hd<br/>Status: 'd' → 'e' Completed<br/>Create GL Journal Entries]
    CheckFullPayment -->|No| PartialPayment[Update tr_ncb_hd<br/>Status: 'd' On Payment<br/>Create GL Journal Entries]
    
    CompletePayment --> PaymentSuccess[Payment Posted<br/>Status: 'e' Completed]
    PartialPayment --> PaymentSuccess2[Payment Posted<br/>Status: 'd' On Payment]
    
    PaymentSuccess --> ViewPage
    PaymentSuccess2 --> ViewPage
    
    %% Reopen Process
    VoucherMode --> ReopenAction{Reopen?}
    ReopenAction -->|Yes| ReopenProcess[REOPEN Process]
    
    ReopenProcess --> ReopenValidate{Status = 'c'?}
    ReopenValidate -->|No| Error6[Error: Can only reopen<br/>Voucher Issued]
    ReopenValidate -->|Yes| ReopenUpdate[Update tr_ncb_hd<br/>Status: 'c' → 'b' Submitted<br/>Delete Payment Records]
    
    ReopenUpdate --> ReopenSuccess[Reopen Success<br/>Status: 'b' Submitted]
    ReopenSuccess --> ViewPage
    
    CompletedMode --> End([End: Process Complete])
    
    style Start fill:#90EE90
    style End fill:#FFB6C1
    style SaveSuccess fill:#87CEEB
    style SubmitSuccess fill:#87CEEB
    style PaymentSuccess fill:#87CEEB
    style PaymentSuccess2 fill:#87CEEB
    style CompletePayment fill:#98FB98
    style Error1 fill:#FFB6C1
    style Error2 fill:#FFB6C1
    style Error3 fill:#FFB6C1
    style Error4 fill:#FFB6C1
    style Error5 fill:#FFB6C1
    style Error6 fill:#FFB6C1
```

## Key Processes

### 1. SAVE Process
- **Allowed Status**: 'a' (Open) or 'g' (Saved)
- **Action**: Saves invoice details and updates header
- **Status Change**: 'a' → 'g' or stays 'g'

### 2. RESET Process
- **Allowed Status**: 'g' (Saved)
- **Action**: Deletes all invoice details and resets header
- **Status Change**: 'g' → 'a'

### 3. SUBMIT Process
- **Allowed Status**: 'g' (Saved)
- **Action**: Locks the transaction for voucher issuance
- **Status Change**: 'g' → 'b'

### 4. UNSUBMIT Process
- **Allowed Status**: 'b' (Submitted)
- **Action**: Returns transaction to editable state
- **Status Change**: 'b' → 'g'

### 5. Issue Voucher
- **Allowed Status**: 'b' (Submitted)
- **Action**: Generates voucher number
- **Status Change**: 'b' → 'c'

### 6. Add Payment
- **Allowed Status**: 'c' (Voucher Issued) or 'd' (On Payment)
- **Action**: Records payment information
- **Status Change**: 'c' → 'd' (first payment)

### 7. Post Payment
- **Allowed Status**: 'd' (On Payment)
- **Action**: Creates GL journal entries
- **Status Change**: 'd' → 'e' (if full payment) or stays 'd' (if partial)

### 8. REOPEN Process
- **Allowed Status**: 'c' (Voucher Issued)
- **Action**: Returns to submitted state, deletes payments
- **Status Change**: 'c' → 'b'

## Database Tables

- **tr_ncb_hd**: Header table (stores main transaction info)
- **tr_ncb_dt**: Detail table (stores invoice payment details)
- **tr_ncb_payment**: Payment table (stores payment records)
- **tr_gl_hd/dt**: GL Journal tables (created when payment is posted)

