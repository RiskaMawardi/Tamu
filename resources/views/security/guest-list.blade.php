@extends('security.dashboard')
@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Guest List</h5>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <table id="guests-table" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Instansi</th>
                                    <th>Keperluan</th>
                                    <th>PIC</th>
                                    <th>Janji Temu</th>
                                    <th>Di input oleh</th>
                                    <th>Validator</th>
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
                                    <td>{{ $guest->janji_temu }}</td>
                                    <td>{{ $guest->inputBy }}</td>
                                    @if($guest->validator)
                                    <td>{{ $guest->validator }}</td>
                                    @else
                                    <td>-</td>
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
</div>



@endsection
