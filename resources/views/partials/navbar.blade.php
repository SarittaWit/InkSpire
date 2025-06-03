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
            <a href="{{url('/story/create')}}">
                <button class="create-story-btn">
                    <i class="fas fa-plus"></i> create new Story
                </button>
             </a>
            <i class="fas fa-bell notification-icon"></i>
            <i class="fas fa-bars menu-icon" id="menuIcon"></i>
        </div>
    </header>

    <div class="sidebar-menu" id="sidebarMenu">
        <div class="sidebar-header">
            <i class="fas fa-times close-btn" id="closeBtn"></i>
        </div>
        <div class="profile">
            <div class="avatar"></div>
            <p class="username">UserName</p>
        </div>
        <ul class="menu-items">
            <a href="{{url('/')}}"><li><i class="fas fa-home"></i> Home</li></a>
            <a href="{{url('/profile')}}"><li><i class="fas fa-user"></i> Profile</li></a>
            <li><i class="fas fa-file-alt"></i> privacy policy</li>
            <li><i class="fas fa-cog"></i> Settings</li>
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
