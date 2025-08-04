@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="mb-4">Manage Holidays</h2>

  @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form action="{{ route('holidays.store') }}" method="POST" class="mb-4">
    @csrf
    <div class="row mb-2">
      <div class="col-md-5">
        <input type="text" name="name" class="form-control" placeholder="Holiday Name" required>
      </div>
      <div class="col-md-4">
        <input type="date" name="date" class="form-control" required>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">Add Holiday</button>
      </div>
    </div>
  </form>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Holiday Name</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($holidays as $holiday)
      <tr>
        <td>{{ $holiday->name }}</td>
        <td>{{ $holiday->date->format('F d, Y') }}</td>
        <td>
          <form action="{{ route('holidays.destroy', $holiday->id) }}" method="POST"
            onsubmit="return confirm('Are you sure to delete this holiday?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection