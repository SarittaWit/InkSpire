    <header class="navbar">
        <div class="navbar-left">
            <div class="logo">
                <img src="{{ asset('images/logo.webp') }}" alt="InkSpire Logo">
            </div>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search">
            </div>
        </div>
        <div class="navbar-right">
                <button class="create-story-btn" onclick="window.location.href='{{ route('stories.create') }}'">
                    <i class="fas fa-plus"></i> create new Story
                </button>
            <i class="fas fa-bell notification-icon"></i>
            <i class="fas fa-bars menu-icon" id="menuIcon"></i>
        </div>
    </header>

    <div class="sidebar-menu" id="sidebarMenu">
        <div class="sidebar-header">
            <i class="fas fa-times close-btn" id="closeBtn"></i>
        </div>
    
        <div class="profile">
            @php
                $user = auth()->user();
            @endphp
            <div class="avatar" style="background-image: url('{{ $user?->avatar ? asset('storage/avatars/' . $user->avatar) : asset('images/default-avatar.jpg') }}')"></div>
            <p class="username" style="font-family: 'Playfair Display', serif;">{{ $user->username }}</p>
        </div>
    
        <ul class="menu-items">
            <a href="{{ url('/') }}"><li><i class="fas fa-home"></i> Home</li></a>
            <a href="{{ url('/profile') }}"><li><i class="fas fa-user"></i> Profile</li></a>
            <li><i class="fas fa-file-alt"></i> Privacy Policy</li>
            <li><i class="fas fa-cog"></i> Settings</li>
        
            {{-- زر الخروج --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="all: unset; cursor: pointer; width: 100%;">
                    <li><i class="fas fa-sign-out-alt"></i> Logout</li>
                </button>
            </form>
        </ul>
    </div>
    @section('scripts')
        <script>
            const menuIcon = document.getElementById('menuIcon');
            const sidebarMenu = document.getElementById('sidebarMenu');
            const closeBtn = document.getElementById('closeBtn');

            menuIcon.addEventListener('click', () => {
                sidebarMenu.classList.add('sidebar-open');
            });

            closeBtn.addEventListener('click', () => {
                sidebarMenu.classList.remove('sidebar-open');
            });
        </script>
