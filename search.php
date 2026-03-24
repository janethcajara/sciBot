<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$search_results = [];
$query = '';

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $query = trim($_GET['q']);
    $search_results = Functions::searchTopics($query, $user_role);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - SciBot</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <i class="fas fa-robot"></i>
                <span>SciBot</span>
            </div>
            <div class="nav-links">
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="search.php"><i class="fas fa-search"></i> Search</a>
                <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <section class="search-section">
            <h1><i class="fas fa-search"></i> Search Science Topics</h1>
            <form method="GET" action="search.php" class="search-form">
                <div class="search-box">
                    <input type="text" name="q" class="form-control" placeholder="Search for topics (e.g., biology, chemistry, physics...)" value="<?php echo htmlspecialchars($query); ?>" required>
                    <button type="submit" class="btn">Search</button>
                </div>
            </form>

            <?php if (!empty($query)): ?>
                <div class="search-results">
                    <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
                    <?php if (empty($search_results)): ?>
                        <p>No results found. Try a different search term.</p>
                    <?php else: ?>
                        <div class="modules-grid">
                            <?php foreach ($search_results as $module): ?>
                                <div class="module-card" onclick="navigateToModule('<?php echo $module['name']; ?>')">
                                    <div class="module-icon"><?php echo $module['icon']; ?></div>
                                    <h3><?php echo $module['name']; ?></h3>
                                    <p><?php echo $module['description']; ?></p>
                                    <?php if ($module['access_level'] != 'all'): ?>
                                        <span style="font-size: 0.8rem; color: var(--accent-color);">
                                            <i class="fas fa-lock"></i> <?php echo ucfirst($module['access_level']); ?> only
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script src="assets/js/main.js"></script>
</body>
</html>
