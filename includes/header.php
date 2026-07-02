<?php $contact_boxData = $query->select('contact_box'); ?>
<?php $contactData = $query->select('contact'); ?>

<header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope d-flex align-items-center">
                    <a href="mailto:<?php echo  $contact_boxData[2]['value']; ?>">
                        <?php echo  $contact_boxData[2]['value']; ?>
                    </a>
                </i>
                <i class="bi bi-phone d-flex align-items-center ms-4">
                    <span>
                        <a href="tel:<?php echo trim($contact_boxData[2]['value']); ?>">
                            <?php echo $contact_boxData[1]['value']; ?>
                        </a>
                    </span>
                </i>
            </div>
           
        </div>
    </div>

    <div class="branding">
        <div class="container position-relative d-flex align-items-center justify-content-between">
            
        
        <a href="./" class="logo d-flex align-items-center">
    

</a>





            <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="./" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="about" class="<?= ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a></li>
                    <li><a href="services" class="<?= ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a></li>
                    <li><a href="products" class="<?= ($current_page == 'products.php') ? 'active' : ''; ?>">Solutions</a></li>
                    <li><a href="contact" class="<?= ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </div>

</header>
