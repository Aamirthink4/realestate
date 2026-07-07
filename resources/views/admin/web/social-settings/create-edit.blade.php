@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4>Social Settings</h4>

    <form method="POST" action="{{ route('admin.social-settings.update') }}">
        @csrf

        <div class="row">

            {{-- Facebook --}}
            <div class="col-md-6 mb-3">
                <label>Facebook URL</label>
                <input type="text" name="facebook" class="form-control"
                       value="{{ old('facebook', $social->facebook) }}">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox"
                           name="facebook_status" value="1"
                           {{ $social->facebook_status ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>

            {{-- Instagram --}}
            <div class="col-md-6 mb-3">
                <label>Instagram URL</label>
                <input type="text" name="instagram" class="form-control"
                       value="{{ old('instagram', $social->instagram) }}">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox"
                           name="instagram_status" value="1"
                           {{ $social->instagram_status ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>

            {{-- Twitter --}}
            <div class="col-md-6 mb-3">
                <label>Twitter URL</label>
                <input type="text" name="twitter" class="form-control"
                       value="{{ old('twitter', $social->twitter) }}">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox"
                           name="twitter_status" value="1"
                           {{ $social->twitter_status ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>

            {{-- YouTube --}}
            <div class="col-md-6 mb-3">
                <label>YouTube URL</label>
                <input type="text" name="youtube" class="form-control"
                       value="{{ old('youtube', $social->youtube) }}">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox"
                           name="youtube_status" value="1"
                           {{ $social->youtube_status ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>

        </div>

        <button class="btn btn-primary">Save Settings</button>
    </form>
</div>
@endsection
