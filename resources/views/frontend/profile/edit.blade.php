@extends('frontend.layouts.master')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fb;
        }

        /* NAVBAR */
        /* .navbar {
                                    background: #1d2636;
                                    color: #fff;
                                    padding: 16px;
                                    text-align: center;
                                    font-size: 20px;
                                    font-weight: 600;
                                } */

        /* CONTAINER */
        .modify {
            max-width: 850px;
            margin: 105px auto;
            padding: 0 15px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 5px solid #a70a29;
            margin-top:-105px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        /* FORM */
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 18px;
            align-items: center;
        }

        label {
            min-width: 200px;
            font-size: 14px;
            font-weight: 500;
        }

        /* INPUT */
        input,
        select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: #fafafa;
        }

        input:focus,
        select:focus {
            border-color: #a70a29;
            outline: none;
        }

        /* PHONE */
        .phone-group {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .phone-line {
            display: flex;
            gap: 10px;
        }

        .country-box {
            padding: 8px 10px;
            background: #eee;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }



        /* BUTTON */
        .btn-wrap {
            text-align: center;
            margin-top: 30px;
        }

        button {
            background: #a70a29;
            color: #fff;
            border: none;
            padding: 14px 50px;
            border-radius: 30px;
            cursor: pointer;
        }

        /* MOBILE */
        @media(max-width:768px) {

            .form-row {
                flex-direction: column;
                align-items: flex-start;
            }

            label {
                min-width: 100%;
            }

            button {
                width: 100%;
            }

        }
    </style>

                 <!-- ============================ Page Title Start================================== -->
    <div class="page-title" style="background:#f4f4f4 url({{ asset('frontend/img/bg.webp') }});" data-overlay="5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">

                    <div class="breadcrumbs-wrap position-relative z-1">
                        {{-- <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page">Modify Profile</li>
                        </ol> --}}
                        {{-- <h2 class="breadcrumb-title"></h2> --}}
                        <h2>Modify Profile</h2>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- ============================ Page Title End ================================== -->



    {{-- <div class="navbar">RENTUP</div> --}}

    <div class="container modify">
        <div class="card">
            @if (session('success'))
                <div style="color: green; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif

            <h2>Modify Profile</h2>

            <form action="{{ route('modifyprofile.update') }}" method="POST">
                @csrf

                <div class="row form-row">
                    <label>You are*</label>
                    <select name="user_type">
                        <option value="Dealer" {{ auth('customer')->user()->user_type == 'Dealer' ? 'selected' : '' }}>Dealer
                        </option>
                        <option value="Owner" {{ auth('customer')->user()->user_type == 'Owner' ? 'selected' : '' }}>Owner
                        </option>
                        <option value="Buyer" {{ auth('customer')->user()->user_type == 'Buyer' ? 'selected' : '' }}>Buyer
                        </option>
                        <option value="Agent" {{ auth('customer')->user()->user_type == 'Agent' ? 'selected' : '' }}>Agent
                        </option>
                        <option value="Builder" {{ auth('customer')->user()->user_type == 'Builder' ? 'selected' : '' }}>
                            Builder
                        </option>
                    </select>
                </div>

                <div class="row form-row">
                    <label>Full Name*</label>
                    <input type="text" name="name" value="{{ $user->name }}">
                </div>

                <div class="row form-row">
                    <label>Email*</label>
                    <input type="email" name="email" value="{{ $user->email }}">
                </div>

                <div class="row form-row">
                    <label>Phone*</label>

                    <div class="phone-group">
                        <div class="phone-line">
                            <div class="country-box">
                                <img src="https://flagcdn.com/w20/in.png"> +91
                            </div>
                            <input type="text" name="phone" value="{{ $user->phone }}">
                        </div>
                    </div>
                </div>

                <div class="btn-wrap">
                    <button type="submit">Save Profile</button>
                </div>

            </form>

        </div>
    </div>
@endsection
