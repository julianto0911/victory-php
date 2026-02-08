<?php
// Dynamic form field generator for Tax ID input based on selected type
// Called via AJAX from FormAdd.php when TypeTaxId dropdown changes

date_default_timezone_set('Asia/Jakarta');

// Get the selected tax ID type
$TypeTaxId = isset($_POST['TypeTaxId']) ? trim($_POST['TypeTaxId']) : '';

if ($TypeTaxId == 'nik') {
    // NIK (KTP) - numeric input
?>
    <input type="number" spellcheck="false" id="Npwp_FormAdd" class="form-control form-control-sm" placeholder="KTP No">
<?php
} else if ($TypeTaxId == 'npwp') {
    // NPWP - text input with formatting mask
?>
    <input type="text" spellcheck="false" id="Npwp_FormAdd" class="form-control form-control-sm" placeholder="NPWP No" data-inputmask='"mask": "999.999.999.9-999.999"' data-mask>
<?php
}
?>

<script>
    $(function() {
        // Initialize input mask for NPWP format
        $('[data-mask]').inputmask()
    });
</script>
