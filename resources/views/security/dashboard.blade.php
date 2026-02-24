<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Buku Tamu')</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../assets/css/styles.min.css" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
    <!-- Load DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">

    {{-- select2 --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />


</head>
<style>
    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group .input-group-text {
        cursor: pointer;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .input-group .input-group-text i {
        pointer-events: none;
    }

    .navbar {
        background-color: rgba(255, 255, 255, 0.8);
        /* Ubah nilai alpha (transparansi) di sini */
        backdrop-filter: blur(10px);
        /* Efek blur untuk transparansi */
    }

    .navbar-nav {
        flex-direction: row;
        /* Ensure items are in a row */
        align-items: center;
        /* Center items vertically */
    }

    .welcome-message {
        display: flex;
        flex-direction: column;
        margin-left: 20px;
        /* Adjust spacing as needed */
    }

    .notification-wrapper {
        display: flex;
        align-items: center;
    }

</style>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar" data-simplebar>
                <div class="d-flex mb-4 align-items-center justify-content-between">
                    <a href="/dashboard" class="text-nowrap logo-img ms-0 ms-md-1">
                        <img src="../assets/images/logos/logointerbat.png" width="180" alt="">
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-8"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="mb-4 pb-2">
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                            <span class="hide-menu">Home</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link sidebar-link indigo-hover-bg" href="/dashboard"
                                aria-expanded="false">
                                <span class="aside-icon p-2 bg-light-indigo rounded-3">
                                    <i class="ti ti-layout-dashboard fs-7 text-indigo"></i>
                                </span>
                                <span class="hide-menu ms-2 ps-1">Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link sidebar-link primary-hover-bg" href="/guest-book"
                                aria-expanded="false">
                                <span class="aside-icon p-2 bg-light-primary rounded-3">
                                    <i class="ti ti-file-description fs-7 text-primary"></i>
                                </span>
                                <span class="hide-menu ms-2 ps-1">Guest Book</span>
                            </a>
                        </li>
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                            <span class="hide-menu">Guest List</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link sidebar-link warning-hover-bg" href="/guest-list"
                                aria-expanded="false">
                                <span class="aside-icon p-2 bg-light-warning rounded-3">
                                    <i class="ti ti-article fs-7 text-warning"></i>
                                </span>
                                <span class="hide-menu ms-2 ps-1">Guest</span>
                            </a>

                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link sidebar-link success-hover-bg" href="/guest-history"
                                aria-expanded="false">
                                <span class="aside-icon p-2 bg-light-success rounded-3">
                                    <i class="ti ti-cards fs-7 text-success"></i>
                                </span>
                                <span class="hide-menu ms-2 ps-1">History</span>
                            </a>
                        </li>
                        @if(Auth::user()->role)
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-5"></i>
                            <span class="hide-menu">Auth</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link sidebar-link danger-hover-bg" href="/register" aria-expanded="false">
                                <span class="aside-icon p-2 bg-light-danger rounded-3">
                                    <i class="ti ti-user-plus fs-7 text-danger"></i>
                                </span>
                                <span class="hide-menu ms-2 ps-1">Account</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                    <div class="pb-3 options text-nowrap"></div>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <div class="body-wrapper">
            <!-- Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <div class="container-fluid">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item d-block d-xl-none">
                                <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse"
                                    href="javascript:void(0)">
                                    <i class="ti ti-menu-2"></i>
                                </a>
                            </li>
                            <li class="nav-item notification-wrapper">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                                    <i class="ti ti-bell-ringing"></i>
                                    <div class="notification bg-primary rounded-circle"></div>
                                </a>
                                <div class="welcome-message">
                                    <h5 class="mb-0">Welcome back! {{ Auth::user()->name }}</h5>
                                    <p id="current-time" class="mb-0">{{ $tgl }}</p>
                                </div>
                            </li>
                        </ul>
                        <ul class="navbar-nav ms-auto align-items-center">
                            <li class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="../assets/images/profile/user1.jpg" alt="" width="35" height="35"
                                        class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="/logout"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block shadow-none">Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- Header End -->
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

    </div>



    <!-- Load jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <!-- Load DataTables -->
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>

    <!-- Load other scripts -->
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/sidebarmenu.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    @yield('scripts')

    <script>
        function validateUsername() {
            const usernameInput = document.getElementById('username');
            const usernameError = document.getElementById('usernameError');
            const username = usernameInput.value;

            if (username.includes(' ')) {
                usernameError.style.display = 'block';
            } else {
                usernameError.style.display = 'none';
            }
        }

    </script>

    {{-- guest detail by dept currren --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dtlGuestModal = document.getElementById('dtlGuest');
            dtlGuestModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const departmentId = button.getAttribute('data-user-id');

                fetch(`/guests-by-department/${departmentId}`)
                    .then(response => response.json())
                    .then(data => {
                        const guestList = document.getElementById('guestListCurrent');
                        guestList.innerHTML = '';

                        data.guests.forEach(guest => {
                            const listItem = document.createElement('li');
                            listItem.textContent =
                                `${guest.institution} (Total : ${data.count})`; // Gantilah dengan field yang sesuai
                            guestList.appendChild(listItem);
                        });
                    });
            });
        });

    </script>


    {{-- guest detail by dept lastmont --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dtGuestModal = document.getElementById('dtGuest');
            dtGuestModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const departmentId = button.getAttribute('data-user-id');

                fetch(`/guests-by-department-last-month/${departmentId}`)
                    .then(response => response.json())
                    .then(data => {
                        const guestList = document.getElementById('guestListLast');
                        guestList.innerHTML = '';

                        data.guests.forEach(guest => {
                            const listItem = document.createElement('li');
                            listItem.textContent =
                                `${guest.institution} (Total : ${data.count})`; // Gantilah dengan field yang sesuai
                            guestList.appendChild(listItem);
                        });
                    });
            });
        });

    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dtlGuestModal = document.getElementById('dtGuest');
            dtlGuestModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const departmentId = button.getAttribute('data-user-id');

                fetch(`/guest-by-department/${departmentId}`)
                    .then(response => response.json())
                    .then(data => {
                        const guestList = document.getElementById('guestList');
                        // const guestCount = document.getElementById('guestCount');
                        guestList.innerHTML = '';
                        // guestCount.innerHTML = '';

                        data.guests.forEach(guest => {
                            const listItem = document.createElement('li');
                            listItem.textContent =
                                `${guest.institution} (Total : ${data.count})`; // Gantilah dengan field yang sesuai
                            guestList.appendChild(listItem);
                        });

                        // const countElement = document.createElement('p');
                        // countElement.textContent = `Total guests: ${data.count}`;
                        // guestCount.appendChild(countElement);
                    });
            });
        });

    </script>



    {{-- select 2 --}}
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                placeholder: 'Pilih',
                tags: true,
                allowClear: true,
                createTag: function (params) {
                    var term = $.trim(params.term);
                    if (term === '') {
                        return null;
                    }
                    return {
                        id: term,
                        text: term,
                        newTag: true // add additional parameters
                    };
                }
            });
        });

    </script>

    {{-- check unique --}}
    {{-- <script>
        // Memantau input saat diketik untuk username
        document.getElementById('accountUsername').addEventListener('input', function () {
            var usernameInput = this.value.trim();

            // Hanya lakukan validasi jika ada nilai pada input
            if (usernameInput !== '') {
                validateField('username', usernameInput);
            } else {
                // Jika input username kosong, sembunyikan pesan kesalahan
                $('#username-error').text('').hide();
            }
        });

        // Memantau input saat diketik untuk email
        document.getElementById('accountEmail').addEventListener('input', function () {
            var emailInput = this.value.trim();

            // Hanya lakukan validasi jika ada nilai pada input
            if (emailInput !== '') {
                validateField('email', emailInput);
            } else {
                // Jika input email kosong, sembunyikan pesan kesalahan
                $('#email-error').text('').hide();
            }
        });

        // Fungsi untuk memvalidasi field (username atau email) secara dinamis
        function validateField(field, value) {
            // Mengirimkan request AJAX ke backend untuk memeriksa validitas
            $.ajax({
                url: '{{ route('
                check.unique ') }}', // Menggunakan route yang sudah didefinisikan di Laravel
                type: 'POST',
                data: {
                    field: field,
                    value: value
                },
                success: function (response) {
                    if (response.error) {
                        // Jika field sudah ada dalam database, tampilkan pesan kesalahan
                        $('#' + field + '-error').text(response.message).show();
                    } else {
                        // Jika field tersedia, sembunyikan pesan kesalahan
                        $('#' + field + '-error').text('').hide();
                    }
                }
            });
        }

    </script> --}}

    {{-- input validation --}}
    <script>
        document.getElementById('nik').addEventListener('input', function (e) {
            const input = e.target;
            const maxLength = 16;
            const validationMessage = document.getElementById('validation-message-nik');

            // Check if the input value length exceeds maxLength
            if (input.value.length > maxLength) {
                input.value = input.value.slice(0, maxLength); // Trim the input value to maxLength
            }

            // Show or hide validation message based on input length
            if (input.value.length < maxLength) {
                validationMessage.style.display = 'block';
                input.setCustomValidity('NIK harus 16 digit');
            } else {
                validationMessage.style.display = 'none';
                input.setCustomValidity(''); // Clear custom validity
            }
        });

    </script>

    <!-- Modal guest detail -->
    <script>
        $('#detailModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var userId = button.data('user-id'); // Extract user ID from data-* attributes

            // AJAX request to get user data
            $.ajax({
                url: '/guest-detail',
                type: 'GET',
                data: {
                    user_id: userId
                },
                success: function (response) {
                    // Fill input elements
                    $('#detailNIKInput').val(response.nik);
                    $('#detailFullNameInput').val(response.full_name);
                    $('#detailAddressInput').val(response.address);
                    $('#detailInstitutionInput').val(response.institution);
                    $('#detailPhoneNumberInput').val(response.phone_number);
                    $('#detailNumberOfPeopleInput').val(response.number_of_people);
                    $('#detailJanjiTemuInput').val(response.janji_temu);

                    // Fill text elements
                    $('#detailFullName').text(response.full_name);
                    $('#detailCheckInTime').text(response.check_in_time);
                    $('#detailCheckOutTime').text(response.check_out_time);
                    $('#detailAddress').text(response.address);
                    $('#detailInstitution').text(response.institution);
                    $('#detailNumberOfPeople').text(response.number_of_people);
                    $('#detailPhoneNumber').text(response.phone_number);
                    $('#detailNIK').text(response.nik);
                    $('#detailStatus').text(response.status);
                    $('#detailInputBy').text(response.inputBy);
                    $('#detailValidator').text(response.validator);
                    $('#detailJanjiTemu').text(response.janji_temu);

                    // Clear existing purposes
                    $('#purposesContainer').empty();

                    // Check if purposes exist and if more than one
                    if (response.purposes && response.purposes.length > 0) {
                        // Show the purpose-related fields
                        $('.purpose-details').removeClass('hidden');

                        // Fill the purpose-related fields
                        response.purposes.forEach(function (purpose, index) {
                            var purposeHTML = `
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label for="pic" class="form-label">PIC</label>
                                    <input type="text" class="form-control text-uppercase" value="${purpose.pic}"readonly>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label for="department" class="form-label">Departemen</label>
                                    <input type="text" class="form-control text-uppercase" value="${purpose.department}"readonly>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="purpose" class="form-label">Keperluan</label>
                                    <textarea class="form-control text-uppercase" readonly>${purpose.purpose}</textarea>
                                </div>
                            </div>
                        </div>
                    `;
                            $('#purposesContainer').append(purposeHTML);
                        });
                    } else {
                        // Hide the purpose-related fields
                        $('.purpose-details').addClass('hidden');
                    }
                },
                error: function (xhr) {
                    // Handle error
                    console.log(xhr.responseText);
                }
            });
        });

    </script>

    <!-- nik hide -->
    <script>
        $(document).ready(function () {
            $('#toggleNIK').mousedown(function () {
                $('#detailNIKInput').attr('type', 'text');
                $('#toggleNIK i').removeClass('bi-eye').addClass('bi-eye-slash');
            });
    
            $('#toggleNIK').mouseup(function () {
                $('#detailNIKInput').attr('type', 'password');
                $('#toggleNIK i').removeClass('bi-eye-slash').addClass('bi-eye');
            });
    
            $('#toggleNIK').mouseleave(function () {
                $('#detailNIKInput').attr('type', 'password');
                $('#toggleNIK i').removeClass('bi-eye-slash').addClass('bi-eye');
            });
        });
    </script>

    <!-- delete -->
    <script>
        function deleteUser(event, userId) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/users/' + userId,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            // Handle sukses hapus data
                            Swal.fire('Deleted!', 'Data telah dihapus.', 'success');
                            // Tambahkan kode untuk reload halaman atau update tampilan data sesuai kebutuhan
                        },
                        error: function (xhr) {
                            // Handle error
                            Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                        }
                    });

                }
            });
        }

    </script>

    <!-- password config -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const passwordIcon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('bi-eye');
                passwordIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('bi-eye-slash');
                passwordIcon.classList.add('bi-eye');
            }
        });

        document.getElementById('toggleNewPassword').addEventListener('click', function () {
            const newPasswordInput = document.getElementById('newPassword');
            const newPasswordIcon = this.querySelector('i');

            if (newPasswordInput.type === 'password') {
                newPasswordInput.type = 'text';
                newPasswordIcon.classList.remove('bi-eye');
                newPasswordIcon.classList.add('bi-eye-slash');
            } else {
                newPasswordInput.type = 'password';
                newPasswordIcon.classList.remove('bi-eye-slash');
                newPasswordIcon.classList.add('bi-eye');
            }
        });

    </script>

    <!-- uppercase text input -->
    <script>
        document.querySelectorAll('.text-uppercase').forEach(function (input) {
            input.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        });

    </script>

    <!-- modal-manage-account -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const manageButtons = document.querySelectorAll('a[data-bs-target="#manageAccountModal"]');
            let selectedUserId = null;

            manageButtons.forEach(button => {
                button.addEventListener('click', function () {
                    selectedUserId = this.getAttribute('data-user-id');
                    //console.log(selectedUserId);

                    // Fetch and populate account information
                    fetch(`/show-modal?user_id=${selectedUserId}`) // Use the defined route
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('accountName').value = data.name;
                            document.getElementById('accountUsername').value = data
                                .username;
                            document.getElementById('accountEmail').value = data.email;
                            document.getElementById('accountRole').value = data.role === 1 ?
                                'Receptionist' : 'Security';
                            document.getElementById('userId').value = data
                                .id; // Set user ID in the hidden input field
                        })
                        .catch(error => {
                            console.error('Error fetching account data:', error);
                        });
                });
            });

            const manageForm = document.getElementById('manageAccountForm');
            manageForm.addEventListener('submit', function (event) {
                event.preventDefault();

                const formData = new FormData(this);

                // Send password reset request
                fetch(`/reset-password`, { // Use the defined route
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Password reset successful!');
                            $('#manageAccountModal').modal('hide');
                        } else {
                            alert('Password reset failed.');
                        }
                    })
                    .catch(error => {
                        console.error('Error resetting password:', error);
                    });
            });
        });

    </script>

    <!-- current time -->
    <script>
        function updateTime() {
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: 'Asia/Jakarta'
            };
            const now = new Date().toLocaleDateString('id-ID', options);
            document.getElementById('current-time').innerText = now;
        }

        // Update time immediately
        updateTime();

        // Update time every second
        setInterval(updateTime, 1000);

    </script>

    <!-- Initialize DataTable -->
    <script>
        $(document).ready(function () {
            $('#guests-table').DataTable();
        });

    </script>

    <script>
        $(document).ready(function () {
            $('#account-table').DataTable();
        });

    </script>

    <!-- validate data -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('validate-form').addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent the default form submission

                Swal.fire({
                    title: 'Anda yakin validasi data?',
                    text: "Tindakan ini tidak bisa dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, validasi!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, submit the form programmatically
                        this.submit();
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('checkout-form').addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent the default form submission

                Swal.fire({
                    title: 'checkout guest',
                    text: "Tindakan ini tidak bisa dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, checkout!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, submit the form programmatically
                        this.submit();
                    }
                });
            });
        });

    </script>

    <!-- Display SweetAlert notifications -->
    <script>
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('
            success ') }}',
            showConfirmButton: false,
            timer: 1500
        });
        @elseif(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('
            error ') }}',
            showConfirmButton: true,
        });
        @endif

    </script>

</body>

</html>
