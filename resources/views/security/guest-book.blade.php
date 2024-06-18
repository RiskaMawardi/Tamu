@extends('security.dashboard')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Guest Forms</h5>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{route('guests.store')}}">
                    @csrf
                    <!-- Laravel CSRF token for security -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="number" class="form-control text-uppercase" id="nik" name="nik" required>
                                <div id="validation-message-nik" style="color: red; display: none; font-size:10px" class="mt-1">*NIK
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
                                <textarea class="form-control text-uppercase" id="address" name="address" required></textarea>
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
                                    step="60" required>
                            </div>
                        </div>
                    </div>

                    <div class="row purpose-form" id="purposeContainer">
                        <?php $index = 0; ?>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="pic{{ $index + 1 }}" class="form-label">PIC</label>
                                <input id="pic{{ $index + 1 }}" class="form-control" name="pic[]" type="text" required/>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label for="department{{ $index + 1 }}" class="form-label">Department</label>
                                <select class="form-select text-uppercase" id="department{{ $index + 1 }}"
                                    name="department[]" required>
                                    <option value="IT">IT</option>
                                    <option value="ICH">ICH</option>
                                    <option value="ETH">ETH</option>
                                    <option value="HR">HR</option>
                                    <option value="GA">GA</option>
                                    <option value="Direksi">Direksi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="purpose{{ $index + 1 }}" class="form-label">Keperluan</label>
                                <textarea class="form-control text-uppercase" id="purpose{{ $index + 1 }}" name="purpose[]" required></textarea>
                            </div>
                        </div>
                    </div>
                    

                  
                    <button type="button" id="addPurpose" class="btn btn-warning mt-3 mb-3">+</button>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.text-uppercase').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });
    });

</script>

@endsection
