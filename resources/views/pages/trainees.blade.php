@extends('layout.nav')
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Country</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>  <!-- Moved outside tbody -->
        <tbody>
            @foreach ($trainees as $item )
            <tr>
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
                    <x-button bg="dark" herf="/trainees/{{ $item['name'] }}">
                        View
                    </x-button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
