<?php
session_start();

// --- SECURITY CHECK ---
// If the user is not logged in, redirect them to the login page immediately.
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Rachab's Portfolio</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff5f7;
            color: #2d3436;
            overflow-x: hidden;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #2d3436;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: #ff6b9d;
            text-decoration: none;
            display: block;
        }

        .sidebar-role {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-category {
            padding: 10px 25px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            cursor: pointer;
        }

        .menu-item i {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border-left-color: #ff6b9d;
        }

        .menu-item.active {
            background: rgba(255, 107, 157, 0.1);
            color: #ff6b9d;
            border-left-color: #ff6b9d;
            font-weight: 600;
        }

        /* Main */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 2px solid #f0f0f0;
            border-radius: 30px;
            font-family: 'Poppins', sans-serif;
        }

        .search-box input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #ccc;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
        }

        .admin-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 2px;
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .admin-info h4 {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .admin-info p {
            font-size: 0.8rem;
            color: #636e72;
        }

        /* Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-info h3 {
            font-size: 2rem;
            color: #2d3436;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #636e72;
            font-weight: 500;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 10px 20px rgba(240, 147, 251, 0.4);
        }

        .content-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-header {
            padding: 20px 30px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: #2d3436;
        }

        .card-body {
            padding: 20px 30px;
        }

        .card-body.no-padding {
            padding: 0;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead th {
            text-align: left;
            padding: 15px;
            font-size: 0.85rem;
            color: #636e72;
            text-transform: uppercase;
            border-bottom: 2px solid #f0f0f0;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s ease;
        }

        .data-table tbody tr:hover {
            background: #fff5f7;
        }

        .data-table td {
            padding: 15px;
            font-size: 0.95rem;
            vertical-align: top;
        }

        /* Delete Button Only */
        .btn-delete {
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 0.8rem;
            cursor: pointer;
            border: none;
            color: white;
            background: #ff6b6b;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d3436;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #eee;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            transition: border 0.3s;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        /* Profile Preview */
        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff5f7;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 0.85rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: #2d3436;
            border: 1px solid #ddd;
        }

        .section-page {
            display: none;
        }

        .section-page.active {
            display: block;
        }

        .empty-state {
            text-align: center;
            padding: 20px;
            color: #636e72;
            font-size: 0.9rem;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
        }

        @media (max-width: 1200px) {

            .content-row,
            .settings-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header"><a href="#" class="sidebar-logo">Rachab</a>
                <div class="sidebar-role">Administrator</div>
            </div>
            <nav class="sidebar-menu">
                <div class="menu-category">Main</div>
                <a id="nav-dashboard" class="menu-item active"><i class="fas fa-th-large"></i><span>Dashboard</span></a>
                <div class="menu-category">Management</div>
                <a id="nav-messages" class="menu-item"><i class="fas fa-envelope"></i><span>Messages</span><span id="msg-badge" style="margin-left: auto; background: #ff6b9d; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; display: none;">0</span></a>
                <a id="nav-subscribers" class="menu-item"><i class="fas fa-users"></i><span>Subscribers</span></a>
                <div class="menu-category">Settings</div>
                <a id="nav-settings" class="menu-item"><i class="fas fa-cog"></i><span>Settings</span></a>
                <!-- ADDED LOGOUT LINK HERE -->
                <a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <div class="search-box"><i class="fas fa-search"></i><input type="text" id="searchInput" placeholder="Search..."></div>
                <div class="top-bar-actions">
                    <div class="admin-profile">
                        <div class="admin-avatar"><img id="nav-profile-img" src="pp.jpg" alt="Admin"></div>
                        <div class="admin-info">
                            <h4>Rachab Z.</h4>
                            <p>Admin</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- PAGE 1: DASHBOARD -->
            <div id="page-dashboard" class="section-page active">
                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3 id="stat-total-msg">0</h3>
                            <p>Total Messages</p>
                        </div>
                        <div class="stat-icon"><i class="fas fa-envelope-open-text"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h3 id="stat-total-sub">0</h3>
                            <p>Total Subscribers</p>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #a8e063 0%, #56ab2f 100%);"><i class="fas fa-user-plus"></i></div>
                    </div>
                </section>

                <!-- Row 1 -->
                <div class="content-row">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Recent Messages (24h)</h2><button class="btn btn-sm btn-outline" onclick="showPage('messages')">View All</button>
                        </div>
                        <div class="card-body no-padding">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tbody id="dash-msg-list">
                                    <tr>
                                        <td colspan="2" class="empty-state">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Recent Subscribers (24h)</h2>
                        </div>
                        <div class="card-body">
                            <ul class="activity-list" id="dash-sub-list">
                                <li class="activity-item">
                                    <div class="activity-info">
                                        <p class="empty-state">Loading...</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Recent Uploads -->
                <div class="content-row">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Recent Works</h2><button class="btn btn-sm btn-outline" onclick="showPage('settings')">Upload New</button>
                        </div>
                        <div class="card-body no-padding">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="dash-work-list">
                                    <tr>
                                        <td colspan="4" class="empty-state">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Recent Blogs</h2><button class="btn btn-sm btn-outline" onclick="showPage('settings')">Write New</button>
                        </div>
                        <div class="card-body no-padding">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="dash-blog-list">
                                    <tr>
                                        <td colspan="3" class="empty-state">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PAGE 2: MESSAGES -->
            <div id="page-messages" class="section-page">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Messages History</h2>
                        <div>
                            <button class="btn btn-sm btn-primary" onclick="markMessagesRead()" style="margin-right: 10px;"><i class="fas fa-check"></i> Mark All Read</button>
                            <button class="btn btn-sm btn-outline" onclick="showPage('dashboard')"><i class="fas fa-arrow-left"></i> Back</button>
                        </div>
                    </div>
                    <div class="card-body no-padding">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="all-msg-list">
                                <tr>
                                    <td colspan="5">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PAGE 3: SUBSCRIBERS -->
            <div id="page-subscribers" class="section-page">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Subscribers</h2><button class="btn btn-sm btn-outline" onclick="showPage('dashboard')"><i class="fas fa-arrow-left"></i> Back</button>
                    </div>
                    <div class="card-body no-padding">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Email</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="all-sub-list">
                                <tr>
                                    <td colspan="2">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PAGE 4: SETTINGS -->
            <div id="page-settings" class="section-page">
                <div class="settings-grid">
                    <!-- Profile Picture -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Profile Picture</h2>
                        </div>
                        <div class="card-body" style="text-align: center;">
                            <form id="profilePicForm">
                                <img id="pic-preview" src="pp.jpg" class="profile-preview" alt="Preview">
                                <div class="form-group" style="text-align: left;"><label>Upload New</label><input type="file" name="profile_pic_file" class="form-control" accept="image/*"></div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>

                    <!-- Profile Info -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Profile & About Me</h2>
                        </div>
                        <div class="card-body">
                            <form id="profileForm">
                                <div class="form-group"><label>Name</label><input type="text" id="setting_name" class="form-control"></div>
                                <div class="form-row">
                                    <div class="form-group"><label>Age</label><input type="number" id="setting_age" class="form-control"></div>
                                    <div class="form-group"><label>Grade</label><input type="text" id="setting_grade" class="form-control"></div>
                                </div>
                                <div class="form-group"><label>Title</label><input type="text" id="setting_title" class="form-control"></div>
                                <div class="form-group"><label>About Me</label><textarea id="setting_about_me" class="form-control" rows="3"></textarea></div>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Contact & CV</h2>
                        </div>
                        <div class="card-body">
                            <form id="contactForm">
                                <div class="form-group"><label>Email</label><input type="email" id="setting_email" class="form-control"></div>
                                <div class="form-group"><label>Instagram</label><input type="text" id="setting_instagram" class="form-control"></div>
                                <div class="form-group"><label>CV (PDF)</label><input type="file" name="cv_file" class="form-control" accept=".pdf"></div>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>

                    <!-- Upload Work  -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Upload New Work</h2>
                        </div>
                        <div class="card-body">
                            <form id="workForm">
                                <input type="hidden" name="type" value="work">
                                <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div>
                                <div class="form-group"><label>Category</label>
                                    <select name="category" class="form-control">
                                        <option value="art">Art</option>
                                        <option value="design">Design</option>
                                        <option value="writing">Writing</option>
                                    </select>
                                </div>
                                <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                                <div class="form-group"><label>Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                                <div class="form-group"><label>Video</label><input type="file" name="video" class="form-control" accept="video/*"></div>
                                <button type="submit" class="btn btn-primary">Upload Work</button>
                            </form>
                        </div>
                    </div>

                    <!-- Upload Blog -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Upload New Blog</h2>
                        </div>
                        <div class="card-body">
                            <form id="blogForm">
                                <input type="hidden" name="type" value="blog">
                                <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div>
                                <div class="form-group"><label>Content</label><textarea name="content" class="form-control" rows="4" required></textarea></div>
                                <div class="form-group"><label>Cover Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                                <div class="form-group"><label>Video</label><input type="file" name="video" class="form-control" accept="video/*"></div>
                                <button type="submit" class="btn btn-primary">Publish Blog</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // --- NAVIGATION LOGIC ---
        function showPage(pageName) {
            document.querySelectorAll('.section-page').forEach(el => el.classList.remove('active'));
            document.getElementById('page-' + pageName).classList.add('active');
            document.querySelectorAll('.sidebar .menu-item').forEach(el => el.classList.remove('active'));
            if (pageName === 'dashboard') document.getElementById('nav-dashboard').classList.add('active');
            if (pageName === 'messages') document.getElementById('nav-messages').classList.add('active');
            if (pageName === 'subscribers') document.getElementById('nav-subscribers').classList.add('active');
            if (pageName === 'settings') {
                document.getElementById('nav-settings').classList.add('active');
                loadSettings();
            }
        }
        document.getElementById('nav-dashboard').addEventListener('click', (e) => {
            e.preventDefault();
            showPage('dashboard');
        });
        document.getElementById('nav-messages').addEventListener('click', (e) => {
            e.preventDefault();
            showPage('messages');
        });
        document.getElementById('nav-subscribers').addEventListener('click', (e) => {
            e.preventDefault();
            showPage('subscribers');
        });
        document.getElementById('nav-settings').addEventListener('click', (e) => {
            e.preventDefault();
            showPage('settings');
        });

        // --- MARK AS READ ---
        function markMessagesRead() {
            fetch('mark_read.php').then(r => r.text()).then(d => {
                if (d === "Success") {
                    document.getElementById('msg-badge').style.display = 'none';
                    alert("Marked as read");
                }
            });
        }

        // --- SEARCH ---
        let st = null;
        document.getElementById('searchInput').addEventListener('input', (e) => {
            clearTimeout(st);
            st = setTimeout(() => loadData(e.target.value), 500);
        });

        // --- MAIN DATA LOADER ---
        function loadData(s = '') {
            let url = 'get_dashboard_data.php' + (s ? '?search=' + encodeURIComponent(s) : '');
            fetch(url).then(r => r.json()).then(d => {
                if (d.error) {
                    alert("Error: " + d.error);
                    return;
                }

                // Stats
                document.getElementById('stat-total-msg').innerText = d.totalMessages;
                document.getElementById('stat-total-sub').innerText = d.totalSubscribers;
                const b = document.getElementById('msg-badge');
                if (d.unreadMessageCount > 0) {
                    b.innerText = d.unreadMessageCount;
                    b.style.display = 'block';
                } else b.style.display = 'none';

                // Dashboard Messages
                const r1 = document.getElementById('dash-msg-list');
                r1.innerHTML = '';
                if (d.recentMessages.length === 0) r1.innerHTML = '<tr><td colspan="2" class="empty-state">No new messages (24h).</td></tr>';
                else d.recentMessages.forEach(m => r1.innerHTML += `<tr><td><strong>${m.name}</strong><br><small>${m.email}</small></td><td>${m.message}</td></tr>`);

                // All Messages (Updated with Delete Button)
                const r2 = document.getElementById('all-msg-list');
                r2.innerHTML = '';
                if (d.allMessages.length === 0) r2.innerHTML = '<tr><td colspan="5" class="empty-state">None.</td></tr>';
                else d.allMessages.forEach(m => r2.innerHTML += `<tr><td>${m.name}</td><td>${m.email}</td><td>${m.message}</td><td>${new Date(m.created_at).toLocaleString()}</td><td><button class="btn-delete" onclick="deleteItem('message', ${m.id})">Delete</button></td></tr>`);

                // Subscribers
                const r3 = document.getElementById('dash-sub-list');
                r3.innerHTML = '';
                if (d.recentSubscribers.length === 0) r3.innerHTML = '<li class="activity-item"><div class="activity-info"><p class="empty-state">No new subs (24h).</p></div></li>';
                else d.recentSubscribers.forEach(s => r3.innerHTML += `<li class="activity-item"><div class="activity-icon"><i class="fas fa-user-check"></i></div><div class="activity-info"><h4>${s.email}</h4><span>${new Date(s.created_at).toLocaleTimeString()}</span></div></li>`);

                const r4 = document.getElementById('all-sub-list');
                r4.innerHTML = '';
                if (d.allSubscribers.length === 0) r4.innerHTML = '<tr><td colspan="2" class="empty-state">None.</td></tr>';
                else d.allSubscribers.forEach(s => r4.innerHTML += `<tr><td>${s.email}</td><td>${new Date(s.created_at).toLocaleString()}</td></tr>`);

                // Recent Uploads
                const w = document.getElementById('dash-work-list');
                w.innerHTML = '';
                if (!d.recentWorks || d.recentWorks.length === 0) w.innerHTML = '<tr><td colspan="4" class="empty-state">No works yet.</td></tr>';
                else d.recentWorks.forEach(i => w.innerHTML += `<tr><td>${i.title}</td><td>${i.category}</td><td>${new Date(i.created_at).toLocaleDateString()}</td><td><button class="btn-delete" onclick="deleteItem('work', ${i.id})">Delete</button></td></tr>`);

                const bl = document.getElementById('dash-blog-list');
                bl.innerHTML = '';
                if (!d.recentBlogs || d.recentBlogs.length === 0) bl.innerHTML = '<tr><td colspan="3" class="empty-state">No blogs yet.</td></tr>';
                else d.recentBlogs.forEach(i => bl.innerHTML += `<tr><td>${i.title}</td><td>${new Date(i.created_at).toLocaleDateString()}</td><td><button class="btn-delete" onclick="deleteItem('blog', ${i.id})">Delete</button></td></tr>`);
            });
        }

        // --- SETTINGS LOGIC ---
        function loadSettings() {
            fetch('get_settings.php').then(r => r.json()).then(d => {
                if (d.error) return;
                document.getElementById('setting_name').value = d.name || '';
                document.getElementById('setting_title').value = d.title || '';
                document.getElementById('setting_about_me').value = d.about_me || '';
                document.getElementById('setting_email').value = d.email || '';
                document.getElementById('setting_instagram').value = d.instagram || '';
                document.getElementById('setting_age').value = d.age || '';
                document.getElementById('setting_grade').value = d.grade || '';
                const p = d.profile_pic || 'pp.jpg';
                document.getElementById('pic-preview').src = p;
                document.getElementById('nav-profile-img').src = p;
            });
        }

        document.getElementById('profilePicForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fetch('save_settings.php', {
                method: 'POST',
                body: fd
            }).then(r => r.json()).then(d => {
                alert(d.message || d.error);
                if (d.status === 'success') loadSettings();
            });
        });
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData();
            fd.append('name', document.getElementById('setting_name').value);
            fd.append('title', document.getElementById('setting_title').value);
            fd.append('about_me', document.getElementById('setting_about_me').value);
            fd.append('age', document.getElementById('setting_age').value);
            fd.append('grade', document.getElementById('setting_grade').value);
            fetch('save_settings.php', {
                method: 'POST',
                body: fd
            }).then(r => r.json()).then(d => alert(d.message || d.error));
        });
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fd.append('email', document.getElementById('setting_email').value);
            fd.append('instagram', document.getElementById('setting_instagram').value);
            fetch('save_settings.php', {
                method: 'POST',
                body: fd
            }).then(r => r.json()).then(d => alert(d.message || d.error));
        });

        // Upload Forms
        document.getElementById('workForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fetch('upload_item.php', {
                method: 'POST',
                body: fd
            }).then(r => r.json()).then(d => {
                alert(d.message || d.error);
                if (d.status === 'success') {
                    this.reset();
                    loadData();
                }
            });
        });
        document.getElementById('blogForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            fetch('upload_item.php', {
                method: 'POST',
                body: fd
            }).then(r => r.json()).then(d => {
                alert(d.message || d.error);
                if (d.status === 'success') {
                    this.reset();
                    loadData();
                }
            });
        });

        // Delete Function (Works for Messages, Works, and Blogs)
        function deleteItem(type, id) {
            if (confirm("Are you sure you want to delete this?")) {
                fetch('delete_item.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        type: type,
                        id: id
                    })
                }).then(r => r.json()).then(d => {
                    alert(d.message || d.error);
                    if (d.status === 'success') loadData();
                });
            }
        }

        // Initial Load
        document.addEventListener('DOMContentLoaded', () => loadData());
    </script>
</body>

</html>