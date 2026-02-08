# MVC Refactoring Plan - Outflow Module

## 🎯 Overview

This document outlines the plan to refactor the Outflow module to follow a proper **Model-View-Controller (MVC)** architecture pattern.

---

## 📋 Current State Analysis

### Current Structure:
```
Outflow/
├── index.php                    # List view (mixed HTML + queries)
├── views/                       # View files (some with queries)
│   ├── detail.php
│   └── components/
├── controllers/                 # Simple routers (not true MVC)
│   ├── payment_controller.php
│   ├── setting_controller.php
│   └── inventory_tag_controller.php
├── SaveIndex.php                # 567 lines of mixed logic/queries
├── Payment/                     # Save files with business logic
└── Setting/                     # Save files with business logic
```

### Problems:
- ❌ **Business logic mixed with data access** (SaveIndex.php)
- ❌ **Database queries in views** (index.php, detail.php)
- ❌ **No separation of concerns**
- ❌ **Hard to test** (tightly coupled)
- ❌ **Difficult to maintain** (500+ line files)

---

## 🏗️ Proposed MVC Structure

```
Outflow/
├── models/                      # Data Access Layer
│   ├── OutflowModel.php         # Main outflow CRUD operations
│   ├── OutflowDetailModel.php   # Detail line items
│   ├── PaymentModel.php         # Payment operations
│   ├── SettingModel.php         # Setting operations
│   ├── InventoryTagModel.php    # Inventory tag operations
│   └── BaseModel.php            # Base class with common methods
│
├── controllers/                 # Business Logic Layer
│   ├── OutflowController.php    # Main controller (replaces SaveIndex.php)
│   ├── PaymentController.php    # Payment operations (enhanced)
│   ├── SettingController.php    # Setting operations (enhanced)
│   ├── InventoryTagController.php # Inventory tag operations
│   └── BaseController.php       # Base controller with common methods
│
├── views/                       # Presentation Layer (HTML only)
│   ├── index.php                # List view (no queries)
│   ├── detail.php               # Detail view (no queries)
│   ├── components/              # Reusable components
│   └── forms/                   # Form modals
│
├── config/                      # Configuration
│   └── constants.php            # Status constants, etc.
│
└── assets/                      # Static assets
    └── js/
        └── outflow.js
```

---

## 📐 MVC Architecture Details

### 1. **Models** (Data Access Layer)

**Purpose:** Handle all database operations, data validation, and data transformation.

**Responsibilities:**
- Database queries (SELECT, INSERT, UPDATE, DELETE)
- Data sanitization and escaping
- Query result formatting
- Transaction management
- No business logic (just data operations)

**Example Structure:**
```php
// models/OutflowModel.php
class OutflowModel {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    // Get outflow by ID
    public function getById($id) { }
    
    // Get list of outflows
    public function getList($filters = []) { }
    
    // Create new outflow
    public function create($data) { }
    
    // Update outflow
    public function update($id, $data) { }
    
    // Delete outflow
    public function delete($id) { }
    
    // Get status
    public function getStatus($id) { }
    
    // Update status
    public function updateStatus($id, $status) { }
}
```

### 2. **Controllers** (Business Logic Layer)

**Purpose:** Handle HTTP requests, coordinate between models and views, implement business rules.

**Responsibilities:**
- Process HTTP requests (POST, GET)
- Validate input data
- Call appropriate models
- Apply business logic
- Prepare data for views
- Handle errors and redirects
- No direct database queries
- No HTML output

**Example Structure:**
```php
// controllers/OutflowController.php
class OutflowController {
    private $outflowModel;
    private $detailModel;
    
    public function __construct() {
        global $koneksi;
        $this->outflowModel = new OutflowModel($koneksi);
        $this->detailModel = new OutflowDetailModel($koneksi);
    }
    
    // Handle save action
    public function save() {
        // Validate input
        // Check permissions
        // Call model methods
        // Handle transactions
        // Return response
    }
    
    // Handle submit action
    public function submit() { }
    
    // Handle post action
    public function post() { }
    
    // Handle reset action
    public function reset() { }
}
```

### 3. **Views** (Presentation Layer)

**Purpose:** Display data and handle user interactions.

**Responsibilities:**
- HTML structure
- Display data from controllers
- Form rendering
- JavaScript for UI interactions
- No database queries
- No business logic
- Minimal PHP (only for display)

**Example Structure:**
```php
// views/index.php
<?php
// Data passed from controller
$outflows = $data['outflows'];
?>
<table>
    <?php foreach ($outflows as $outflow): ?>
        <tr>
            <td><?= htmlspecialchars($outflow['IdNcbHd']) ?></td>
            <td><?= htmlspecialchars($outflow['TotalNcbHd']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
```

---

## 🔄 Migration Strategy

### Phase 1: Foundation (Week 1)
1. ✅ Create base classes (`BaseModel.php`, `BaseController.php`)
2. ✅ Create constants file (`config/constants.php`)
3. ✅ Create `OutflowModel.php` with basic CRUD
4. ✅ Create `OutflowController.php` skeleton

### Phase 2: Main Operations (Week 2)
1. ✅ Migrate `SaveIndex.php` → `OutflowController.php`
2. ✅ Extract queries to `OutflowModel.php`
3. ✅ Update `index.php` to use controller
4. ✅ Update `views/detail.php` to use controller

### Phase 3: Payment & Setting (Week 3)
1. ✅ Create `PaymentModel.php`
2. ✅ Enhance `PaymentController.php` (move logic from save files)
3. ✅ Create `SettingModel.php`
4. ✅ Enhance `SettingController.php`

### Phase 4: Cleanup (Week 4)
1. ✅ Remove old save files
2. ✅ Update all AJAX calls
3. ✅ Testing and bug fixes
4. ✅ Documentation

---

## 📝 Implementation Details

### Base Classes

#### BaseModel.php
```php
class BaseModel {
    protected $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    protected function escape($value) {
        return mysqli_real_escape_string($this->db, trim($value));
    }
    
    protected function query($sql) {
        return mysqli_query($this->db, $sql);
    }
    
    protected function fetchAssoc($result) {
        return mysqli_fetch_assoc($result);
    }
    
    protected function beginTransaction() {
        return mysqli_begin_transaction($this->db);
    }
    
    protected function commit() {
        return mysqli_commit($this->db);
    }
    
    protected function rollback() {
        return mysqli_rollback($this->db);
    }
}
```

#### BaseController.php
```php
class BaseController {
    protected function getUserId() {
        return $_SESSION['UserId'] ?? null;
    }
    
    protected function getUserName() {
        return $_SESSION['UserName'] ?? null;
    }
    
    protected function validateAccess($permission) {
        // Check session permissions
    }
    
    protected function jsonResponse($status, $message, $data = null) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => $status,
            'pesan' => $message,
            'data' => $data
        ]);
        exit;
    }
    
    protected function redirect($url) {
        echo "<script>document.location.href='$url';</script>";
        exit;
    }
}
```

### Constants File

#### config/constants.php
```php
<?php
// Status constants
define('STATUS_OPEN', 'a');
define('STATUS_LOCKED', 'g');
define('STATUS_SUBMITTED', 'b');
define('STATUS_POSTED', 'c');
define('STATUS_ON_PAYMENT', 'd');
define('STATUS_COMPLETED', 'e');

// Direction constants
define('DIRECTION_OUT', 'K');
define('DIRECTION_IN', 'M');

// Transaction types
define('TRANS_TYPE_VENDOR', 'V');
define('TRANS_TYPE_EXPENSE', 'E');
define('TRANS_TYPE_INTERNAL', 'I');
```

---

## 🔀 Request Flow

### Current Flow (Before MVC):
```
User → index.php → Direct DB Query → HTML Output
User → SaveIndex.php → Mixed Logic/Queries → Response
```

### New Flow (After MVC):
```
User → index.php → OutflowController → OutflowModel → Database
                                      ↓
                                   View (HTML)
```

### Example: Save Operation
```
1. User submits form
2. JavaScript sends AJAX to: controllers/OutflowController.php?action=save
3. OutflowController::save() validates input
4. OutflowController calls OutflowModel::update()
5. OutflowModel executes database query
6. OutflowController returns JSON response
7. JavaScript updates UI
```

---

## 📊 Benefits

### 1. **Separation of Concerns**
- Models: Data access only
- Controllers: Business logic only
- Views: Presentation only

### 2. **Maintainability**
- Smaller, focused files
- Easy to locate code
- Clear responsibilities

### 3. **Testability**
- Models can be tested independently
- Controllers can be tested with mock models
- Views can be tested separately

### 4. **Reusability**
- Models can be reused across controllers
- Base classes reduce duplication
- Components can be shared

### 5. **Scalability**
- Easy to add new features
- Easy to modify existing features
- Clear extension points

---

## ⚠️ Considerations

### Backward Compatibility
- Keep old files during migration
- Gradually migrate features
- Test each phase before proceeding

### Performance
- Models use same mysqli connection
- No performance overhead
- May improve performance (better query organization)

### Learning Curve
- Team needs to understand MVC
- Documentation required
- Code review process

---

## 📅 Timeline

| Phase | Duration | Tasks |
|-------|----------|-------|
| Phase 1 | 1 week | Foundation (Base classes, Models) |
| Phase 2 | 1 week | Main operations migration |
| Phase 3 | 1 week | Payment & Setting migration |
| Phase 4 | 1 week | Cleanup & Testing |
| **Total** | **4 weeks** | Full MVC implementation |

---

## ✅ Success Criteria

- [ ] All database queries moved to models
- [ ] All business logic moved to controllers
- [ ] All views contain only presentation code
- [ ] No direct database queries in views
- [ ] All old save files removed
- [ ] All functionality working
- [ ] Code coverage > 80% (if unit tests added)
- [ ] Documentation complete

---

## 🚀 Next Steps

1. **Review this plan** with the team
2. **Approve the architecture**
3. **Start Phase 1** (Foundation)
4. **Iterate and refine** as needed

---

**Status:** 📋 **PLAN READY FOR REVIEW**  
**Last Updated:** 2025-01-XX  
**Author:** Development Team

