@extends('layouts.app')
@section('title', 'Hotel')
@section('content')
<section class="content-header"><h1>Hotel <small>rooms, bookings and check-in/out</small></h1></section>
<section class="content">
  <div class="row">
    <div class="col-md-3"><div class="info-box bg-green"><div class="info-box-content"><span class="info-box-text">Available</span><span class="info-box-number">{{ $stats['available'] }}</span></div></div></div>
    <div class="col-md-3"><div class="info-box bg-red"><div class="info-box-content"><span class="info-box-text">Occupied</span><span class="info-box-number">{{ $stats['occupied'] }}</span></div></div></div>
    <div class="col-md-3"><div class="info-box bg-yellow"><div class="info-box-content"><span class="info-box-text">Arrivals</span><span class="info-box-number">{{ $stats['arrivals'] }}</span></div></div></div>
    <div class="col-md-3"><div class="info-box bg-aqua"><div class="info-box-content"><span class="info-box-text">Revenue</span><span class="info-box-number">{{ number_format($revenue, 2) }}</span></div></div></div>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">New room</h3></div>
        <div class="box-body">
          <form method="POST" action="{{ route('hms.rooms.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="room_no" class="form-control" placeholder="Room number" required></div>
            <div class="form-group"><input type="text" name="room_type" class="form-control" placeholder="Type (Deluxe, Suite…)"></div>
            <div class="form-group"><input type="number" step="0.01" name="rate" class="form-control" placeholder="Rate / night" required></div>
            <button class="btn btn-primary btn-sm">Add room</button>
          </form>
        </div>
      </div>

      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">New booking</h3></div>
        <div class="box-body">
          <form method="POST" action="{{ route('hms.bookings.store') }}">
            {{ csrf_field() }}
            <div class="form-group"><input type="text" name="guest_name" class="form-control" placeholder="Guest name" required></div>
            <div class="form-group"><input type="text" name="mobile" class="form-control" placeholder="Mobile"></div>
            <div class="form-group">
              <select name="room_id" class="form-control" required>
                <option value="">Select room</option>
                @foreach($rooms as $room)
                  <option value="{{ $room->id }}">{{ $room->room_no }} · {{ $room->room_type }} · {{ number_format($room->rate,2) }}</option>
                @endforeach
              </select>
            </div>
            <div class="row">
              <div class="col-xs-6"><input type="date" name="check_in" class="form-control" value="{{ now()->toDateString() }}" required></div>
              <div class="col-xs-6"><input type="date" name="check_out" class="form-control" value="{{ now()->addDay()->toDateString() }}" required></div>
            </div>
            <button class="btn btn-primary btn-sm" style="margin-top:8px">Create booking</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Rooms</h3></div>
        <div class="box-body table-responsive">
          <table class="table table-condensed">
            <thead><tr><th>Room</th><th>Type</th><th>Rate</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($rooms as $room)
              <tr>
                <td>{{ $room->room_no }}</td>
                <td>{{ $room->room_type }}</td>
                <td>{{ number_format($room->rate, 2) }}</td>
                <td>
                  <form method="POST" action="{{ route('hms.rooms.status', $room->id) }}">
                    {{ csrf_field() }}
                    <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                      @foreach(['available','occupied','maintenance'] as $s)
                        <option value="{{ $s }}" @if($room->status === $s) selected @endif>{{ ucfirst($s) }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-muted">No rooms yet.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title">Bookings</h3></div>
        <div class="box-body table-responsive">
          <table class="table table-striped">
            <thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($bookings as $booking)
              <tr>
                <td>{{ $booking->booking_no }}</td>
                <td>{{ $booking->guest_name }}<br><small class="text-muted">{{ $booking->mobile }}</small></td>
                <td>{{ optional($booking->room)->room_no }}</td>
                <td><small>{{ $booking->check_in->format('d M') }} → {{ $booking->check_out->format('d M') }} ({{ $booking->nights }}n)</small></td>
                <td>{{ number_format($booking->total, 2) }}</td>
                <td><span class="label {{ $booking->status === 'checked_in' ? 'label-warning' : ($booking->status === 'checked_out' ? 'label-success' : 'label-default') }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                <td>
                  @if($booking->status !== 'checked_out')
                    <form method="POST" action="{{ route('hms.bookings.advance', $booking->id) }}">
                      {{ csrf_field() }}
                      <button class="btn btn-xs btn-default">{{ $booking->status === 'booked' ? 'Check in' : 'Check out' }}</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-muted">No bookings yet.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
