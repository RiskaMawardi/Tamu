@extends('security.dashboard')
@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Guest List</h5>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <div class="table-responsive">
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
                                        @if(Auth::user()->role)
                                        <th>Validator</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                        @else
                                        <th>Validator</th>
                                        <th>Status</th>
                                        @endif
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
                                        @if(Auth::user()->role)
                                        <td>
                                            @if($guest->validator)
                                            {{ $guest->validator }}
                                            @else
                                            -
                                            @endif
                                        </td>

                                        <td>
                                            @if($guest->status == '0')
                                            -
                                            @elseif($guest->status == '1')
                                            Tamu tervalidasi
                                            @else
                                            Tamu Checkout
                                            @endif
                                        </td>

                                        <td>
                                            <div class="align-items-center">
                                                @if($guest->status == '0')
                                                <form method="POST" action="{{route('validate')}}" id="validate-form">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{$guest->id}}">
                                                    <input type="submit" value="Validasi"
                                                        class="btn btn-primary me-3 mt-2">
                                                </form>

                                                @elseif($guest->status == '1')

                                                <form method="POST" action="{{route('checkout')}}" id="checkout-form">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{$guest->id}}">
                                                    <input type="submit" value="checkout"
                                                        class="btn btn-danger me-3 mt-2">
                                                </form>
                                                @else

                                                <p>-</p>

                                                @endif
                                            </div>
                                        </td>

                                        @else

                                        <td>
                                            @if($guest->validator)
                                            {{ $guest->validator }}
                                            @else
                                            -
                                            @endif
                                        </td>

                                        <td>
                                            @if($guest->status == '0')
                                            -
                                            @elseif($guest->status == '1')
                                            Tamu tervalidasi
                                            @else
                                            Tamu Checkout
                                            @endif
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
    </div>
</div>

@endsection
