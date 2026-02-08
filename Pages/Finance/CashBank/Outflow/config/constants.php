<?php
/**
 * Outflow Module Constants
 * 
 * This file contains all constants used in the Outflow module.
 * Centralized for easy maintenance and consistency.
 */

// Status constants for tr_ncb_hd.StatusNcbHd
define('STATUS_OPEN', 'a');           // Open - can be edited
define('STATUS_LOCKED', 'g');          // Locked/Saved - ready for submit
define('STATUS_SUBMITTED', 'b');       // Submitted - waiting for approval
define('STATUS_POSTED', 'c');         // Posted - voucher issued
define('STATUS_ON_PAYMENT', 'd');      // On Payment - payment in progress
define('STATUS_COMPLETED', 'e');      // Completed - fully paid

// Direction constants for tr_ncb_hd.KeluarMasuk
define('DIRECTION_OUT', 'K');         // Outflow (Keluar)
define('DIRECTION_IN', 'M');          // Inflow (Masuk)

// Transaction type constants for tr_ncb_hd.TipeTransHd
define('TRANS_TYPE_VENDOR', 'V');     // Vendor Bill
define('TRANS_TYPE_EXPENSE', 'E');    // Expense
define('TRANS_TYPE_INTERNAL', 'I');   // Internal Transfer

// Cash/Bank type constants
define('CASH_TYPE', 'cash');
define('BANK_TYPE', 'bank');

// Invoice status constants for tr_finance_invtagihan.StatusFinInvTag
define('INV_STATUS_OPEN', 'a');
define('INV_STATUS_SUBMITTED', 'b');
define('INV_STATUS_PAID', 'c');
define('INV_STATUS_PARTIAL', 'd');

