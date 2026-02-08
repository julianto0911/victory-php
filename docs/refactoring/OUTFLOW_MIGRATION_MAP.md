# Outflow Structure Migration Map

Quick reference for file moves and renames during refactoring.

## File Migration Map

### Root Level Files

| Current Location | New Location | Notes |
|-----------------|-------------|-------|
| `AddNewOutflow.php` | `index.php` | Main entry point |
| `AddNewOutflow_View.php` | `views/detail.php` | Main detail view (consider splitting) |
| `index.php` | `views/index.php` | List view |
| `SaveIndex.php` | `controllers/outflow_controller.php` | Main controller |
| `AjaxNewOutflow.js` | `assets/js/outflow.js` | Renamed for consistency |
| `DetailExpense.php` | `views/components/expense_detail.php` | Component view |
| `DetailSupplier.php` | `views/components/supplier_detail.php` | Component view |
| `DetailSumberDana.php` | `views/components/sumber_dana_detail.php` | Component view |
| `Form_NewOutflowOption.php` | `views/forms/outflow_option_form.php` | Form component |
| `Save_NewOutflowOption.php` | `controllers/outflow_option_controller.php` | Controller |
| `SaveInvTag.php` | `controllers/inventory_tag_controller.php` | Part of consolidated controller |
| `SaveDelInvTag.php` | `controllers/inventory_tag_controller.php` | Part of consolidated controller |
| `GetDataInvTag.php` | `ajax/get_inventory_tag.php` | AJAX handler |

### Accounting Directory

| Current Location | New Location | Notes |
|-----------------|-------------|-------|
| `Accounting/index.php` | `views/components/accounting_section.php` | Renamed for clarity |

### Fund Directory

| Current Location | New Location | Notes |
|-----------------|-------------|-------|
| `Fund/index.php` | `views/components/fund_info.php` | Renamed for clarity |
| `Fund/DetailFund.php` | `views/components/fund_detail.php` | Renamed for consistency |

### HeaderInfo Directory

| Current Location | New Location | Notes |
|-----------------|-------------|-------|
| `HeaderInfo/index.php` | `views/components/header_info.php` | Renamed for clarity |

### Payment Directory

| Current Location | New Location | Notes |
|-----------------|-------------|-------|
| `Payment/index.php` | `views/components/payment_list.php` | View component |
| `Payment/FormPayment.php` | `views/forms/payment_forms.php` | Consolidated into single file |
| `Payment/FormDelPayment.php` | `views/forms/payment_forms.php` | Consolidated into single file |
| `Payment/FormPostPayment.php` | `views/forms/payment_forms.php` | Consolidated into single file |
| `Payment/Form_VoidPayment.php` | `views/forms/payment_forms.php` | Consolidated into single file |
| `Payment/SaveAddPayment.php` | `controllers/payment_controller.php` | Consolidated into single file |
| `Payment/SaveDelPayment.php` | `controllers/payment_controller.php` | Consolidated into single file |
| `Payment/SavePostPayment.php` | `controllers/payment_controller.php` | Consolidated into single file |
| `Payment/SavePostPayment_Pecah.php` | `controllers/payment_controller.php` | Consolidated into single file |
| `Payment/SavePostPayment_Jurnal.php` | `controllers/payment_controller.php` | Consolidated into single file |
| `Payment/Save_VoidPayment.php` | `controllers/payment_controller.php` | Consolidated into single file |

### Setting Directory

| Current Location | New Location | Notes |
|-----------------|-------------|-------|
| `Setting/index.php` | `views/components/setting_panel.php` | View component |
| `Setting/Form_RubahBank.php` | `views/forms/setting_forms.php` | Consolidated into single file |
| `Setting/Form_Reopen.php` | `views/forms/setting_forms.php` | Consolidated into single file |
| `Setting/Form_ReopenComplete.php` | `views/forms/setting_forms.php` | Consolidated into single file |
| `Setting/Save_RubahBank.php` | `controllers/setting_controller.php` | Consolidated into single file |
| `Setting/Save_Reopen.php` | `controllers/setting_controller.php` | Consolidated into single file |
| `Setting/Save_Comp_1.php` | `controllers/setting_controller.php` | Consolidated into single file |
| `Setting/DetailFundSetting.php` | `views/components/setting_details.php` | Consolidated into single file |
| `Setting/DetailFundSettingComp.php` | `views/components/setting_details.php` | Consolidated into single file |
| `Setting/DetailPilihan.php` | `views/components/setting_details.php` | Consolidated into single file |

## Include/Require Statement Updates

### In `views/detail.php` (formerly `AddNewOutflow_View.php`)

**Before:**
```php
include 'Payment/index.php';
include 'Accounting/index.php';
include 'HeaderInfo/index.php';
include 'Fund/index.php';
include 'Setting/index.php';
include 'DetailExpense.php';
```

**After:**
```php
include 'views/components/payment_list.php';
include 'views/components/accounting_section.php';
include 'views/components/header_info.php';
include 'views/components/fund_info.php';
include 'views/components/setting_panel.php';
include 'views/components/expense_detail.php';
```

### In `index.php` (formerly `AddNewOutflow.php`)

**Before:**
```php
require_once 'Payment/FormPayment.php';
require_once 'Payment/FormDelPayment.php';
require_once 'Payment/FormPostPayment.php';
require_once 'Payment/Form_VoidPayment.php';
require_once 'Setting/Form_RubahBank.php';
require_once 'Setting/Form_Reopen.php';
require_once 'Setting/Form_ReopenComplete.php';
```

**After:**
```php
require_once 'views/forms/payment_forms.php';
require_once 'views/forms/setting_forms.php';
```

### In Controller Files

**Before:**
```php
include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
```

**After:**
```php
// Use consistent relative path from new location
include(__DIR__ . '/../../../Connection/DbaConnection.php');
include(__DIR__ . '/../../../Library/inc.session.php');
// Or better: use absolute path or autoloader
```

## Consolidated File Structure Examples

### `views/forms/payment_forms.php` (Consolidated)

```php
<?php
/**
 * Payment Forms
 * Consolidated from: FormPayment.php, FormDelPayment.php, 
 * FormPostPayment.php, Form_VoidPayment.php
 */

function render_payment_form($action = 'add') {
    // Modal form for adding payment
}

function render_delete_payment_form() {
    // Modal form for deleting payment
}

function render_post_payment_form() {
    // Modal form for posting payment
}

function render_void_payment_form() {
    // Modal form for voiding payment
}
?>
```

### `controllers/payment_controller.php` (Consolidated)

```php
<?php
/**
 * Payment Controller
 * Consolidated from: SaveAddPayment.php, SaveDelPayment.php,
 * SavePostPayment.php, SavePostPayment_Pecah.php, 
 * SavePostPayment_Jurnal.php, Save_VoidPayment.php
 */

session_start();
// ... common includes ...

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'add':
        handle_add_payment();
        break;
    case 'delete':
        handle_delete_payment();
        break;
    case 'post':
        handle_post_payment();
        break;
    case 'post_pecah':
        handle_post_payment_pecah();
        break;
    case 'post_jurnal':
        handle_post_payment_jurnal();
        break;
    case 'void':
        handle_void_payment();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}
?>
```

### `controllers/inventory_tag_controller.php` (Consolidated)

```php
<?php
/**
 * Inventory Tag Controller
 * Consolidated from: SaveInvTag.php, SaveDelInvTag.php
 */

session_start();
// ... common includes ...

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'save':
        handle_save_inventory_tag();
        break;
    case 'delete':
        handle_delete_inventory_tag();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}
?>
```

## Routing Updates

### Form Submissions

**Before:**
```html
<form action="Pages/Finance/CashBank/Outflow/Payment/SaveAddPayment.php">
```

**After:**
```html
<form action="Pages/Finance/CashBank/Outflow/controllers/payment_controller.php">
    <input type="hidden" name="action" value="add">
```

### AJAX Calls

**Before:**
```javascript
$.post('Pages/Finance/CashBank/Outflow/Payment/SaveAddPayment.php', data);
```

**After:**
```javascript
$.post('Pages/Finance/CashBank/Outflow/controllers/payment_controller.php', {
    action: 'add',
    ...data
});
```

## Testing Checklist

After migration, test:

- [ ] List view loads correctly
- [ ] Detail view loads correctly
- [ ] All payment forms open
- [ ] All payment actions work (add, delete, post, void)
- [ ] All setting forms open
- [ ] All setting actions work (change bank, reopen, void)
- [ ] Accounting section displays
- [ ] Fund section displays
- [ ] Header info displays
- [ ] Expense detail displays
- [ ] Supplier detail displays
- [ ] Sumber dana detail displays
- [ ] Inventory tag operations work
- [ ] All AJAX calls work
- [ ] All includes resolve correctly
- [ ] No broken paths in browser console

## Rollback Plan

If issues occur:

1. Keep original structure in a backup branch
2. Document all changes in git commits
3. Test incrementally (one directory at a time)
4. Have rollback script ready to restore original paths

