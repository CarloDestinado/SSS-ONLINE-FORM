<style>
    .navbar {
        
        background-color: #003366;
        overflow: hidden;
        padding: 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .navbar a {
        float: left;
        display: block;
        color: #f2f2f2;
        text-align: center;
        padding: 14px 20px;
        text-decoration: none;
        font-size: 17px;
        transition: background-color 0.3s;
    }
    .navbar a:hover {
        background-color: #ddd;
        color: black;
    }
    .navbar a.active {
        background-color: #0066cc;
        color: white;
    }
    .navbar a.logo {
        font-weight: bold;
        background-color: #003366;
        color: white;
    }
    .navbar .right {
        float: right;
    }
</style>

<div class="navbar">
    <a href="dashboard.php" class="logo">🏠 SSS Dashboard</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="create.php">Create</a>
    <a href="read.php">View Records</a>
</div>
