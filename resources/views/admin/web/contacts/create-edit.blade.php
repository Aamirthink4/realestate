@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4>{{ isset($contact) ? 'Edit Contact' : 'Add Contact' }}</h4>

    <form method="POST"
          action="{{ isset($contact)
                ? route('admin.contacts.update', $contact->id)
                : route('admin.contacts.store') }}">

        @csrf
        @isset($contact) @method('PUT') @endisset

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $contact->title ?? '') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $contact->email ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone', $contact->phone ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control"
                       value="{{ old('whatsapp', $contact->whatsapp ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Support Email</label>
                <input type="email" name="support_email" class="form-control"
                       value="{{ old('support_email', $contact->support_email ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Enquiry Email</label>
                <input type="email" name="enquiry_email" class="form-control"
                       value="{{ old('enquiry_email', $contact->enquiry_email ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Address</label>
                <input type="text" name="address" class="form-control"
                       value="{{ old('address', $contact->address ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea name="description" rows="3"
                          class="form-control">{{ old('description', $contact->description ?? '') }}</textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label>Google Map (iframe)</label>
                <textarea name="google_map" rows="3"
                          class="form-control">{{ old('google_map', $contact->google_map ?? '') }}</textarea>
            </div>

            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $contact->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>

        </div>

        <button class="btn btn-primary">
            {{ isset($contact) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
