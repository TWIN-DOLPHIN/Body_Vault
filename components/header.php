<header class="header">

    <a href="index.php" class="logo">
        <i class="ri-shield-cross-line"></i>

        <div class="cosmic" style="--color: #8daf78" data-text="B">
            <span>B</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="o">
            <span>o</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="d">
            <span>d</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="y">
            <span>y</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="V">
            <span>V</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="a">
            <span>a</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="u">
            <span>u</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="l">
            <span>l</span>
        </div>

        <div class="cosmic" style="--color: #8daf78" data-text="t">
            <span>t</span>
        </div>
    </a>

    <div class="search__wrap">
        <form action="#" class="search__form" role="search" autocomplete="off">
            <input type="search" placeholder="Search inventory..." id="search-box" aria-label="Search BodyVault" aria-controls="search-results" aria-expanded="false">
            <label for="search-box" id="search-btn" class="ri-search-line"></label>
        </form>
        <div class="search__results" id="search-results" hidden></div>
    </div>

    <div class="icons">
        <ul>

            <!-- CONTACT -->
            <li style="--clr:#8daf78;">
                <a href="contact.php" id="contact-btn">
                    <i class="ri-mail-lock-line"></i>
                    <span>Contact</span>
                </a>
            </li>

            <!-- ACCOUNT / LOGOUT -->
            <li style="--clr:#8daf78;">

                <?php if (isset($_SESSION["user_id"])) { ?>

                    <a href="logout.php" id="login-btn">
                        <i class="ri-logout-box-line"></i>
                        <span>Logout</span>
                    </a>

                <?php } else { ?>

                    <a href="login.php" id="login-btn">
                        <i class="ri-user-line"></i>
                        <span>Account</span>
                    </a>

                <?php } ?>

            </li>

            <!-- CART -->
            <?php if (isset($_SESSION["user_id"])) { ?>

                <li style="--clr:#8daf78;">
                    <a href="cart.php" id="cart-btn">
                        <i class="ri-shopping-cart-2-line"></i>
                        <span>Cart</span>
                    </a>
                </li>

            <?php } ?>

            <!-- MENU -->
            <li style="--clr:#8daf78;">
                <a href="#" id="menu-btn">
                    <i class="ri-menu-4-line"></i>
                    <span>Menu</span>
                </a>
            </li>

        </ul>
    </div>

</header>