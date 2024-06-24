@extends('security.dashboard')
@section('content')

<div class="col-lg-8 d-flex align-items-stretch">
    <div class="card w-100">
        <div class="card-body p-4">
            <div class="d-flex mb-4 justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Guests in this month</h5>
            </div>
            <div class="table-responsive" data-simplebar>
                <table class="table table-borderless align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th scope="col">Nama Perusahaan</th>
                            <th scope="col">Departemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guestsThisMonth as $guest)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-4">
                                        <img src="../assets/images/profile/user1.jpg" width="50" class="rounded-circle" alt="" />
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bolder">{{ $guest->institution }}</h6>
                                        
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="fs-3 fw-normal mb-0">{{ $guest->department ?? 'N/A' }}</p>
                            </td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="2">
                                <h6 class="mb-1 fw-bolder">Total Guests: {{ $guestsThisMonth->count() }}</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-8 d-flex align-items-stretch">
    <div class="card w-100">
        <div class="card-body p-4">
            <div class="d-flex mb-4 justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Guests in last month</h5>
            </div>
            <div class="table-responsive" data-simplebar>
                <table class="table table-borderless align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th scope="col">Nama Perusahaan</th>
                            <th scope="col">Departemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guestsLastMonth as $guest)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-4">
                                        <img src="../assets/images/profile/user1.jpg" width="50" class="rounded-circle" alt="" />
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bolder">{{ $guest->institution }}</h6>
                                       
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="fs-3 fw-normal mb-0">{{ $guest->department ?? 'N/A' }}</p>
                            </td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="2">
                                <h6 class="mb-1 fw-bolder">Total Guests: {{ $guestsLastMonth->count() }}</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
