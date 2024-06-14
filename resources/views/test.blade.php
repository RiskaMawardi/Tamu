<div class="form-row">
    <div class="col-12">
        <div id="purposeContainer">
            <?php $index = 0; ?>
            <div class="purpose-form">
                <div class="form-group mt-3">
                    <label for="pic{{ $index + 1 }}" class="form-label">PIC
                        ke-{{ $index + 1 }}</label>
                    <input id="pic{{ $index + 1 }}" class="form-control" name="pic[]" type="text" />
                </div>
                <div class="form-group mt-3">
                    <label for="department{{ $index + 1 }}" class="form-label">Department</label>
                    <select class="form-select text-uppercase" id="department{{ $index + 1 }}" name="department[]">
                        <option value="IT">IT</option>
                        <option value="ICH">ICH</option>
                        <option value="ETH">ETH</option>
                        <option value="HR">HR</option>
                        <option value="GA">GA</option>
                        <option value="Direksi">Direksi</option>
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label for="purpose{{ $index + 1 }}" class="form-label">Purpose
                        ke-{{ $index + 1 }}</label>
                    <input id="purpose{{ $index + 1 }}" class="form-control" name="purpose[]" type="text" />
                </div>

            </div>

        </div>
        <button type="button" id="addPurpose" class="btn btn-primary mt-3">+</button>
    </div>
</div>


<script>
    let purposeCount = 0;

    document.getElementById('addPurpose').addEventListener('click', function () {
        addPurposeForm();
    });

    function addPurposeForm() {
        purposeCount++;
        const purposeContainer = document.getElementById('purposeContainer');

        const newPurposeForm = document.createElement('div');
        newPurposeForm.className = 'purpose-form';
        newPurposeForm.innerHTML = `
        <div class="form-group mt-3">
            <label for="pic${purposeCount}" class="form-label">PIC ke-${purposeCount}</label>
            <input id="pic${purposeCount}" class="form-control" name="pic[]" type="text" value="{{ isset($purpose->pic) ? $purpose->pic : '' }}" />
        </div>
        <div class="form-group mt-3">
            <label for="department${purposeCount}" class="form-label">Department</label>
            <select class="form-select text-uppercase" id="department${purposeCount}" name="department[]">
                <option value="IT">IT</option>
                <option value="ICH">ICH</option>
                <option value="ETH">ETH</option>
                <option value="HR">HR</option>
                <option value="GA">GA</option>
                <option value="Direksi">Direksi</option>
            </select>
        </div>
        <div class="form-group mt-3">
            <label for="purpose${purposeCount}" class="form-label">Purpose ke-${purposeCount}</label>
            <input id="purpose${purposeCount}" class="form-control" name="purpose[]" type="text" value="{{ isset($purpose->purpose) ? $purpose->purpose : '' }}" />
        </div>
        <button type="button" class="btn btn-danger btn-sm mt-2 remove-purpose-button">Hapus</button>
    `;

        purposeContainer.appendChild(newPurposeForm);
        addRemoveButtonListener(newPurposeForm.querySelector('.remove-purpose-button'));
        updateLabels();
    }

    // Initialize the purpose forms container with existing data
    document.addEventListener('DOMContentLoaded', function () {
        updateLabels();
    });

    function addRemoveButtonListener(button) {
        button.addEventListener('click', function () {
            this.parentElement.remove();
            updateLabels();
        });
    }

    function updateLabels() {
        const purposeForms = document.querySelectorAll('#purposeContainer .purpose-form');
        purposeCount = 0;
        purposeForms.forEach((form, index) => {
            purposeCount++;
            const label = form.querySelector('.form-group .form-label');
            label.textContent = `Purpose ke-${purposeCount}`;
            const picId = `pic${purposeCount}`;
            form.querySelector('input[name="pic[]"]').id = picId;
            const departmentId = `department${purposeCount}`;
            form.querySelector('select[name="department[]"]').id = departmentId;
            const purposeId = `purpose${purposeCount}`;
            form.querySelector('input[name="purpose[]"]').id = purposeId;
        });
    }

</script>
