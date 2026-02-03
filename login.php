html

Copy code
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDG 2 - Zero Hunger Charity Admin Interface</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS for SDG Theme -->
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .sdg-header {
            background: linear-gradient(135deg, #4CAF50, #8BC34A); /* Green theme for SDG 2 */
            color: white;
            padding: 20px;
            text-align: center;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .sidebar {
            background-color: #343a40;
            color: white;
            min-height: 100vh;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            padding: 20px;
        }
        .peso-sign::before {
            content: "₱";
        }
        .login-form {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: white;
        }
        .dashboard-card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- SDG Header -->
<div class="sdg-header">
    <h1>SDG 2: Zero Hunger - Charity Management System</h1>
    <p>Target 2.1: By 2030, end hunger and ensure access by all people, in particular the poor and people in vulnerable situations, including infants, to safe, nutritious and sufficient food all year round.</p>
    <p>Philippine Charity Platform - All transactions in Philippine Peso (₱)</p>
</div>

<!-- Admin Login Screen (Initial View) -->
<div id="login-section" class="container">
    <div class="login-form">
        <h2 class="text-center">Admin Login</h2>
        <form id="loginForm">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Login</button>
        </form>
    </div>
</div>

<!-- Admin Dashboard (Hidden initially, shown after login) -->
<div id="dashboard-section" class="d-none">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 sidebar">
            <h4 class="p-3">Navigation</h4>
            <a href="#dashboard" onclick="showSection('dashboard')">Dashboard</a>
            <a href="#management" onclick="showSection('management')">Management</a>
            <a href="#settings" onclick="showSection('settings')">Settings / Profile</a>
            <a href="#" onclick="logout()">Logout</a>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 content">
            <!-- Dashboard -->
            <div id="dashboard-content">
                <h2>Admin Dashboard</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Donations</h5>
                                <p class="card-text"><span class="peso-sign">50,000</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h5 class="card-title">Beneficiaries Helped</h5>
                                <p class="card-text">1,250</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h5 class="card-title">Active Campaigns</h5>
                                <p class="card-text">5</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Management Tabs -->
            <div id="management-content" class="d-none">
                <h2>Management</h2>
                <ul class="nav nav-tabs" id="managementTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="donations-tab" data-bs-toggle="tab" data-bs-target="#donations" type="button" role="tab">Donations</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="beneficiaries-tab" data-bs-toggle="tab" data-bs-target="#beneficiaries" type="button" role="tab">Beneficiaries</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="campaigns-tab" data-bs-toggle="tab" data-bs-target="#campaigns" type="button" role="tab">Campaigns</button>
                    </li>
                </ul>
                <div class="tab-content" id="managementTabContent">
                    <div class="tab-pane fade show active" id="donations" role="tabpanel">
                        <h3>Donations Management</h3>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Donor</th>
                                    <th>Amount (₱)</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>5,000</td>
                                    <td>2023-10-01</td>
                                    <td><button class="btn btn-sm btn-primary">Edit</button> <button class="btn btn-sm btn-danger">Delete</button></td>
                                </tr>
                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                        <button class="btn btn-success">Add New Donation</button>
                    </div>
                    <div class="tab-pane fade" id="beneficiaries" role="tabpanel">
                        <h3>Beneficiaries Management</h3>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>Manila</td>
                                    <td>Active</td>
                                    <td><button class="btn btn-sm btn-primary">Edit</button> <button class="btn btn-sm btn-danger">Delete</button></td>
                                </tr>
                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                        <button class="btn btn-success">Add New Beneficiary</button>
                    </div>
                    <div class="tab-pane fade" id="campaigns" role="tabpanel">
                        <h3>Campaigns Management</h3>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Campaign Name</th>
                                    <th>Goal (₱)</th>
                                    <th>Raised (₱)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Feed the Families</td>
                                    <td>100,000</td>
                                    <td>75,000</td>
                                    <td><button class="btn btn-sm btn-primary">Edit</button> <button class="btn btn-sm btn-danger">Delete</button></td>
                                </tr>
                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                        <button class="btn btn-success">Add New Campaign</button>
                    </div>
                </div>
            </div>
            
            <!-- Settings / Admin Profile -->
            <div id="settings-content" class="d-none">
                <h2>Settings / Admin Profile</h2>
                <form>
                    <div class="mb-3">
                        <label for="adminName" class="form-label">Admin Name</label>
                        <input type="text" class="form-control" id="adminName" value="Admin User">
                    </div>
                    <div class="mb-3">
                        <label for="adminEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="adminEmail" value="admin@sdg2charity.ph">
                    </div>
                    <div class="mb-3">
                        <label for="adminPassword" class="form-label">Change Password</label>
                        <input type="password" class="form-control" id="adminPassword">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS for Navigation -->
<script>
    function showSection(section) {
        // Hide all sections
        document.getElementById('dashboard-content').classList.add('d-none');
        document.getElementById('management-content').classList.add('d-none');
        document.getElementById('settings-content').classList.add('d-none');
        
        // Show selected section
        document.getElementById(section + '-content').classList.remove('d-none');
    }
    
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        // Simple login simulation (in real app, validate credentials)
        document.getElementById('login-section').classList.add('d-none');
        document.getElementById('dashboard-section').classList.remove('d-none');
        showSection('dashboard');
    });
    
    function logout() {
        document.getElementById('dashboard-section').classList.add('d-none');
        document.getElementById('login-section').classList.remove('d-none');
    }
</script>
</body>
</html>