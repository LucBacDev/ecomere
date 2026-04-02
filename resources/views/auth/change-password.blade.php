@extends('frontend.layout')

@section('title', 'Change Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Change Password</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('password.update') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               id="current_password" name="current_password" required>
                        @error('current_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required>
                        <small class="form-text text-muted d-block mt-2">
                            <strong>Requirements:</strong>
                            <ul class="mb-0 ps-3">
                                <li id="length-check">At least 8 characters</li>
                                <li id="different-check">Different from current password</li>
                            </ul>
                        </small>
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                               id="password_confirmation" name="password_confirmation" required>
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" id="submitBtn">Update Password</button>
                    <a href="{{ route('frontend.products.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const currentPasswordInput = document.getElementById('current_password');
        const confirmInput = document.getElementById('password_confirmation');
        const lengthCheck = document.getElementById('length-check');
        const differentCheck = document.getElementById('different-check');

        function updateIndicators() {
            const passLength = passwordInput.value.length >= 8;
            const isDifferent = passwordInput.value !== currentPasswordInput.value && 
                               currentPasswordInput.value.length > 0;

            // Update visual indicators with strikethrough effect
            if (passLength) {
                lengthCheck.style.color = 'green';
                lengthCheck.style.textDecoration = 'line-through';
            } else {
                lengthCheck.style.color = 'inherit';
                lengthCheck.style.textDecoration = 'none';
            }

            if (isDifferent) {
                differentCheck.style.color = 'green';
                differentCheck.style.textDecoration = 'line-through';
            } else {
                differentCheck.style.color = 'inherit';
                differentCheck.style.textDecoration = 'none';
            }
        }

        // Attach event listeners for visual feedback only
        passwordInput.addEventListener('input', updateIndicators);
        currentPasswordInput.addEventListener('input', updateIndicators);
    });
</script>
@endsection
