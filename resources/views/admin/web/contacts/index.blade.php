@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between mb-3">
            <h4>Contact Pages</h4>
            {{-- <a href="{{ route('admin.contacts.create') }}" class="btn btn-primary">
                Add Contact
            </a> --}}
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email ?? '—' }}</td>
                        <td>{{ $contact->phone ?? '—' }}</td>
                        <td>{{ $contact->message ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $contacts->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
