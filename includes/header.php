<header>
    <nav class="navbar">
        <div class="logo"><a href="./">BLOGPOST</a></div>

        <button class="menu-burger" aria-label="Toggle Navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="nav-links">
            <?php if (isLoggedIn()): ?>
                <?php if (hasRole('admin')): ?>
                    <li><a href="?page=category">Category</a></li>
                <?php endif; ?>
                <?php if (hasRole('admin') || hasRole('author')): ?>
                    <li><a href="?page=post-profile">My Post</a></li>
                <?php endif; ?>
                <li><a href="?page=password-update">Change Password</a></li>
                <li><a href="?page=signout">Sign Out</a></li>
            <?php else: ?>
                <li><a href="?page=signin" class="btn-signin">Sign In</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>