<!-- Units Manager Partial for Product Multi-Unit System -->
<div class="card mt-4 border-info" id="units-manager-card">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-boxes ml-1"></i> إدارة وحدات المنتج</span>
        <button type="button" class="btn btn-light btn-sm" onclick="addUnitRow()">
            <i class="fas fa-plus"></i> إضافة وحدة
        </button>
    </div>
    <div class="card-body">
        <p class="text-muted small">
            <i class="fas fa-info-circle"></i>
            الوحدة الأساسية هي: <strong>{{ isset($inventory) ? $inventory->unit : 'الوحدة المحددة أعلاه' }}</strong> (معامل التحويل = 1)
        </p>

        <div class="table-responsive">
            <table class="table table-sm table-bordered" id="units-table">
                <thead class="thead-light">
                    <tr>
                        <th>اسم الوحدة</th>
                        <th>معامل التحويل</th>
                        <th>سعر البيع</th>
                        <th>سعر الجملة</th>
                        <th>الباركود</th>
                        <th>وحدة أساسية؟</th>
                        <th>نشط؟</th>
                        <th style="width: 50px;"></th>
                    </tr>
                </thead>
                <tbody id="units-tbody">
                    <!-- Rows will be added dynamically -->
                </tbody>
            </table>
        </div>
        <div id="no-units-msg" class="text-center text-muted py-3" style="display: none;">
            لا توجد وحدات فرعية. اضغط "إضافة وحدة" لإضافة وحدات جديدة.
        </div>
    </div>
</div>

<template id="unit-row-template">
    <tr class="unit-row">
        <td>
            <input type="text" name="units[INDEX][unit_name]" class="form-control form-control-sm unit-name" placeholder="مثال: علبة" required>
        </td>
        <td>
            <input type="number" name="units[INDEX][conversion_factor]" class="form-control form-control-sm conversion-factor" 
                   placeholder="مثال: 12" step="0.01" min="0.01" required>
            <small class="text-muted">1 <span class="base-unit-label">{{ isset($inventory) ? $inventory->unit : 'وحدة' }}</span> = <span class="cf-display">1</span> <span class="unit-name-display"></span></small>
        </td>
        <td>
            <input type="number" name="units[INDEX][selling_price]" class="form-control form-control-sm" 
                   placeholder="اختياري" step="0.01" min="0">
        </td>
        <td>
            <input type="number" name="units[INDEX][wholesale_price]" class="form-control form-control-sm" 
                   placeholder="اختياري" step="0.01" min="0">
        </td>
        <td>
            <input type="text" name="units[INDEX][barcode]" class="form-control form-control-sm" 
                   placeholder="اختياري">
        </td>
        <td class="text-center">
            <input type="radio" name="units[INDEX][is_base]" class="is-base-radio" value="1" onchange="handleBaseUnitChange(this)">
        </td>
        <td class="text-center">
            <input type="checkbox" name="units[INDEX][is_active]" value="1" checked>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeUnitRow(this)">
                <i class="fas fa-trash"></i>
            </button>
        </td>
        <!-- Hidden ID field for existing units -->
        <input type="hidden" name="units[INDEX][id]" class="unit-id" value="">
    </tr>
</template>

<script>
    let unitRowIndex = 0; // Used to generate unique names for new rows
    let baseUnitName = '';
    const existingUnits = @json(isset($productUnits) ? $productUnits : []);

    // Initialize the units manager on page load
    function initUnitsManager() {
        // Update baseUnitName from main form
        const mainUnitEl = document.getElementById('unit-input');
        if (mainUnitEl) {
            baseUnitName = mainUnitEl.value || 'وحدة أساسية';
        }

        if (existingUnits.length > 0) {
            existingUnits.forEach((unit, idx) => {
                addUnitRow(unit, idx);
            });
        } else {
            // Add default base unit row
            addUnitRow({
                unit_name: baseUnitName,
                conversion_factor: 1,
                is_base: true,
                is_active: true
            }, 0);
        }
        // Update the base unit label display
        updateBaseUnitLabelDisplay();
    }

    function addUnitRow(data = null, index = null) {
        if (index !== null) {
            unitRowIndex = Math.max(unitRowIndex, index + 1);
        }
        const idx = index !== null ? index : unitRowIndex++;
        
        const template = document.getElementById('unit-row-template');
        const tbody = document.getElementById('units-tbody');
        const clone = template.content.cloneNode(true);
        /** @type {HTMLTableRowElement} */
        const row = clone.querySelector('tr');
        
        // Update all name attributes with index
        row.querySelectorAll('[name*="INDEX"]').forEach(el => {
            el.name = el.name.replace('INDEX', idx);
        });
        
        // Fill data if provided
        if (data) {
            row.querySelector('.unit-id').value = data.id || '';
            row.querySelector('.unit-name').value = data.unit_name || document.getElementById('unit-input').value || '';
            row.querySelector('.conversion-factor').value = data.conversion_factor || 1;
            
            const sellingInput = row.querySelector('input[name*="[selling_price]"]');
            if (sellingInput && data.selling_price !== undefined && data.selling_price !== null) sellingInput.value = data.selling_price;
            
            const wholesaleInput = row.querySelector('input[name*="[wholesale_price]"]');
            if (wholesaleInput && data.wholesale_price !== undefined && data.wholesale_price !== null) wholesaleInput.value = data.wholesale_price;
            
            const barcodeInput = row.querySelector('input[name*="[barcode]"]'); // Assuming barcode input has this name
            if (barcodeInput && data.barcode) barcodeInput.value = data.barcode;
            
            const baseRadio = row.querySelector('.is-base-radio');
            if (baseRadio && data.is_base) baseRadio.checked = true;
            
            const activeCheckbox = row.querySelector('input[name*="[is_active]"]');
            if (activeCheckbox) activeCheckbox.checked = data.is_active !== false;
        }
        
        // Setup live update for conversion factor display
        const cfInput = row.querySelector('.conversion-factor');
        const nameInput = row.querySelector('.unit-name');
        const cfDisplay = row.querySelector('.cf-display');
        const unitNameDisplay = row.querySelector('.unit-name-display');
        
        function updateDisplay() {
            if (cfDisplay) cfDisplay.textContent = cfInput.value || 1;
            if (unitNameDisplay) unitNameDisplay.textContent = nameInput.value || 'وحدة';
        }
        
        cfInput.addEventListener('input', updateDisplay);
        nameInput.addEventListener('input', updateDisplay);
        updateDisplay();
        
        tbody.appendChild(row);
        updateNoUnitsMsg();

        // If this row is the base unit, apply the base unit logic
        if (data && data.is_base) {
            handleBaseUnitChange(row.querySelector('.is-base-radio'));
        }
    }

    function removeUnitRow(btn) {
        const row = btn.closest('tr');
        const tbody = document.getElementById('units-tbody');
        const rows = tbody.querySelectorAll('tr');
        
        if (rows.length <= 1) {
            alert('يجب أن يحتوي المنتج على وحدة واحدة على الأقل.');
            return;
        }
        
        // If removing a base unit, make the first remaining row the base
        const isBase = row.querySelector('.is-base-radio').checked;
        row.remove();
        
        if (isBase) {
            const firstRow = tbody.querySelector('tr');
            if (firstRow) {
                firstRow.querySelector('.is-base-radio').checked = true;
                firstRow.querySelector('.conversion-factor').value = 1;
                firstRow.querySelector('.conversion-factor').readOnly = true;
            }
        }
        
        updateNoUnitsMsg();
    }

    function handleBaseUnitChange(radio) {
        const row = radio.closest('tr');
        const cfInput = row.querySelector('.conversion-factor');
        
        // Reset all other base radios
        document.querySelectorAll('.is-base-radio').forEach(r => {
            if (r !== radio) {
                r.checked = false;
                r.closest('tr').querySelector('.conversion-factor').readOnly = false;
            }
        });
        
        // Set conversion factor to 1 for base unit and make it readonly
        cfInput.value = 1;
        cfInput.readOnly = true;
    }

    function updateNoUnitsMsg() {
        const tbody = document.getElementById('units-tbody');
        const msg = document.getElementById('no-units-msg');
        if (tbody.children.length === 0) {
            msg.style.display = 'block';
        } else {
            msg.style.display = 'none';
        }
    }

    function updateBaseUnitLabelDisplay() {
        const labels = document.querySelectorAll('.base-unit-label');
        labels.forEach(label => {
            label.textContent = baseUnitName || 'وحدة';
        });
    }

    function updateBaseUnitFields() {
        const mainUnitInput = document.getElementById('unit-input');
        const mainSellingPriceInput = document.getElementById('selling-price-input');
        const mainWholesalePriceInput = document.getElementById('wholesale-price-input');
        const mainBarcodeInput = document.querySelector('input[name="barcode"]'); // Main form barcode

        if (!mainUnitInput) return;

        baseUnitName = mainUnitInput.value || 'وحدة أساسية';
        updateBaseUnitLabelDisplay();

        // Update base unit row fields
        const baseRow = document.querySelector('tr .is-base-radio:checked')?.closest('tr');
        if (baseRow) {
            baseRow.querySelector('.unit-name').value = baseUnitName;
            if (mainSellingPriceInput) {
                baseRow.querySelector('input[name*="[selling_price]"]').value = mainSellingPriceInput.value || '';
            }
            if (mainWholesalePriceInput) {
                baseRow.querySelector('input[name*="[wholesale_price]"]').value = mainWholesalePriceInput.value || '';
            }
            if (mainBarcodeInput) {
                baseRow.querySelector('input[name*="[barcode]"]').value = mainBarcodeInput.value || '';
            }
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        initUnitsManager();

        // Add event listeners to main product fields to update the base unit row
        const mainUnitInput = document.getElementById('unit-input');
        const mainSellingPriceInput = document.getElementById('selling-price-input');
        const mainWholesalePriceInput = document.getElementById('wholesale-price-input');
        const mainBarcodeInput = document.querySelector('input[name="barcode"]'); // Fixed selector

        if (mainUnitInput) {
            mainUnitInput.addEventListener('input', updateBaseUnitLabelDisplay);
            mainUnitInput.addEventListener('change', updateBaseUnitFields); // Use change for unit
        }
        if (mainSellingPriceInput) mainSellingPriceInput.addEventListener('input', updateBaseUnitFields);
        if (mainWholesalePriceInput) mainWholesalePriceInput.addEventListener('input', updateBaseUnitFields);
        if (mainBarcodeInput) mainBarcodeInput.addEventListener('input', updateBaseUnitFields);
    });
</script>

<style>
    #units-table input[type="text"], 
    #units-table input[type="number"] {
        min-width: 80px;
    }
    #units-table .conversion-factor[readonly] {
        background-color: #e9ecef;
    }
</style>
