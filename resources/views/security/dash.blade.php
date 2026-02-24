@extends('security.dashboard')
@section('content')

<div class="col-lg-8 d-flex align-items-stretch">
    <div class="card w-100">
        <div class="card-body p-4">
            <div class="d-flex mb-4 justify-content-between align-items-center btn btn-info">
                <h5 class="mb-0 fw-bold" style="color: #ffff">Guests in this month</h5>
            </div>
            <div class="table-responsive" style="max-height: 200px; overflow-y: auto;" data-simplebar>
                <table class="table table-borderless align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th scope="col">Department</th>
                            <th scope="col">Total Tamu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guestCountsByDepartment as $guest)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    {{-- <div class="me-4">
                                        <img src="../assets/images/profile/user1.jpg" width="50" class="rounded-circle" alt="" />
                                    </div> --}}
                                    <div>
                                        <a href="#"
                                            class="text-decoration-none"
                                            data-bs-toggle="modal" data-bs-target="#dtlGuest"
                                            data-user-id="{{ $guest->department_id }}">
                                            {{ $guest->department }}
                                        </a>
                                        
                                        {{-- <h6 class="mb-1 fw-bolder">{{ $guest->department ?? 'N/A' }}</h6> --}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="fs-3 fw-normal mb-0">{{ $guest->guest_count ?? 'N/A' }}</p>
                            </td>
                        </tr>
                        @endforeach
                     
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
            <div class="d-flex mb-4 justify-content-between align-items-center btn btn-primary">
                <h5 class="mb-0 fw-bold" style="color: #ffff">Guests in last month</h5>
            </div>
            <div class="table-responsive" style="max-height: 200px; overflow-y: auto;" data-simplebar>
                <table class="table table-borderless align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th scope="col">Department</th>
                            <th scope="col">Total tamu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guestsLastMonth as $guests)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    {{-- <div class="me-4">
                                        <img src="../assets/images/profile/user1.jpg" width="50" class="rounded-circle" alt="" />
                                    </div> --}}
                                    <div>
                                        <a href="#"
                                        class="text-decoration-none"
                                        data-bs-toggle="modal" data-bs-target="#dtGuest"
                                        data-user-id="{{ $guests->department_id }}">
                                        {{ $guests->department }}
                                       
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="fs-3 fw-normal mb-0">{{ $guests->guest_count ?? 'N/A' }}</p>
                            </td>
                        </tr>
                        @endforeach
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Modal detail user for current month -->
<div class="modal fade" id="dtlGuest" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Guest by Department (Current Month)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="overflow-y: auto">
                <div class="card">
                    <div class="card-body">
                        <ul id="guestListCurrent">
                            <!-- List of guests will be appended here -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal detail user for last month -->
<div class="modal fade" id="dtGuest" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Guest by Department (Last Month)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="overflow-y: auto">
                <div class="card">
                    <div class="card-body">
                        <ul id="guestListLast">
                            <!-- List of guests will be appended here -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection
