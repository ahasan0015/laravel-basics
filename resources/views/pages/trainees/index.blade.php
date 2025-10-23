@extends("layout.nav")

@section('title', 'trainee Page')

@section('content')

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Country</th>
                <th>Action</th>
            </tr>
        </thead>  <!-- Moved outside tbody -->
        <tbody>
            @foreach ($trainees as $item )
            <tr>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['email'] }}</td>
                <td>{{ $item['phone'] }}</td>
                <td>{{ $item['country'] }}</td>
                {{-- Uncomment and fix the badge if you want to show status --}}
                {{-- <td>
                    <span class="badge bg-{{ $item['is_active'] ? 'success' : 'danger' }}">
                        {{ $item['is_active'] ? 'Active' : 'Inactive' }}
                    </span>
                </td> --}}
                <td>
                    {{-- <x-button bg="dark" href="trainees/{{ $item['id'] }}" class="btn-btn-primary">
                        View
                    </x-button> --}}
                    <a href="trainees/{{ $item['id'] }}">Details</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection