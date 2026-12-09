<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>18+ Age Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Age Verification (18+)</h5>
                    <span class="badge bg-danger">18+</span>
                </div>

                <div class="card-body p-4">
                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $googleIdentity = session('age_google_identity');
                        $maxDob = now()->subYears(18)->toDateString();
                    @endphp

                    @if (!$googleIdentity)
                        {{-- Step 1: Google Sign-In --}}
                        <p class="text-muted">
                            To access age-restricted content, first verify your Google account and then confirm your date of birth.
                        </p>

                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('age.google.redirect') }}" class="btn btn-primary btn-lg">
                                Continue with Google
                            </a>
                        </div>
                    @else
                        {{-- Step 2: Date of Birth Verification --}}
                        <div class="alert alert-info py-2">
                            <strong>Google Account Verified:</strong><br>
                            {{ $googleIdentity['name'] ?? 'Google User' }} ({{ $googleIdentity['email'] }})
                        </div>

                        <form method="POST" action="{{ route('age.dob.verify') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input
                                    type="date"
                                    id="date_of_birth"
                                    name="date_of_birth"
                                    class="form-control @error('date_of_birth') is-invalid @enderror"
                                    value="{{ old('date_of_birth') }}"
                                    max="{{ $maxDob }}"
                                    required
                                >
                                <div class="form-text">
                                    You must be 18 or older (born on or before {{ $maxDob }}).
                                </div>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    Verify Age
                                </button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('age.reset') }}" class="mt-3 text-center">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-secondary">
                                Use a different Google account / Reset
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>