# Preliminaries Events Documentation

## Overview
This document provides a comprehensive list of all events in the Preliminaries (PPO - Prelim Purchase Order) module, including detailed request/response payloads and database tables affected by each event.

**Module Path:** `Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/`

**Main Tables Involved:**
- `tr_prelim` - Main preliminary transaction header (by date)
- `tr_prelim_1` - Preliminary transaction details (line items)
- `tr_prelim_request_dt` - Preliminary request items/details
- `tr_prelim_request_hd` - Preliminary request header (topup/reimburse)
- `tr_prelim_payment` - Payment records for topup
- `tr_task_hd` - Task management 
- `tr_finance_invtagihan` - Finance invoice/billing
- `tr_project` - Project master data
- `tr_project_setting` - Project settings including Telegram notifications

---

## 1. Calendar/Date Management Events

### 1.1 Add New Date Event
**Description:** Adds a new date to the daily preliminary transaction list.

**Endpoint:** `Save_AddTgl.php`

**Request Payload:**
```javascript
{
    IdProject_FormAddTanggal: <number>,    // Project ID
    TglDoc_FormAdd: <string>               // Document date (DD/MM/YYYY format)
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> [Date] berhasil ditambahkan pada daily list",
    html: "<html>...</html>"               // Updated view
}

// Failure Cases
{
    status: "gagal",
    pesan: "Tanggal yang dipilih sudah ada pada list !"
}
// OR
{
    status: "gagal",
    pesan: "Maximal Penambahan tanggal adalah [Date] !"
}
// OR
{
    status: "gagal",
    pesan: "Tanggal yang dipilih terlalu lama, Maximal 1 tahun terakhir"
}
```

**Database Operations:**
1. **Check:** Query `tr_prelim` to verify date doesn't already exist
2. **INSERT:** `tr_prelim` table
   ```sql
   INSERT INTO tr_prelim
   (TglDoc, IdProject, StatusTrPrelim, InputBy, InputDate)
   VALUES ([Date], [ProjectID], 'a', [UserID], now())
   ```

**Status Codes:**
- `'a'` - Active/Draft

**Business Rules:**
- Date must not be more than 365 days old
- Date must not be in the future
- Date must be unique per project
- On failure, cleanup deletion is performed

---

### 1.2 Submit Calendar/Date Event
**Description:** Submits a date's preliminary transactions for PM approval.

**Endpoint:** `Save_SubmitKalender.php`

**Request Payload:**
```javascript
{
    IdProject_FormSubmitKalender: <number>,      // Project ID
    IdTaskHdInduk_FormSubmitKalender: <number>,  // Parent Task ID
    TglDoc_FormSubmitKalender: <string>,         // Document date
    IdPrelimTgl_FormSubmitKalender: <number>,    // Preliminary date ID
    CheckDulu_FormSubmitKalender: <boolean>      // Validation flag
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Data berhasil disubmit, Silahkan tunggu PM menyetujui",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Status tidak sesuai"
}
```

**Database Operations:**
1. **Check:** Verify `tr_prelim.StatusTrPrelim = 'a'`
2. **Calculate:** Sum of `tr_prelim_request_dt.JumlahKeluar` for the date
3. **Get:** Next Task ID from `tr_task_hd`
4. **UPDATE:** `tr_prelim` table
   ```sql
   UPDATE tr_prelim
   SET StatusTrPrelim = 'b',
       IdTaskHd = [MaxTaskKalender],
       SubmitBy = [UserID],
       SubmitDate = now(),
       TotalPengeluaran = [JumlahKeluar_Kalender]
   WHERE IdPrelimTgl = [ID] AND StatusTrPrelim = 'a'
   ```
5. **INSERT:** `tr_task_hd` - Create task for PM approval
   ```sql
   INSERT INTO tr_task_hd
   (IdTaskHd, IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, 
    NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, 
    IdJabatan_Tujuan, InputBy, InputDate)
   VALUES ([MaxTask], [MyDivision], 6, [ProjectID], 'PPO', 
           [IdPrelimTgl], 'Silahkan setujui/tolak pengeluaran...', 
           'a', [MyJobLevel], 2, [UserID], now())
   ```

**Status Transition:**
- `tr_prelim`: `'a'` → `'b'` (Draft → Submitted to PM)
- `tr_task_hd`: New task with `'a'` (Active)

**Affected Modules:**
- Task Management (PM receives approval task)
- Telegram Notification (if enabled)

---

### 1.3 Delete Calendar/Date Event
**Description:** Deletes a preliminary date entry.

**Endpoint:** `Save_DelKalender.php`

**Request Payload:**
```javascript
{
    IdProject_FormDelKalender: <number>,      // Project ID
    IdPrelimTgl_FormDelKalender: <number>     // Preliminary date ID to delete
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Data berhasil dihapus",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Status tidak sesuai / Data sudah digunakan"
}
```

**Database Operations:**
1. **Check:** Verify `tr_prelim.StatusTrPrelim = 'a'` (only draft can be deleted)
2. **DELETE:** `tr_prelim` table
   ```sql
   DELETE FROM tr_prelim
   WHERE IdPrelimTgl = [ID] 
     AND IdProject = [ProjectID]
     AND StatusTrPrelim = 'a'
   ```

**Business Rules:**
- Can only delete dates in draft status ('a')
- Cannot delete if transactions are already submitted or approved

---

## 2. Task Management Events

### 2.1 Add Task Event
**Description:** Creates a manual task and sends it to another division.

**Endpoint:** `Task/Save_AddTask.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormAddTask: <number>,     // Project ID
    IdDivTujuan_FormAddTask: <number>,          // Target division ID
    KetTask_FormAddTask: <string>,              // Task description
    IdDivPengirim_FormAddTask: <number>,        // Sender division ID
    IdJabatanTujuan: <number>                   // Target job position ID
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Task berhasil dikirim ke [DivisionName]",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Data tidak lengkap / terjadi kesalahan"
}
```

**Database Operations:**
1. **Generate:** Auto-number for task document (VUK/PTU/YY/MM/####)
2. **INSERT:** `tr_task_hd` table
   ```sql
   INSERT INTO tr_task_hd
   (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi,
    KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, 
    InputBy, InputDate, ManualTask)
   VALUES ([SenderDiv], [TargetDiv], [ProjectID], 'PPO', [TaskNo],
           [Description], 'a', [SenderJob], [TargetJob], 
           [UserID], now(), 'y')
   ```

**Status Codes:**
- `'a'` - Active task
- ManualTask = `'y'` - Indicates manually created task

**Integration:**
- Telegram notification sent if enabled
- Task appears in target division's task list

---

### 2.2 Delete Task Event
**Description:** Deletes a manual task. Only draft manual tasks can be deleted.

**Endpoint:** `Task/Save_DelTask.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormDelTask: <number>,     // Project ID
    IdTaskHd_FormDelTask: <number>              // Task ID to delete
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Task berhasil dihapus",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Task tidak dapat dihapus (Status/Permission issue)"
}
```

**Database Operations:**
1. **Check:** Verify task is manual and in draft status
2. **DELETE:** `tr_task_hd` table
   ```sql
   DELETE FROM tr_task_hd
   WHERE IdTaskHd = [TaskID]
     AND StatusTaskHd = 'a'
     AND ManualTask = 'y'
     AND InputBy = [UserID]
   ```

**Business Rules:**
- Can only delete manual tasks (ManualTask = 'y')
- Can only delete tasks in draft status ('a')
- User must be the task creator

---

### 2.3 Reject Task Manually Event
**Description:** Manually rejects/closes a task.

**Endpoint:** `Task/Save_RejectManualTask.php`

**Request Payload:**
```javascript
{
    IdTaskHd_FormRejectManual: <number>,        // Task ID
    AlasanReject_FormRejectManual: <string>     // Rejection reason
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Task berhasil ditolak/ditutup",
    html: "<html>...</html>"
}
```

**Database Operations:**
1. **UPDATE:** `tr_task_hd` table
   ```sql
   UPDATE tr_task_hd
   SET StatusTaskHd = 'c',
       RejectBy = [UserID],
       RejectDate = now(),
       AlasanReject = [Reason]
   WHERE IdTaskHd = [TaskID]
   ```

**Status Codes:**
- `'c'` - Closed/Rejected

---

## 3. Finance/Payment Events

### 3.1 Add Payment (Top Up) Event
**Description:** Adds payment/topup record for preliminaries cash fund.

**Endpoint:** `Finance/Save_AddPay.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormAddPay: <number>,      // Project ID
    IdTaskHd_FormAddPay: <number>,              // Task ID
    NoTransaksi_FormAddPay: <string>,           // Transaction number
    TypePayment: <string>,                      // Payment type
    JumlahTopup: <number>,                      // Topup amount
    IdSumberDana: <number>,                     // Fund source ID
    IdSumberDanaDetail: <number>                // Fund source detail ID
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Pembayaran [NoTransaksi] berhasil disimpan",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Data tidak lengkap atau terjadi duplikasi"
}
```

**Database Operations:**
1. **Check:** Verify no duplicate in `tr_prelim_payment`
2. **INSERT:** `tr_prelim_payment` table
   ```sql
   INSERT INTO tr_prelim_payment
   (IdPrelimHd, TglPrelimPay, DppTagihan, TagihanPpn, TagihanPph,
    TotalPotonganCn, TotalTagihan, StatusPrelimPay, KetPrelimPay,
    SisaTagihan, IdTaskHd, TipePembayaran, InputBy, InputDate,
    IdProject, IdSumberDana, IdSumberDanaDetail)
   VALUES ([TransNo], [Today], [Amount], 0, 0, 0, [Amount], 'a',
           'TopUp', [Amount], [TaskID], [PayType], [UserID], now(),
           [ProjectID], [SourceID], [SourceDetailID])
   ```
3. **UPDATE:** `tr_task_hd` table
   ```sql
   UPDATE tr_task_hd
   SET StatusTaskHd = 'b',
       ProsesBy = [UserID],
       ProsesDate = now()
   WHERE StatusTaskHd = 'a' AND IdTaskHd = [TaskID]
   ```
4. **INSERT:** `tr_finance_invtagihan` table
   ```sql
   INSERT INTO tr_finance_invtagihan
   (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv,
    StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier,
    IdProject, TypeTransaksiFinInvTag)
   VALUES ([TransNo], 'PPO', [Today], [Today], [Today], [Amount],
           'a', [UserID], now(), [TaskID], [Supplier], 
           [ProjectID], 'PPO')
   ```

**Status Codes:**
- `tr_prelim_payment.StatusPrelimPay`: `'a'` - Draft
- `tr_task_hd.StatusTaskHd`: `'a'` → `'b'` (Active → In Process)
- `tr_finance_invtagihan.StatusFinInvTag`: `'a'` - Draft

**Affected Tables:**
- `tr_prelim_payment` - Create payment record
- `tr_task_hd` - Update task status
- `tr_finance_invtagihan` - Create invoice/billing record

---

### 3.2 Post Payment Event
**Description:** Posts payment for approval (Finance user action).

**Endpoint:** `Finance/Save_PostPay.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormPostPay: <number>,     // Project ID
    IdTaskHdDefault_FormPostPay: <number>,      // Task ID
    NoTransaksi_FormPostPay: <string>,          // Transaction number
    IdPayGeneral_FormPostPay: <number>,         // Payment ID
    TotalTagihan_FormPostPay: <number>,         // Total amount
    IdTaskGeneral_FormPostPay: <number>         // Task ID from form
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Pembayaran berhasil diposting",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Status tidak sesuai untuk posting"
}
```

**Database Operations:**
1. **Check:** Verify `tr_task_hd.StatusTaskHd = 'b'` and `tr_prelim_payment.StatusPrelimPay = 'a'`
2. **UPDATE:** `tr_prelim_payment` table
   ```sql
   UPDATE tr_prelim_payment
   SET StatusPrelimPay = 'b',
       PostBy = [UserID],
       PostDate = now()
   WHERE IdPrelimHd = [TransNo]
     AND IdPrelimPayment = [PaymentID]
     AND StatusPrelimPay = 'a'
   ```

**Status Transition:**
- `tr_prelim_payment.StatusPrelimPay`: `'a'` → `'b'` (Draft → Posted)

**Business Rules:**
- Task must be in process status ('b')
- Payment must be in draft status ('a')
- Task IDs must match for validation

---

### 3.3 Approve Payment Event
**Description:** Approves payment (Finance approval/Owner action).

**Endpoint:** `Finance/Save_ApprovePay.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormApprovePay: <number>,     // Project ID
    IdTaskHdDefault_FormApprovePay: <number>,      // Task ID
    NoTransaksi_FormApprovePay: <string>,          // Transaction number
    IdPayGeneral_FormApprovePay: <number>,         // Payment ID
    TotalTagihan_FormApprovePay: <number>,         // Total amount
    IdTaskGeneral_FormApprovePay: <number>,        // Task ID from form
    IdOpnameGeneral_FormApprovePay: <number>       // Opname ID (if any)
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Pembayaran berhasil disetujui",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Pembayaran tidak dapat disetujui"
}
```

**Database Operations:**
1. **Check:** Verify `tr_task_hd.StatusTaskHd = 'b'` and `tr_prelim_payment.StatusPrelimPay = 'b'`
2. **UPDATE:** `tr_prelim_payment` table
   ```sql
   UPDATE tr_prelim_payment
   SET StatusPrelimPay = 'c'
   WHERE IdPrelimHd = [TransNo]
     AND IdPrelimPayment = [PaymentID]
     AND StatusPrelimPay = 'b'
   ```
3. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = 'e',
       ApprovalDate = now(),
       ApprovalBy = [UserID]
   WHERE IdPrelimReqHd = [TransNo] 
     AND StatusPrelimReqHd = 'h'
   ```
4. **Additional Operations:**
   - Update cash balance calculations
   - Update task status to completed
   - Trigger notifications

**Status Transitions:**
- `tr_prelim_payment.StatusPrelimPay`: `'b'` → `'c'` (Posted → Approved)
- `tr_prelim_request_hd.StatusPrelimReqHd`: `'h'` → `'e'` (Submitted to PM → Approved)

**Business Impact:**
- Cash is now available for use in preliminaries
- Task is completed and closed
- Finance records are finalized

---

### 3.4 Delete Payment Event
**Description:** Deletes a payment record.

**Endpoint:** `Finance/Save_DelPay.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormDelPay: <number>,      // Project ID
    IdTaskHd_FormDelPay: <number>,              // Task ID
    NoTransaksi_FormDelPay: <string>,           // Transaction number
    IdPayGeneral_FormDelPay: <number>           // Payment ID to delete
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Pembayaran berhasil dihapus",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Pembayaran tidak dapat dihapus"
}
```

**Database Operations:**
1. **DELETE:** `tr_prelim_payment` table
   ```sql
   DELETE FROM tr_prelim_payment
   WHERE IdPrelimPayment = [PaymentID]
     AND StatusPrelimPay = 'a'
   ```
2. **DELETE:** `tr_finance_invtagihan` table (cascade)
3. **UPDATE:** `tr_task_hd` - Revert task status if needed

**Business Rules:**
- Can only delete draft payments (StatusPrelimPay = 'a')
- Cannot delete posted or approved payments

---

### 3.5 Reject Payment (Owner) Event
**Description:** Owner rejects a payment request.

**Endpoint:** `Finance/Save_RejectOwner.php`

**Request Payload:**
```javascript
{
    IdTaskHd_FormReject: <number>,              // Task ID
    NoTransaksi_FormReject: <string>,           // Transaction number
    AlasanReject_FormReject: <string>           // Rejection reason
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Pembayaran ditolak",
    html: "<html>...</html>"
}
```

**Database Operations:**
1. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = 'w',
       RejectDate = now(),
       RejectBy = [UserID],
       AlasanReject = [Reason]
   WHERE IdPrelimReqHd = [TransNo]
   ```
2. **UPDATE:** `tr_task_hd` table - Close task

**Status Codes:**
- `'w'` - Rejected by owner

---

## 4. Reimburse/Top-Up Request Events

### 4.1 Request Top Up Event
**Description:** Requests petty cash top-up for project.

**Endpoint:** `Reimburse/Save_ReqTopUp.php`

**Request Payload:**
```javascript
{
    IdProject_FormReqTopUp: <number>,           // Project ID
    IdTaskHdInduk_FormReqTopUp: <number>,       // Parent task ID
    JumlahRequest_FormReqTopUp: <number>,       // Requested amount
    KetPermintaan_FormReqTopUp: <string>        // Request description
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Request topup berhasil dibuat. Silahkan submit...",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Masih ada topup yang belum selesai"
}
// OR
{
    status: "gagal", 
    pesan: "Data tidak lengkap"
}
```

**Database Operations:**
1. **Check:** Verify no pending topup exists (StatusPrelimReqHd NOT IN ('e','w','b'))
2. **Generate:** Auto-number (VUK/PPO/YY/MM/####)
3. **INSERT:** `tr_prelim_request_hd` table
   ```sql
   INSERT INTO tr_prelim_request_hd
   (IdPrelimReqHd, TglReim, TotalReim, IdProject, KdMsCoaProjectHd,
    StatusPrelimReqHd, PengajuanBy, PengajuanDate, Keterangan, Tipe)
   VALUES ([DocNo], [Today], [Amount], [ProjectID], 1, 'a',
           [UserID], now(), [Description], 1)
   ```

**Status Codes:**
- `StatusPrelimReqHd = 'a'` - Draft
- `Tipe = 1` - Top Up type

**Business Rules:**
- Only one active topup request allowed per project
- Amount must be greater than 0
- Description is required

---

### 4.2 Submit Top Up/Reimburse Request Event
**Description:** Submits topup or reimburse request to PM for approval.

**Endpoint:** `Reimburse/Save_SubmitReim.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormSubmitReim: <number>,      // Project ID
    IdTaskHdInduk_FormSubmitReim: <number>,         // Parent task ID
    Tipe_FormSubmitReim: <number>,                  // Type: 1=TopUp, 2=Reimburse
    IdPrelimReqHd_FormSubmitReim: <string>,         // Request header ID
    NilaiValidasi_Form: <number>                    // Validation flag (1=valid)
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Data berhasil disubmit, task telah dikirim",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Status tidak sesuai untuk submit"
}
```

**Database Operations:**
1. **Check:** Verify `tr_prelim_request_hd.StatusPrelimReqHd = 'a'`
2. **Get:** Maximum task ID
3. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = [NewStatus],  -- 'h' for topup, 'b' for reimburse
       PengajuanBy = [UserID],
       PengajuanDate = now(),
       IdTaskHd = [MaxTask]
   WHERE StatusPrelimReqHd = 'a'
     AND IdPrelimReqHd = [RequestID]
   ```
4. **INSERT:** `tr_task_hd` table - Create approval task
   ```sql
   INSERT INTO tr_task_hd
   (IdTaskHd, IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi,
    NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal,
    IdJabatan_Tujuan, InputBy, InputDate, KeyWords, ManualTask)
   VALUES ([MaxTask], [MyDiv], [TargetDiv], [ProjectID], 'PPO',
           [RequestID], [TaskDescription], 'a', [MyJob],
           [TargetJob], [UserID], now(), [Keywords], [ManualFlag])
   ```

**Status Transitions:**
- Type 1 (TopUp): `'a'` → `'h'` (Draft → Submitted to PM)
  - Target: Division 6 (Project Field), Job Level 2 (Manager)
  - ManualTask = 'n'
- Type 2 (Reimburse): `'a'` → `'b'` (Draft → Submitted to Finance)
  - Target: Division 2 (Finance), Job Level 100 (All Finance)
  - ManualTask = 'y', KeyWords = 'REIM'

**Integration:**
- Creates task for appropriate approver
- Telegram notification if enabled

---

### 4.3 Add Reimbursement Event
**Description:** Creates reimbursement request from preliminary transactions.

**Endpoint:** `Reimburse/Save_AddReim.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormReim: <number>,        // Project ID
    IdTaskHdInduk_FormReim: <number>,           // Parent task ID
    JumlahData: <number>,                       // Number of line items
    
    // For each line item (i = 1 to JumlahData):
    IdPrelimReqDt[i]: <number>,                 // Preliminary item ID
    JumlahKeluar[i]: <number>                   // Amount for this item
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "<i>...</i> Data reimbursement berhasil dibuat",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Tidak ada data yang dipilih"
}
// OR
{
    status: "gagal",
    pesan: "Status transaksi tidak valid untuk reimburse"
}
```

**Database Operations:**
1. **Validate:** Check each item has `tr_prelim.StatusTrPrelim = 'f'`
2. **Generate:** Auto-number (VUK/PPO/YY/MM/####)
3. **Calculate:** Sum of all selected items' JumlahKeluar
4. **INSERT:** `tr_prelim_request_hd` table
   ```sql
   INSERT INTO tr_prelim_request_hd
   (IdPrelimReqHd, TglReim, TotalReim, IdProject, KdMsCoaProjectHd,
    StatusPrelimReqHd, PengajuanBy, PengajuanDate, Tipe)
   VALUES ([DocNo], [Today], [TotalAmount], [ProjectID], 1,
           'a', [UserID], now(), 2)
   ```
5. **UPDATE:** `tr_prelim` table for each selected item
   ```sql
   UPDATE tr_prelim
   SET StatusTrPrelim = 'g',
       IdPrelimReqHd = [RequestHdID]
   WHERE IdPrelimTgl = [ItemID]
     AND IdProject = [ProjectID]
     AND StatusTrPrelim = 'f'
   ```

**Status Codes:**
- `Tipe = 2` - Reimbursement type
- `StatusPrelimReqHd = 'a'` - Draft
- `tr_prelim.StatusTrPrelim`: `'f'` → `'g'` (Approved by PM → Grouped for Reimburse)

**Business Rules:**
- At least one item must be selected
- All items must have status 'f' (approved by PM)
- Items are linked to the reimbursement header

---

### 4.4 Delete Reimbursement Event
**Description:** Deletes a draft reimbursement or topup request.

**Endpoint:** `Reimburse/Save_DeleteReim.php`

**Request Payload:**
```javascript
{
    IdProjectDefault_FormDelReim: <number>,     // Project ID
    IdTaskHdInduk_FormDelReim: <number>,        // Parent task ID
    Tipe_FormDelReim: <number>,                 // Type: 1=TopUp, 2=Reimburse
    IdPrelimReqHd_FormDelReim: <string>,        // Request header ID to delete
    NilaiValidasi_Form: <number>                // Validation flag
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Data berhasil dihapus",
    html: "<html>...</html>"
}

// Failure
{
    status: "gagal",
    pesan: "Data tidak dapat dihapus (status tidak sesuai)"
}
```

**Database Operations:**
1. **Check:** Verify `tr_prelim_request_hd.StatusPrelimReqHd = 'a'`
2. For Type 2 (Reimburse):
   - **UPDATE:** `tr_prelim` table - Reset linked items
     ```sql
     UPDATE tr_prelim
     SET StatusTrPrelim = 'f',
         IdPrelimReqHd = NULL
     WHERE IdPrelimReqHd = [RequestID]
       AND StatusTrPrelim = 'g'
     ```
3. **DELETE:** `tr_prelim_request_hd` table
   ```sql
   DELETE FROM tr_prelim_request_hd
   WHERE IdPrelimReqHd = [RequestID]
     AND StatusPrelimReqHd = 'a'
     AND IdProject = [ProjectID]
   ```

**Business Rules:**
- Can only delete draft requests (status 'a')
- For reimburse, linked preliminary items are reset to status 'f'
- Cannot delete submitted, approved, or processed requests

---

### 4.5 PM Approval/Rejection Events

#### 4.5.1 PM Approve Reimburse Event
**Description:** Project Manager approves reimbursement request.

**Endpoint:** `Reimburse/Save_ApprovePm.php`

**Request Payload:**
```javascript
{
    IdPrelimReqHd_FormResponPm: <string>,       // Request header ID
    IdProject_FormResponPm: <number>,           // Project ID
    IdTaskHd_FormResponPm: <number>,            // Task ID
    NilaiValidasi_Form: <number>                // Validation flag
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Reimbursement disetujui",
    html: "<html>...</html>"
}
```

**Database Operations:**
1. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = 'c',
       ApprovalPmDate = now(),
       ApprovalPmBy = [UserID]
   WHERE IdPrelimReqHd = [RequestID]
     AND StatusPrelimReqHd = 'b'
   ```
2. **UPDATE:** `tr_task_hd` - Close task

**Status Transition:**
- `StatusPrelimReqHd`: `'b'` → `'c'` (Submitted to Finance → Approved by PM)

---

#### 4.5.2 PM Reject Reimburse Event
**Description:** Project Manager rejects reimbursement request.

**Endpoint:** `Reimburse/Save_RejectPm.php`

**Request Payload:**
```javascript
{
    IdPrelimReqHd_FormResponPm: <string>,       // Request header ID
    IdProject_FormResponPm: <number>,           // Project ID
    IdTaskHd_FormResponPm: <number>,            // Task ID
    AlasanReject_FormResponPm: <string>,        // Rejection reason
    NilaiValidasi_Form: <number>                // Validation flag
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Reimbursement ditolak",
    html: "<html>...</html>"
}
```

**Database Operations:**
1. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = 'w',
       RejectDate = now(),
       RejectBy = [UserID],
       AlasanReject = [Reason]
   WHERE IdPrelimReqHd = [RequestID]
   ```
2. **UPDATE:** `tr_prelim` table - Reset items
   ```sql
   UPDATE tr_prelim
   SET StatusTrPrelim = 'f',
       IdPrelimReqHd = NULL
   WHERE IdPrelimReqHd = [RequestID]
   ```
3. **UPDATE:** `tr_task_hd` - Close task

**Status Transition:**
- `StatusPrelimReqHd`: `'b'` → `'w'` (Submitted → Rejected)
- Linked `tr_prelim` items: `'g'` → `'f'` (Reset for resubmission)

---

### 4.6 Finance OD (Operations Director) Approval Events

#### 4.6.1 OD Approve Event
**Description:** Operations Director approves reimbursement.

**Endpoint:** `Reimburse/Save_ApproveOd.php`

**Request Payload:**
```javascript
{
    IdPrelimReqHd_FormResponOd: <string>,       // Request header ID
    IdProject_FormResponOd: <number>,           // Project ID
    IdTaskHd_FormResponOd: <number>,            // Task ID
    NilaiValidasi_Form: <number>                // Validation flag
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Reimbursement disetujui oleh OD",
    html: "<html>...</html>"
}
```

**Database Operations:**
1. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = 'd',
       ApprovalOdDate = now(),
       ApprovalOdBy = [UserID]
   WHERE IdPrelimReqHd = [RequestID]
     AND StatusPrelimReqHd = 'c'
   ```
2. **Process:** Reimburse settlement and cash updates

**Status Transition:**
- `StatusPrelimReqHd`: `'c'` → `'d'` (PM Approved → OD Approved)

---

#### 4.6.2 OD Reject Event
**Description:** Operations Director rejects reimbursement.

**Endpoint:** `Reimburse/Save_RejectOd.php`

**Request Payload:**
```javascript
{
    IdPrelimReqHd_FormResponOd: <string>,       // Request header ID
    IdProject_FormResponOd: <number>,           // Project ID
    IdTaskHd_FormResponOd: <number>,            // Task ID
    AlasanReject_FormResponOd: <string>,        // Rejection reason
    NilaiValidasi_Form: <number>                // Validation flag
}
```

**Response Payload:**
```javascript
// Success
{
    status: "sukses",
    pesan: "Reimbursement ditolak oleh OD",
    html: "<html>...</html>"
}
```

**Database Operations:**
1. **UPDATE:** `tr_prelim_request_hd` table
   ```sql
   UPDATE tr_prelim_request_hd
   SET StatusPrelimReqHd = 'w',
       RejectDate = now(),
       RejectBy = [UserID],
       AlasanReject = [Reason]
   WHERE IdPrelimReqHd = [RequestID]
   ```

**Status Transition:**
- `StatusPrelimReqHd`: `'c'` → `'w'` (PM Approved → Rejected by OD)

---

## 5. Summary Tables

### 5.1 Status Code Reference

#### tr_prelim.StatusTrPrelim
| Code | Description | Meaning |
|------|-------------|---------|
| `'a'` | Active/Draft | Date added, awaiting transactions |
| `'b'` | Submitted | Submitted to PM for approval |
| `'c'` | PM Processing | PM is reviewing |
| `'d'` | PM Approved | PM approved, can add details |
| `'e'` | Rejected | PM rejected |
| `'f'` | Ready for Reimburse | Approved and ready to reimburse |
| `'g'` | Grouped | Included in a reimburse request |
| `'h'` | Reimbursed | Reimbursement processed |
| `'v'` | Void | Cancelled |
| `'w'` | Withdrawn | Withdrawn by user |

#### tr_prelim_request_hd.StatusPrelimReqHd
| Code | Description | Meaning |
|------|-------------|---------|
| `'a'` | Draft | Request created, not submitted |
| `'b'` | Submitted to Finance | Waiting for PM approval (reimburse) |
| `'c'` | PM Approved | PM approved, waiting OD |
| `'d'` | OD Approved | Fully approved |
| `'e'` | Completed | Topup completed |
| `'h'` | Submitted to PM | Topup waiting PM approval |
| `'w'` | Rejected | Rejected by approver |

#### tr_prelim_payment.StatusPrelimPay
| Code | Description | Meaning |
|------|-------------|---------|
| `'a'` | Draft | Payment created |
| `'b'` | Posted | Posted for approval |
| `'c'` | Approved | Approved by owner/finance |

#### tr_task_hd.StatusTaskHd
| Code | Description | Meaning |
|------|-------------|---------|
| `'a'` | Active | Task waiting for action |
| `'b'` | In Process | Task being processed |
| `'c'` | Closed | Task completed/rejected |

### 5.2 Request Type Reference

#### tr_prelim_request_hd.Tipe
| Code | Type | Description |
|------|------|-------------|
| `1` | Top Up | Petty cash top-up request |
| `2` | Reimburse | Expense reimbursement request |

### 5.3 Division & Job Level Reference

| Division ID | Name | Common Job Levels |
|-------------|------|-------------------|
| `2` | Finance | 100 (All Finance Users) |
| `6` | Project Field | 2 (Manager), others |

### 5.4 Complete Event Flow Diagrams

#### Top-Up Flow
```
1. Request Top Up (Save_ReqTopUp.php)
   └─> tr_prelim_request_hd [status='a', Tipe=1]

2. Submit Top Up (Save_SubmitReim.php with Tipe=1)
   ├─> tr_prelim_request_hd [status='a' → 'h']
   └─> tr_task_hd [Create task to PM]

3. PM Approves (via Finance module)
   └─> tr_prelim_request_hd [status='h' → pending payment]

4. Add Payment (Save_AddPay.php)
   ├─> tr_prelim_payment [status='a']
   ├─> tr_task_hd [status='a' → 'b']
   └─> tr_finance_invtagihan [status='a']

5. Post Payment (Save_PostPay.php)
   └─> tr_prelim_payment [status='a' → 'b']

6. Approve Payment (Save_ApprovePay.php)
   ├─> tr_prelim_payment [status='b' → 'c']
   └─> tr_prelim_request_hd [status → 'e']
   └─> CASH AVAILABLE FOR USE
```

#### Reimbursement Flow
```
1. Add New Date (Save_AddTgl.php)
   └─> tr_prelim [status='a']

2. Submit Calendar (Save_SubmitKalender.php)
   ├─> tr_prelim [status='a' → 'b']
   └─> tr_task_hd [Create task to PM]

3. PM Approves Date (external module)
   └─> tr_prelim [status='b' → 'f']

4. Create Reimburse Request (Save_AddReim.php)
   ├─> tr_prelim_request_hd [status='a', Tipe=2]
   └─> tr_prelim [status='f' → 'g', link to request]

5. Submit Reimburse (Save_SubmitReim.php with Tipe=2)
   ├─> tr_prelim_request_hd [status='a' → 'b']
   └─> tr_task_hd [Create task to Finance]

6. PM Approves Reimburse (Save_ApprovePm.php)
   └─> tr_prelim_request_hd [status='b' → 'c']

7. OD Approves (Save_ApproveOd.php)
   └─> tr_prelim_request_hd [status='c' → 'd']
   └─> REIMBURSEMENT COMPLETED
```

---

## 6. Database Schema Summary

### Table: tr_prelim (Daily Preliminary Transactions)
**Primary Key:** `IdPrelimTgl`

| Column | Type | Description |
|--------|------|-------------|
| IdPrelimTgl | INT (AI) | Primary key |
| TglDoc | DATE | Document/transaction date |
| IdProject | INT | Project reference |
| StatusTrPrelim | CHAR(1) | Status code (a-h,v,w) |
| TotalPengeluaran | DECIMAL | Total expenditure amount |
| IdTaskHd | INT | Related task ID |
| IdPrelimReqHd | VARCHAR | Related reimburse request |
| InputBy | INT | User who created |
| InputDate | DATETIME | Creation timestamp |
| SubmitBy | INT | User who submitted |
| SubmitDate | DATETIME | Submission timestamp |

### Table: tr_prelim_1 (Preliminary Line Items)
**Primary Key:** `IdPrelim1`

| Column | Type | Description |
|--------|------|-------------|
| IdPrelim1 | INT (AI) | Primary key |
| IdPrelimTgl | INT | Parent prelim ID |
| IdProject | INT | Project reference |
| StatusPrelim1 | CHAR(1) | Line status |
| [Additional columns for item details] |

### Table: tr_prelim_request_dt (Request Details)
**Primary Key:** `IdPrelimReqDt`

| Column | Type | Description |
|--------|------|-------------|
| IdPrelimReqDt | INT (AI) | Primary key |
| IdPrelim1 | INT | Line item reference |
| IdPrelimReqHd | VARCHAR | Request header ID |
| Idproject | INT | Project reference |
| KdMsCoaProjectHd | INT | COA code |
| JumlahKeluar | DECIMAL | Amount |
| SumberDana | VARCHAR | Fund source (kas/bank) |

### Table: tr_prelim_request_hd (Request Header)
**Primary Key:** `IdPrelimReqHd`

| Column | Type | Description |
|--------|------|-------------|
| IdPrelimReqHd | VARCHAR | Primary key (VUK/PPO/YY/MM/####) |
| TglReim | DATE | Request date |
| TotalReim | DECIMAL | Total request amount |
| IdProject | INT | Project reference |
| KdMsCoaProjectHd | INT | COA code (1=Preliminaries) |
| StatusPrelimReqHd | CHAR(1) | Status code |
| Tipe | INT | Type (1=TopUp, 2=Reimburse) |
| PengajuanBy | INT | Requestor user ID |
| PengajuanDate | DATETIME | Request timestamp |
| Keterangan | TEXT | Description/notes |
| IdTaskHd | INT | Related task ID |
| ApprovalPmBy | INT | PM approver |
| ApprovalPmDate | DATETIME | PM approval timestamp |
| ApprovalOdBy | INT | OD approver |
| ApprovalOdDate | DATETIME | OD approval timestamp |
| RejectBy | INT | Rejector user ID |
| RejectDate | DATETIME | Rejection timestamp |
| AlasanReject | TEXT | Rejection reason |

### Table: tr_prelim_payment (Payment Records)
**Primary Key:** `IdPrelimPayment`

| Column | Type | Description |
|--------|------|-------------|
| IdPrelimPayment | INT (AI) | Primary key |
| IdPrelimHd | VARCHAR | Request header reference |
| TglPrelimPay | DATE | Payment date |
| DppTagihan | DECIMAL | Base amount |
| TagihanPpn | DECIMAL | VAT amount |
| TagihanPph | DECIMAL | Tax withholding |
| TotalPotonganCn | DECIMAL | Credit note deductions |
| TotalTagihan | DECIMAL | Total payment |
| SisaTagihan | DECIMAL | Remaining balance |
| StatusPrelimPay | CHAR(1) | Payment status |
| KetPrelimPay | VARCHAR | Payment notes |
| TipePembayaran | VARCHAR | Payment type |
| IdTaskHd | INT | Related task |
| IdProject | INT | Project reference |
| IdSumberDana | INT | Fund source ID |
| IdSumberDanaDetail | INT | Fund source detail |
| InputBy | INT | Creator user |
| InputDate | DATETIME | Creation timestamp |
| PostBy | INT | Poster user |
| PostDate | DATETIME | Posting timestamp |

### Table: tr_task_hd (Task Management)
**Primary Key:** `IdTaskHd`

| Column | Type | Description |
|--------|------|-------------|
| IdTaskHd | INT (AI) | Primary key |
| IdDiv_Asal | INT | Source division |
| IdDiv_Tujuan | INT | Target division |
| IdJabatan_Asal | INT | Source job level |
| IdJabatan_Tujuan | INT | Target job level |
| IdProject | INT | Project reference |
| TypeTransaksi | VARCHAR | Transaction type (PPO) |
| NoTransaksi | VARCHAR | Transaction number |
| KetTaskHd | TEXT | Task description |
| StatusTaskHd | CHAR(1) | Task status |
| KeyWords | VARCHAR | Search keywords |
| ManualTask | CHAR(1) | Manual flag (y/n) |
| InputBy | INT | Creator user |
| InputDate | DATETIME | Creation timestamp |
| ProsesBy | INT | Processor user |
| ProsesDate | DATETIME | Process timestamp |
| RejectBy | INT | Rejector user |
| RejectDate | DATETIME | Rejection timestamp |
| AlasanReject | TEXT | Rejection reason |

### Table: tr_finance_invtagihan (Invoice/Billing)
**Primary Key:** `IdFinInvTag`

| Column | Type | Description |
|--------|------|-------------|
| IdFinInvTag | INT (AI) | Primary key |
| IdTransaksi | VARCHAR | Transaction reference |
| InvNo | VARCHAR | Invoice number |
| InvDate | DATE | Invoice date |
| InvDueDate | DATE | Due date |
| PaySchDate | DATE | Payment schedule date |
| TotalInv | DECIMAL | Invoice total |
| StatusFinInvTag | CHAR(1) | Invoice status |
| TypeTransaksiFinInvTag | VARCHAR | Type (PPO) |
| IdTaskHd | INT | Related task |
| IdProject | INT | Project reference |
| IdSupplier | VARCHAR | Supplier reference |
| InputBy | INT | Creator user |
| InputDate | DATETIME | Creation timestamp |

---

## 7. Integration Points

### 7.1 Telegram Notifications
Notifications are sent when:
- Task is created/assigned
- Payment is posted
- Approvals/rejections occur

Configuration: `tr_project_setting.TelegramNotif = 'y'`

### 7.2 Task Management Integration
All approval workflows create tasks in `tr_task_hd`:
- Calendar submissions → PM approval
- Top-up requests → PM approval
- Reimburse requests → Finance + PM approval
- Payment records → Finance processing

### 7.3 Finance Module Integration
Payment records link to:
- `tr_finance_invtagihan` for invoice tracking
- Finance cash/bank modules for fund management
- Approval workflows for payment authorization

### 7.4 Project Module Integration
All transactions linked to:
- `tr_project` for project master data
- `tr_project_setting` for project-specific configurations
- Project access controls via session validation

---

## 8. Security & Validation

### 8.1 Access Control
- Session-based authentication required
- Menu access validation: `$ValidasiAccess`
- Input validation: `$ValidasiInput`
- Post validation: `$ValidasiPost`
- Approval validation: `$ValidasiApprove`
- Project access: `$IdProjectAccess` array

### 8.2 Data Sanitization
All inputs sanitized using:
```php
mysqli_real_escape_string($koneksi, trim($_POST['field']))
```

### 8.3 Business Logic Validation
- Status checks before state transitions
- Duplicate prevention checks
- Amount validations (> 0)
- Date range validations
- User permission checks

### 8.4 AJAX Error Handling
All endpoints return standardized JSON:
```javascript
{
    status: "sukses" | "gagal",
    pesan: "<message>",
    html: "<updated_view>" // on success
}
```

---

## 9. Frontend Integration (AJAX)

### 9.1 AJAX Call Pattern
All events use consistent AJAX pattern from `Ajax_Prelim.js`:
```javascript
$.ajax({
    type: 'POST',
    url: 'Pages/Project/.../Save_*.php',
    data: formData,
    processData: false,
    contentType: false,
    cache: false,
    dataType: "json",
    success: function(response) {
        if (response.status == "sukses") {
            $("#view").html(response.html);
            $("#pesan-sukses").html(response.pesan).fadeIn();
            // Close modal, reset form
        } else {
            // Show error message
        }
    }
});
```

### 9.2 View Refresh
After successful operations:
- `View_Prelim.php` is regenerated
- HTML injected into `#view` container
- Success message displayed in `#pesan-sukses`

---

## 10. Best Practices & Notes

### 10.1 Transaction Safety
- Rollback queries prepared for failed operations
- Status checks before updates
- ID validation to prevent race conditions

### 10.2 Numbering System
Auto-generated document numbers follow pattern:
`VUK/[DOCTYPE]/[YY]/[MM]/[####]`

Examples:
- `VUK/PPO/25/02/0001` - Preliminary request
- `VUK/PTU/25/02/0001` - Manual task

### 10.3 Date Handling
- PHP timezone: `Asia/Jakarta`
- Date storage: MySQL DATE/DATETIME format
- Display: Indonesian format via `DateToIndo()` function
- Input: DD/MM/YYYY converted via `TglMysql_Vuk()` function

### 10.4 Approval Chains
**Top-Up:** Requestor → PM → Finance Input → Finance Post → Owner Approval

**Reimburse:** Requestor → PM (Date) → Finance (Group) → PM (Reimburse) → OD Approval

---

## Appendix A: Quick Reference

### Common HTTP Endpoints
```
Add Date:           Save_AddTgl.php
Submit Date:        Save_SubmitKalender.php
Delete Date:        Save_DelKalender.php

Request TopUp:      Reimburse/Save_ReqTopUp.php
Submit Request:     Reimburse/Save_SubmitReim.php
Add Reimburse:      Reimburse/Save_AddReim.php
Delete Request:     Reimburse/Save_DeleteReim.php

PM Approve:         Reimburse/Save_ApprovePm.php
PM Reject:          Reimburse/Save_RejectPm.php
OD Approve:         Reimburse/Save_ApproveOd.php
OD Reject:          Reimburse/Save_RejectOd.php

Add Payment:        Finance/Save_AddPay.php
Post Payment:       Finance/Save_PostPay.php
Approve Payment:    Finance/Save_ApprovePay.php
Delete Payment:     Finance/Save_DelPay.php
Reject Payment:     Finance/Save_RejectOwner.php

Add Task:           Task/Save_AddTask.php
Delete Task:        Task/Save_DelTask.php
Reject Task:        Task/Save_RejectManualTask.php
```

### Common Status Progressions
```
New Date:    a → b → f → g → h
TopUp:       a → h → [payment] → e
Payment:     a → b → c
Reimburse:   a → b → c → d
Task:        a → b → c
```

---

**Document Version:** 1.0  
**Last Updated:** 2026-02-08  
**Module:** Preliminaries Purchase Order (PPO)  
**System:** VUK ERP
