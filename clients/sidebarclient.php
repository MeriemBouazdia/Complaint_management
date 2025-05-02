<aside class="sidebar" id="sidebar">
    <div class="sidebar_header">
        <h1 class="sidebar_logo"><a href="dashbord.php">GR</a></h1>
        <button onclick="toggleSidebar()" id="toggle-btn" aria-label="Toggle Sidebar">
       
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <ul class="sidebar_list">
    <li>
            <a href="dashbord.php">
               
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h5m6 0h5a1 1 0 001-1V10" />
                </svg>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="Myprofile.php">
               
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h5m6 0h5a1 1 0 001-1V10" />
                </svg>
                <span>My Profile</span>
            </a>
        </li>
        <li>
            <a href="add_complaint.php">
                <!-- Plus Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add Complaint</span>
            </a>
        </li>
        <li>
            <a href="complaintR.php">
             
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m1-6h-4a1 1 0 00-1 1v1H8a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V6a2 2 0 00-2-2z" />
                </svg>
                <span>Complaint Result</span>
            </a>
        </li>
    </ul>

    <hr>

    <div class="sidebar-footer">
        <button id="theme-toggle" class="btn">
            <!-- Sun/Moon Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-13.66l-.707.707M4.05 19.95l-.707-.707m16.317-11.317l-.707-.707M4.05 4.05l-.707.707M21 12h1M2 12H1m10-9a9 9 0 100 18 9 9 0 000-18z" />
            </svg>
            Dark Mode
        </button>
    </div>
</aside>

<header>
    <div class="header_container">
        <h1 class="header_logo">User HOME</h1>
    </div>

    <?php if (isset($_SESSION['username'])): ?>
        <div class="admin-profile">
            <div class="avatar" onclick="toggleMenu()">
                <?= strtoupper(substr($_SESSION['username'], 0, 2)) ?> 
            </div>

            <div class="dropdown-menu" id="dropdownMenu">
                <ul>
                    <li><a href="Myprofile.php">Profile</a></li>
                    <li><a href="../users/logout.php">Log out</a></li>
                </ul>
            </div>
        </div>
    <?php endif; ?>
</header>
