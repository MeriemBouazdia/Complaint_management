<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/myprofile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <script src="sidebar.js" defer></script>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <ul>
            <div class="sidebar_header">
                <div class="sidebar_logo">USER</div>
                <button id="toggle-btn" onclick="toggleSidebar()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="#07074d" viewBox="0 0 24 24" width="24px" height="24px">
                        <path d="M3 6h18M3 12h18M3 18h18" stroke="#07074d" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <li>
                <a href="myprofile.html" class="active">
                    <i class="fa-solid fa-user"></i>
                    <span>My Profile</span>
                </a>
            </li>

            <li>
                <a href="updatemyprofile.html">
                    <i class="fa-solid fa-user"></i>
                    <span>Update My Profile</span>
                </a>
            </li>

            <li>
                <a href="changepassword.html">
                    <i class="fa-solid fa-key"></i>
                    <span>Change Password</span>
                </a>
            </li>

            <li>
                <a href="complaint.html">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Complaint</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <button id="theme-toggle" class="btn" onclick="toggleDarkMode()">Toggle Dark Mode</button>
        </div>
    </aside>

    <div class="profile-container">
        <h2>My Profile</h2>

        <div class="profile-card">
            <div class="profile-avatar">
                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Avatar">
            </div>

            <div class="profile-info">
                <div class="name">Christine Moore</div>
                <div class="email">christine@mail.com</div>
                <div class="joined">Joined Since 03 May 2022</div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        }

        function toggleDarkMode() {
            const body = document.body;
            body.classList.toggle('dark-mode');
            if (body.classList.contains('dark-mode')) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        }
    </script>
</body>
</html>