<header class="main-header">

    <h1>StoryTeller Project</h1>

    <nav class="main-nav">

    <?php if (isset($_SESSION['user'])): ?>
        <div class="header-user-info">
            Logged in as: <span><?= htmlspecialchars($_SESSION['user']['username']);?></span>
        </div>
    <?php endif; ?>

        <ul>

            <?php if(!isset($_SESSION['user'])): ?>
                <li><a href="/StoryTeller_v2.0/views/login.php">Login</a></li>
                <li><a href="/StoryTeller_v2.0/views/register.php">Register</a></li>
            <?php endif; ?>
            

            <li><a href="/StoryTeller_v2.0/index.php">Home</a></li>
            
            <?php if(isset($_SESSION['user'])): ?>
            <li><a href="/StoryTeller_v2.0/views/profile.php">Profile</a></li>
            <li><a href="#" id="logoutLink">Logout</a></li>
            <?php endif; ?>

        </ul>
    </nav>
    
    <!-- JS GLOBAL -->
    <script type="module" src="/StoryTeller_v2.0/js/index.js"></script>

    <!-- LOGOUT MODAL -->
    <div id="logoutModal" class="logout-modal">
        <div class="logout-modal-content">
            <p>Are you sure you want to logout?</p>
            <div class="logout-modal-buttons">
                <button id="logoutConfirmBtn" class="logout-confirm-btn">Yes</button>
                <button id="logoutCancelBtn" class="logout-cancel-btn">No</button>
            </div>
        </div>
    </div>
    <script> const userLogged = <?= isset($_SESSION['user']) ? 'true' : 'false' ?>;
    console.log('userLogged:', userLogged); 
    </script>
</header>