@extends('layouts.blank')

@section('content')
<div class="login-container">
    <div class="login-image">
        <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="32" cy="32" r="32" fill="#e0e7ff"/>
            <path d="M32 34c5.523 0 10-4.477 10-10s-4.477-10-10-10-10 4.477-10 10 4.477 10 10 10zm0 4c-6.627 0-20 3.314-20 10v4a2 2 0 002 2h36a2 2 0 002-2v-4c0-6.686-13.373-10-20-10z" fill="#3b82f6"/>
        </svg>
    </div>
    <div class="login-header">
        <h1>Reset Your Data</h1>
    </div>
    <div class="register-options">
        <button type="button" class="register-option" id="studentBtn">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Student
        </button>
        <button type="button" class="register-option" id="adminBtn">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Admin
        </button>
    </div>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('password.update') }}" class="login-form">
        @csrf
        <div class="form-group">
            <label for="role">Role</label>
            <input id="role" type="text" name="role_display" value="{{ ucfirst($role) }}" readonly>
            <input type="hidden" id="roleHidden" name="role" value="{{ $role }}">
        </div>
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ $name }}" 
                   pattern="[A-Za-z\s]+" 
                   title="Please enter only letters and spaces" 
                   required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ $email }}" readonly>
        </div>
        <div class="form-group">
            <label for="password">New Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button type="submit" class="login-button">Update Data</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
// Function to allow only letters and various whitespace characters on keypress
function allowOnlyLetters(event) {
    // Allow all control keys (backspace, delete, arrows, etc.)
    if (event.ctrlKey || event.altKey || event.metaKey) {
        return true;
    }
    
    // Allow specific control keys
    const allowedKeys = [8, 9, 13, 16, 17, 18, 20, 27, 37, 38, 39, 40, 46];
    if (allowedKeys.includes(event.keyCode)) {
        return true;
    }
    
    // Allow space key (keyCode 32)
    if (event.keyCode === 32) {
        return true;
    }
    
    // Check if the character is a letter or space
    const char = String.fromCharCode(event.which);
    const pattern = /[A-Za-z\s]/;
    
    if (!pattern.test(char)) {
        event.preventDefault();
        return false;
    }
    return true;
}

// Function to validate name input with Java-style spacing
function validateName(input) {
    const value = input.value;
    
    // Only clean the value if it contains invalid characters
    if (value && /[^A-Za-z\s]/.test(value)) {
        // Remove any non-letter characters except spaces
        let cleanedValue = value.replace(/[^A-Za-z\s]/g, '');
        
        // Remove multiple consecutive spaces (keep max 2)
        cleanedValue = cleanedValue.replace(/\s{3,}/g, '  ');
        
        // Trim leading and trailing spaces
        cleanedValue = cleanedValue.trim();
        
        // Update the input value
        input.value = cleanedValue;
    }
    
    // Add visual feedback
    const pattern = /^[A-Za-z\s]+$/;
    if (value && !pattern.test(value)) {
        input.classList.add('is-invalid');
    } else {
        input.classList.remove('is-invalid');
    }
    
    // Set custom validity
    if (value && !pattern.test(value)) {
        input.setCustomValidity('Please enter only letters and spaces');
    } else {
        input.setCustomValidity('');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const studentBtn = document.getElementById('studentBtn');
    const adminBtn = document.getElementById('adminBtn');
    const roleInput = document.getElementById('role');
    const roleHidden = document.getElementById('roleHidden');
    const form = document.querySelector('.login-form');
    const nameInput = document.getElementById('name');

    function setRole(role) {
        roleInput.value = role.charAt(0).toUpperCase() + role.slice(1);
        roleHidden.value = role;
        studentBtn.classList.toggle('active', role === 'student');
        adminBtn.classList.toggle('active', role === 'admin');
    }

    studentBtn.addEventListener('click', function() {
        setRole('student');
    });
    adminBtn.addEventListener('click', function() {
        setRole('admin');
    });

    // Set initial state
    setRole(roleHidden.value);

    // Add form submission validation for name field
    if (form && nameInput) {
        form.addEventListener('submit', function(e) {
            const nameValue = nameInput.value.trim();
            const pattern = /^[A-Za-z\s\t\n\r]+$/;
            
            if (nameValue && !pattern.test(nameValue)) {
                e.preventDefault();
                nameInput.focus();
                nameInput.classList.add('is-invalid');
                return false;
            }
        });
    }
});
</script>
@endsection