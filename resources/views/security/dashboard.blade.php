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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">
    <!-- Load DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">

</head>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar" data-simplebar>
                <div class="d-flex mb-4 align-items-center justify-content-between">
                    <a href="/security/dashboard" class="text-nowrap logo-img ms-0 ms-md-1">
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
                            <a class="sidebar-link sidebar-link primary-hover-bg" href="/guest-book"
                                aria-expanded="false">
                                <span class="aside-icon p-2 bg-light-primary rounded-3">
                                    <i class="ti ti-layout-dashboard fs-7 text-primary"></i>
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
            <!--  Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse"
                                href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                                <i class="ti ti-bell-ringing"></i>
                                <div class="notification bg-primary rounded-circle"></div>
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <div class="d-flex flex-column">
                                <h5 class="mb-0">Welcome back! {{ Auth::user()->name }}</h5>
                                <p id="current-time" class="mb-0">{{ $tgl }}</p>
                            </div>
                        </li>
                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <li class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="../assets/images/profile/user1.jpg" style="margin-right: 30px;" alt=""
                                        width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">My Profile</p>
                                        </a>
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-mail fs-6"></i>
                                            <p class="mb-0 fs-3">My Account</p>
                                        </a>
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-list-check fs-6"></i>
                                            <p class="mb-0 fs-3">My Task</p>
                                        </a>
                                        <a href="/logout"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block shadow-none">Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!--  Header End -->
            <div class="container-fluid">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Load jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Load DataTables -->
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>

    <!-- Load other scripts -->
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/sidebarmenu.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <script>
        // Menggunakan jQuery untuk mengisi data pada modal saat tombol ditekan
$('#detailModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Tombol yang memunculkan modal
    var userId = button.data('user-id'); // Mengambil data user ID dari tombol
    // Ajax request untuk mendapatkan data user
    $.ajax({
        url: '/guest-detail',
        type: 'GET',
        data: { user_id: userId },
        success: function(response) {
            $('#detailFullName').text(response.full_name);
            $('#detailCheckInTime').text(response.check_in_time);
            $('#detailCheckOutTime').text(response.check_out_time);
            $('#detailAddress').text(response.address);
            $('#detailInstitution').text(response.institution);
            $('#detailNumberOfPeople').text(response.number_of_people);
            $('#detailPhoneNumber').text(response.phone_number);
            $('#detailNIK').text(response.nik);
            $('#detailPurpose').text(response.purpose);
            $('#detailPIC').text(response.pic);
            $('#detailDepartment').text(response.department);
            $('#detailStatus').text(response.status);
            $('#detailInputBy').text(response.inputBy);
            $('#detailValidator').text(response.validator);
            $('#detailJanjiTemu').text(response.janji_temu);
        },
        error: function(xhr) {
            // Handle error
            console.log(xhr.responseText);
        }
    });
});

    </script>

    <!-- uppercase text input -->
    <script>
        document.querySelectorAll('.text-uppercase').forEach(function(input) {
            input.addEventListener('input', function() {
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
                        document.getElementById('accountUsername').value = data.username;
                        document.getElementById('accountEmail').value = data.email;
                        document.getElementById('accountRole').value = data.role === 1 ? 'Receptionist' : 'Security';
                        document.getElementById('userId').value = data.id; // Set user ID in the hidden input field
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
