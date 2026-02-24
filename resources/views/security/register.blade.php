@extends('security.dashboard')
@section('content')

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Register Forms</h5>
                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('registerStore') }}">
                                @csrf
                                <!-- Laravel CSRF token for security -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="nik" class="form-label">Name</label>
                                            <select class="form-control select2"
                                                id="name" name="name" required>
                                                <option value="">Choose name</option>
                                                @foreach($employees as $employe)
                                                
                                                <option value="{{ $employe->Name }}">
                                                    {{ $employe->Name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input class="form-control" id="username" name="username" oninput="validateUsername()">
                                            <div id="usernameError" style="color: red; display: none; font-size:10px"
                                            class="mt-1">*Username tidak boleh mengandung spasi</div>
                                            <div id="usernameErrorhh" class="text-danger mt-2" style="display: none;">Username tidak boleh mengandung spasi</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="password"
                                                    name="password">
                                                <span class="input-group-text" id="togglePassword">
                                                    <i class="bi bi-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label for="role" class="form-label">Role</label>
                                            <select class="form-select" name="role" id="role">
                                                <option value="1">Receptionist</option>
                                                <option value="0">Security</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <button type="submit" class="btn btn-primary">Register</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-body p-4">
                <div class="d-flex mb-4 justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Account</h5>
                   
                </div>

                <div class="table-responsive" data-simplebar>
                    <table id="account-table" class="table table-borderless align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col">Username</th>
                                <th scope="col">Role</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $datas)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-4">
                                            @if(isset($datas->photo))
                                                <img src="{{ $datas->photo }}" width="50" class="rounded-circle" />
                                            @else
                                                <img src="../assets/images/profile/user1.jpg" width="50" class="rounded-circle" alt="Default Profile Photo" />
                                            @endif
                                            
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bolder">{{$datas->name}}</h6>
                                           
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <p class="fs-3 fw-normal mb-0">{{$datas->username}}</p>
                                </td>
                                <td>
                                    @if($datas->role)
                                    <span class="badge bg-light-warning rounded-pill text-warning px-3 py-2 fs-3">
                                        Receptionist
                                    </span>
                                    @else
                                    <span class="badge bg-light-success rounded-pill text-success px-3 py-2 fs-3">
                                        Security
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#" class="btn bg-light-info rounded-pill text-info px-3 py-2 fs-3"
                                        data-bs-toggle="modal" data-bs-target="#manageAccountModal"
                                        data-user-id="{{ $datas->id }}">Manage</a>

                                    <a href="#"
                                        class="btn bg-light-danger rounded-pill text-danger px-3 py-2 fs-3 ti ti-trash p-3"
                                        onclick="deleteUser(event, {{ $datas->id }})"></a>
                                </td>

                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="manageAccountModal" tabindex="-1" aria-labelledby="manageAccountModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="manageAccountModalLabel">Manage Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Account Information -->
                <form id="manageAccountForm" method="POST">
                    @csrf
                    <input type="hidden" id="userId" name="user_id">
                    <div class="mb-3">
                        <label for="accountName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="accountName" name="name" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="accountUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="accountUsername" name="username" readonly>
                       
                        <div id="username-error" style="color: red; display: none; font-size: 10px;" class="mt-1"></div>
                        
                    </div>
                    <div class="mb-3">
                        <label for="accountEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="accountEmail" name="email" readonly>
                        <div id="email-error" style="color: red; display: none; font-size: 10px;" class="mt-1"></div>
                    </div>
                    <div class="mb-3">
                        <label for="accountRole" class="form-label">Role</label>
                        <input type="text" class="form-control" id="accountRole" name="role" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="newPassword" name="password">
                            <span class="input-group-text" id="toggleNewPassword">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
</div>




@endsection
