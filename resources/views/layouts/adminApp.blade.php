<!-- Layout: Admin App -->
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Head: Meta, Title, Styles -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AMR APP</title>
    <link href="{{ asset('css/layouts.css') }}" rel="stylesheet">
    <link href="{{ asset('css/common.css') }}" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-activities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @stack('styles')
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="header-container">
            <a href="{{ route('admin.dashboard') }}" class="logo-link">
                <div class="logo">
                    <span class="logo-text">AMR APP</span>
                    <span class="logo-subtitle">Admin Portal</span>
                </div>
            </a>
            <div class="button">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ url('/admin/activities') }}">Activities</a>
                <a href="{{ url('/admin/profile') }}">Profile</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Section -->
    <div class="main-content">
        <div class="container">
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="bg-light border-top mt-5 py-3 w-100">
        <div class="container text-center">
            <small class="text-muted">&copy; {{ date('Y') }} My Laravel App</small>
        </div>
    </footer>

    <!-- Contact Floating Button and Popup -->
    <style>
    .contact-fab {
        position: fixed;
        bottom: 32px;
        right: 32px;
        z-index: 9999;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #2563eb 60%, #1d4ed8 100%);
        color: #fff;
        border: none;
        border-radius: 50%;
        box-shadow: 0 4px 16px rgba(37,99,235,0.18), 0 1.5px 6px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        cursor: pointer;
        transition: box-shadow 0.2s, background 0.2s;
        outline: none;
    }
    .contact-fab:hover {
        background: linear-gradient(135deg, #1d4ed8 60%, #2563eb 100%);
        box-shadow: 0 8px 24px rgba(37,99,235,0.22), 0 2px 8px rgba(0,0,0,0.10);
    }
    .contact-popup-card {
        display: none;
        position: fixed;
        bottom: 110px;
        right: 32px;
        z-index: 10000;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(37,99,235,0.18), 0 2px 8px rgba(0,0,0,0.10);
        min-width: 300px;
        max-width: 90vw;
        padding: 0;
        overflow: hidden;
        animation: fadeInContact 0.25s;
    }
    @keyframes fadeInContact {
        from { opacity: 0; transform: translateY(30px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .contact-popup-header {
        background: linear-gradient(135deg, #2563eb 60%, #1d4ed8 100%);
        color: #fff;
        padding: 18px 24px 12px 24px;
        font-size: 1.15rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .contact-popup-close {
        background: none;
        border: none;
        color: #fff;
        font-size: 22px;
        cursor: pointer;
        margin-left: 10px;
        transition: color 0.2s;
        padding: 0;
    }
    .contact-popup-close:hover {
        color: #fecaca;
    }
    .contact-popup-body {
        padding: 20px 24px 18px 24px;
        background: #fff;
    }
    .contact-popup-body .contact-admin {
        font-size: 1.08rem;
        font-weight: 500;
        color: #2563eb;
        margin-bottom: 6px;
    }
    .contact-popup-body .contact-phone {
        color: #374151;
        font-size: 1rem;
        margin-bottom: 6px;
    }
    .contact-popup-body .contact-phone a {
        color: #2563eb;
        text-decoration: underline;
        font-weight: 500;
    }
    .contact-popup-body .contact-project {
        color: #64748b;
        font-size: 0.98rem;
        margin-bottom: 0;
    }
    @media (max-width: 600px) {
        .contact-fab {
            right: 16px;
            bottom: 16px;
        }
        .contact-popup-card {
            right: 8px;
            min-width: 90vw;
            padding: 0;
        }
    }
    </style>
    <button id="contactPopupBtn" class="contact-fab" title="Contact Administrator">
        <span style="display:inline-block;transform:rotate(-15deg);color:#fff;">&#128222;</span>
    </button>
    <div id="contactPopup" class="contact-popup-card">
        <div class="contact-popup-header">
            Contact Administrator
            <button id="closeContactPopup" class="contact-popup-close" title="Close">&times;</button>
        </div>
        <div class="contact-popup-body">
            <div class="contact-admin">Harith Hasnizan</div>
            <div class="contact-phone">Call Number: <a href="tel:01114815700">011-1481-5700</a></div>
            <div class="contact-project">Email: <a href="mailto:admin@gmail.com" style="color:#2563eb;text-decoration:underline;">admin@gmail.com</a></div>
        </div>
    </div>
    <script>
    (function(){
        var btn = document.getElementById('contactPopupBtn');
        var popup = document.getElementById('contactPopup');
        var closeBtn = document.getElementById('closeContactPopup');
        btn.addEventListener('click', function(){
            popup.style.display = 'block';
        });
        closeBtn.addEventListener('click', function(){
            popup.style.display = 'none';
        });
        document.addEventListener('mousedown', function(e){
            if(popup.style.display==='block' && !popup.contains(e.target) && !btn.contains(e.target)){
                popup.style.display='none';
            }
        });
    })();
    </script>

    @stack('scripts')
</body>
</html>