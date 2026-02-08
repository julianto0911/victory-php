# AdminLTE3 Path Update Script

## Strategy

Since we're using a constant `ADMINLTE3_BASE_PATH = 'public/AdminLte3Library'`, we need to:

1. **Root-level files** (using `AdminLte3Library/...`):
   - Replace: `AdminLte3Library/` → `<?php echo ADMINLTE3_BASE_PATH; ?>/`

2. **Files with relative paths** (using `../AdminLte3Library/...` or deeper):
   - Replace: `../AdminLte3Library/` → `../<?php echo ADMINLTE3_BASE_PATH; ?>`
   - Replace: `../../AdminLte3Library/` → `../../<?php echo ADMINLTE3_BASE_PATH; ?>`
   - Replace: `../../../AdminLte3Library/` → `../../../<?php echo ADMINLTE3_BASE_PATH; ?>`
   - And so on...

## Important Notes

- All files that use the constant must have `init.php` included (directly or indirectly)
- The constant is defined in `includes/init.php`
- Most page files are included through `media.php` which includes `init.php`, so the constant should be available

## Manual Update Required

For files that are standalone or don't include `init.php`, we need to either:
1. Add `require_once $_SERVER['DOCUMENT_ROOT'].'/includes/init.php';` at the top
2. Or define the constant locally

## Files to Update

Total: ~330 PHP files (excluding includes/)

Patterns found:
- `AdminLte3Library/...` (906 occurrences) - root level
- `../../../../AdminLte3Library/...` (19 occurrences) - 4 levels deep
- `../../../../../../AdminLte3Library/...` (45 occurrences) - 7 levels deep
- Various other depths

