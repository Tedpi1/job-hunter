@extends('layout.layout')

@section('content')

<div class="container">

    <h2>Verify Your Email Address</h2>

    <p>
        Thank you for registering with Job Hunter.
        Before accessing your dashboard, please verify
        your email address using the link we sent you.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success">
            A new verification link has been sent to your email.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <button type="submit">
            Resend Verification Email
        </button>
    </form>

</div>

@endsection
