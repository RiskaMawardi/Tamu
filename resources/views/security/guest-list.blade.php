@extends('security.dashboard')
@section('content')



<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-body p-4">
                <div class="d-flex mb-4 justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Account</h5>
                    <div class="dropdown">
                        <button id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false"
                            class="rounded-circle btn-transparent rounded-circle btn-sm px-1 btn shadow-none">
                            <i class="ti ti-dots-vertical fs-7 d-block"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li>
                                <a class="dropdown-item" href="#">Another action</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">Something else here</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="table-responsive" data-simplebar>
                    <table id="guests-table" class="table table-borderless align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Instansi</th>
                                <th>Keperluan</th>
                                <th>PIC</th>
                                <th>Janji Temu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                                <!-- <th>Di input oleh</th>
                                        @if(Auth::user()->role)
                                       
                                        
                                        @else
                                        
                                        <th>Status</th>
                                        @endif -->

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $guest)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $guest->nik }}</td>
                                <td>{{ $guest->full_name }}</td>
                                <td>{{ $guest->institution }}</td>
                                <td>{{ $guest->purpose }}</td>
                                <td>{{ $guest->pic }}</td>
                                <td><span class="badge bg-light-info rounded-pill text-info px-3 py-2 fs-3">
                                        {{$guest->janji_temu}}
                                    </span></td>
                                <!-- <td>{{ $guest->inputBy }}</td> -->
                                @if(Auth::user()->role)
                                <!-- <td>
                                            @if($guest->validator)
                                            {{ $guest->validator }}
                                            @else
                                            -
                                            @endif
                                        </td> -->

                                <td>
                                    @if($guest->status == '0')
                                    -
                                    @elseif($guest->status == '1')
                                    <span class="badge bg-light-success rounded-pill text-success px-3 py-2 fs-3">
                                        Tamu Tervalidasi
                                    </span>
                                    @else
                                    <span class="badge bg-light-danger rounded-pill text-danger px-3 py-2 fs-3">
                                        Tamu Checkout
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="align-items-center">
                                        @if($guest->status == '0')
                                        <form method="POST" action="{{route('validate')}}" id="validate-form">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$guest->id}}">
                                            <input type="submit" value="Validasi" class="btn btn-primary me-3 mt-2">
                                        </form>

                                        <a href="#" class="btn bg-light-danger rounded-pill text-danger px-3 py-2 fs-3 ti ti-search p-3"
                                             data-bs-toggle="modal" data-bs-target="#detailModal" data-user-id="{{ $guest->id }}"></a>

                                        @elseif($guest->status == '1')

                                        <form method="POST" action="{{route('checkout')}}" id="checkout-form">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$guest->id}}">
                                            <input type="submit" value="checkout" class="btn btn-danger me-3 mt-2">
                                        </form>

                                        <a href="#" class="btn bg-light-danger rounded-pill text-danger px-3 py-2 fs-3 ti ti-search p-3"
                                             data-bs-toggle="modal" data-bs-target="#detailModal" data-user-id="{{ $guest->id }}"></a>
                                        @else

                                        <p>-</p>

                                        @endif
                                    </div>
                                </td>

                                @else

                                <!-- <td>
                                            @if($guest->validator)
                                            {{ $guest->validator }}
                                            @else
                                            -
                                            @endif
                                        </td> -->

                                <td>
                                    @if($guest->status == '0')
                                    -
                                    @elseif($guest->status == '1')
                                    <span class="badge bg-light-success rounded-pill text-success px-3 py-2 fs-3">
                                        Tamu Tervalidasi
                                    </span>
                                    @else
                                    <span class="badge bg-light-danger rounded-pill text-danger px-3 py-2 fs-3">
                                        Tamu Checkout
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#" class="btn bg-light-danger rounded-pill text-danger px-3 py-2 fs-3 ti ti-search p-3"
                                             data-bs-toggle="modal" data-bs-target="#detailModal" data-user-id="{{ $guest->id }}"></a>

                                </td>

                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal detail user -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Guest</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Guest Information -->
                <p>
                    Full Name: <span id="detailFullName"></span> <br>
                    Check-in Time: <span id="detailCheckInTime"></span> <br>
                    Check-out Time: <span id="detailCheckOutTime"></span> <br>
                    Address: <span id="detailAddress"></span> <br>
                    Institution: <span id="detailInstitution"></span> <br>
                    Number of People: <span id="detailNumberOfPeople"></span> <br>
                    Phone Number: <span id="detailPhoneNumber"></span> <br>
                    NIK: <span id="detailNIK"></span> <br>
                    Purpose: <span id="detailPurpose"></span> <br>
                    PIC: <span id="detailPIC"></span> <br>
                    Department: <span id="detailDepartment"></span> <br>
                    Status: <span id="detailStatus"></span> <br>
                    Input By: <span id="detailInputBy"></span> <br>
                    Validator: <span id="detailValidator"></span> <br>
                    Janji Temu: <span id="detailJanjiTemu"></span> <br>
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
