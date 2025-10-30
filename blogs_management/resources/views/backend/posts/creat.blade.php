<x-app-layout>

    <style>
       /* Reset and Base Styles */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: Arial, sans-serif;
  background: #f8f8f8;
  margin: 0;
  padding: 0;
  line-height: 1.6;
  color: #333;
}

/* Main Content Container */
.main-content {
  max-width: 800px;
  margin: 40px auto;
  background: white;
  padding: 20px 30px;
  border-radius: 8px;
  box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

/* Header */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 15px;
  border-bottom: 2px solid #e0e0e0;
}

.header h1 {
  font-size: 2em;
  color: #222;
}

/* Buttons */
.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1em;
  transition: all 0.3s ease;
}

.btn-primary {
  background-color: #007BFF;
  color: white;
}

.btn-primary:hover {
  background-color: #0056b3;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background-color: #545b62;
}

.btn-success {
  background-color: #28a745;
  color: white;
}

.btn-success:hover {
  background-color: #218838;
}

.btn-danger {
  background-color: #dc3545;
  color: white;
}

.btn-danger:hover {
  background-color: #c82333;
}

/* Forms */
input[type="text"],
input[type="email"],
input[type="password"],
input[type="number"],
textarea,
select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1em;
  margin-bottom: 15px;
}

input:focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #007BFF;
  box-shadow: 0 0 0 2px rgba(0,123,255,0.1);
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #555;
}

/* Cards */
.card {
  background: white;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card-title {
  font-size: 1.5em;
  margin-bottom: 10px;
  color: #222;
}

.card-body {
  color: #666;
}

/* Grid Layout */
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 20px;
}

/* Navigation */
.nav {
  display: flex;
  gap: 20px;
  list-style: none;
  margin-bottom: 20px;
}

.nav-link {
  text-decoration: none;
  color: #007BFF;
  padding: 8px 12px;
  border-radius: 4px;
  transition: background 0.3s ease;
}

.nav-link:hover {
  background: #e7f3ff;
}

.nav-link.active {
  background: #007BFF;
  color: white;
}

/* Alert Messages */
.alert {
  padding: 15px;
  border-radius: 4px;
  margin-bottom: 20px;
}

.alert-success {
  background-color: #d4edda;
  border: 1px solid #c3e6cb;
  color: #155724;
}

.alert-error {
  background-color: #f8d7da;
  border: 1px solid #f5c6cb;
  color: #721c24;
}

.alert-warning {
  background-color: #fff3cd;
  border: 1px solid #ffeaa7;
  color: #856404;
}

.alert-info {
  background-color: #d1ecf1;
  border: 1px solid #bee5eb;
  color: #0c5460;
}

/* Tables */
table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

th, td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background-color: #f4f4f4;
  font-weight: bold;
  color: #333;
}

tr:hover {
  background-color: #f9f9f9;
}

/* Utility Classes */
.text-center {
  text-align: center;
}

.text-right {
  text-align: right;
}

.mt-10 {
  margin-top: 10px;
}

.mt-20 {
  margin-top: 20px;
}

.mb-10 {
  margin-bottom: 10px;
}

.mb-20 {
  margin-bottom: 20px;
}

.hidden {
  display: none;
}

/* Responsive Design */
@media (max-width: 768px) {
  .main-content {
    margin: 20px;
    padding: 15px 20px;
  }

  .header {
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
  }

  .grid {
    grid-template-columns: 1fr;
  }
}

    </style>

    <div class="dashboard">
        {{-- <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Dashboard</h2>
                <p style="font-size: 14px; color: rgba(255,255,255,0.7);">Admin Panel</p>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-item">📊 Dashboard</div>
                <div class="nav-item active">📝 Posts</div>
                <div class="nav-item">👥 Users</div>
                <div class="nav-item">💬 Comments</div>
                <div class="nav-item">📷 Media</div>
                <div class="nav-item">⚙️ Settings</div>
            </nav>
        </aside> --}}

        <main class="main-content">
            <div class="header">
                <h1>Posts</h1>
                <button class="btn btn-primary">+ New Post</button>
            </div>

            <div class="filters">
                <div class="search-box">
                    <input type="text" placeholder="Search posts...">


            <body>
  <h1>Static Posts</h1>

  <form id="postForm">
    <input type="text"  value="{{ old('title') }}" name="title" placeholder="Post Title" required />
    <textarea id="body" name="body" placeholder="Post Body" rows="4" required>{{ old('body') }}</textarea>
    <button type="submit">Submit Post</button>
  </form>

  <div id="posts"></div>
        </main>
    </div>


</x-app-layout>
