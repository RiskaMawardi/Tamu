@extends('security.dashboard')
@section('content')
<div class="card">
    <form method="POST" action="{{route('guests.store')}}">
        @csrf
        <!-- Laravel CSRF token for security -->
        <div class="card-body mb-0">
            <h5 class="card-title fw-semibold mb-4">Data Tamu</h5>
            <div class="card mb-0">
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="number" class="form-control text-uppercase" id="nik" name="nik" required>
                                <div id="validation-message-nik" style="color: red; display: none; font-size:10px"
                                    class="mt-1">*NIK
                                    harus 16 digit</div>

                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control text-uppercase" id="full_name" name="full_name"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="address" class="form-label">Alamat</label>
                                <textarea class="form-control text-uppercase" id="address" name="address"
                                    required></textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="institution" class="form-label">Instansi</label>
                                <input type="text" class="form-control text-uppercase" id="institution"
                                    name="institution" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">No HP</label>
                                <input type="text" class="form-control text-uppercase" id="phone_number"
                                    name="phone_number" required>
                                {{-- <div id="validation-message-phone_number" style="color: red; display: none; font-size:10px" class="mt-1">*NIK
                                        harus 16 digit</div> --}}
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="number_of_people" class="form-label">Jumlah Orang</label>
                                <input type="number" class="form-control text-uppercase" id="number_of_people"
                                    name="number_of_people" required>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="janji_temu" class="form-label">Janji Temu</label>
                                <input type="time" class="form-control text-uppercase" id="janji_temu" name="janji_temu"
                                    required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Tujuan</h5>
            <div class="card">
                <div class="card-body">
                    <div class="row purpose-form" id="purposeContainer">
                        <?php $index = 0; ?>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="pic{{ $index + 1 }}" class="form-label">PIC</label>
                                <input id="pic{{ $index + 1 }}" class="form-control text-uppercase" name="pic[]" type="text"
                                    required />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="department{{ $index + 1 }}" class="form-label">Department</label>
                                <select class="form-control text-uppercase select2" id="department{{ $index + 1 }}"
                                    name="department[]" required>
                                    <option value="">Choose Department</option>
                                    @foreach($departments as $id => $department)
                                    {{-- <input type="text" value="{{$id}}"> --}}
                                    <option value="{{ $id }}"
                                        {{ (old('department') && in_array($id, old('department'))) ? 'selected' : '' }}>
                                        {{ $department }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="purpose{{ $index + 1 }}" class="form-label">Keperluan</label>
                                <textarea class="form-control text-uppercase" id="purpose{{ $index + 1 }}" name="purpose[]"
                                    required></textarea>
                            </div>
                        </div>

                        
                    </div>
                    <button type="button" id="addPurpose" class="btn btn-warning mt-3 mb-3">+</button>

                        <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>



@endsection

@section('scripts')

{{-- add more than 1 purpose --}}
<script>
    let purposeCount = 0;

    document.getElementById('addPurpose').addEventListener('click', function () {
        addPurposeForm();
    });

    function addPurposeForm() {
        purposeCount++;
        const purposeContainer = document.getElementById('purposeContainer');

        const newPurposeForm = document.createElement('div');
        newPurposeForm.className = 'row purpose-form'; // Sesuaikan dengan kelas yang digunakan pada tampilan Anda
        newPurposeForm.innerHTML = `
        <div class="col-lg-3">
            <div class="mb-3">
                <label for="pic${purposeCount}" class="form-label">PIC</label>
                <input id="pic${purposeCount}" class="form-control" name="pic[]" type="text" />
            </div>
        </div>
        <div class="col-lg-3">
            <div class="mb-3">
                <label for="department${purposeCount}" class="form-label">Department</label>
                <select class="form-select text-uppercase select2" id="department${purposeCount}" name="department[]">
                   <option value="" disabled>Choose Department</option>
                    @foreach($departments as $id => $department)
                        <option value="{{ $id }}" {{ (old('department') && in_array($id, old('department'))) ? 'selected' : '' }}>
                            {{ $department }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="mb-3">
                <label for="purpose${purposeCount}" class="form-label">Keperluan</label>
                <textarea class="form-control text-uppercase" id="purpose${purposeCount}" name="purpose[]"></textarea>
            </div>
        </div>
        <button type="button" class="btn btn-danger btn-sm mt-2 remove-purpose-button">Hapus</button>
    `;

        purposeContainer.appendChild(newPurposeForm);
        addRemoveButtonListener(newPurposeForm.querySelector('.remove-purpose-button'));
        updateLabels();
    }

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
            // label.textContent = `Purpose ke-${purposeCount}`;
            const picId = `pic${purposeCount}`;
            form.querySelector('input[name="pic[]"]').id = picId;
            const departmentId = `department${purposeCount}`;
            form.querySelector('select[name="department[]"]').id = departmentId;
            const purposeId = `purpose${purposeCount}`;
            form.querySelector('input[name="purpose[]"]').id = purposeId;
        });
    }

</script>

<script>
    document.querySelectorAll('.text-uppercase').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });
    });

</script>
@endsection
