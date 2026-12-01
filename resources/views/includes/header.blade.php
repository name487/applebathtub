<?php
/* Common header for every page. Pages set $pageTitle and $pageDescription before including. */
require resource_path('views/includes/config.blade.php');
$pageStyles = array_merge(['style'], $pageStyles ?? []);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <base href="<?= e(url('/')) ?>/">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="icon" href="<?= asset('images/brand/logo.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Marcellus&display=swap"
        rel="stylesheet">
    <?php foreach ($pageStyles as $style): ?>
    <link rel="stylesheet" href="<?= asset('css/'.$style.'.css') ?>">
    <?php endforeach; ?>
</head>
<body<?= empty($bodyClass) ? '' : ' class="' . e($bodyClass) . '"' ?>>
    <header id="site-header">
        <div class="topbar">
            <div class="wrap">
                <div><?= phone_link($site['phone']) ?><a
                        href="mailto:<?= e($site['email']) ?>"><?= icon('mail') ?><?= e($site['email']) ?></a></div>
                <div><span><?= e($site['company']) ?></span><?php if (auth()->user()?->is_admin): ?><a href="<?= route('admin.dashboard') ?>">Admin panel</a><?php endif; ?><a class="pill" href="contact.php">Enquire Now</a></div>
            </div>
        </div>
        <div class="header">
            <div class="wrap">
                <button class="icon-btn burger" id="burger" aria-label="Menu"><?= icon('menu') ?></button>
                <a class="logo" href="index.php"><img src="<?= asset('images/brand/logo.png') ?>"
                        alt="Apple Bathing Systems"><span><b><?= e($site['brand']) ?></b><small>Bathing
                            Systems</small></span></a>
                <nav id="nav">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li class="has-drop"><a href="products.php?cat=bathtubs">Bathtubs</a>
                            <ul>
                                <?php foreach ($categories['bathtubs']['subs'] as $id => $name): ?>
                                <li><a href="products.php?cat=bathtubs&amp;sub=<?= $id ?>"><?= e($name) ?></a></li>
                                <?php endforeach; ?>
                                <li><a href="products.php?cat=bathtubs&amp;tag=corner">Corner Bathtubs</a></li>
                                <li><a href="products.php?cat=bathtubs&amp;tag=round">Round Bathtubs</a></li>
                            </ul>
                        </li>
                        <li class="has-drop"><a href="products.php?cat=spas">Spas</a>
                            <ul>
                                <?php foreach ($categories['spas']['subs'] as $id => $name): ?>
                                <li><a href="products.php?cat=spas&amp;sub=<?= $id ?>"><?= e($name) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="has-drop"><a href="products.php?cat=steam-rooms">Steam &amp; Sauna</a>
                            <ul>
                                <?php foreach (['steam-rooms', 'sauna', 'steam-generators', 'chilled-showers'] as $id): ?>
                                <li><a href="products.php?cat=<?= $id ?>"><?= e($categories[$id]['name']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li><a href="customize.php">Customize</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </nav>
                <div class="actions">
                    <button class="icon-btn" id="searchBtn" aria-label="Search"><?= icon('search') ?></button>
                    <a class="icon-btn" href="wishlist.php" aria-label="Wishlist"><?= icon('heart') ?><i
                            id="wishCount">0</i></a>
                    <a class="icon-btn" href="<?= auth()->check() ? route('account') : route('login') ?>" aria-label="<?= auth()->check() ? 'My account' : 'Log in' ?>" title="<?= auth()->check() ? 'My account' : 'Log in' ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0"/></svg></a>
                    <a class="icon-btn" href="cart.php" aria-label="Shopping cart"><?= icon('bag') ?><i
                            id="cartCount">0</i></a>
                </div>
            </div>
        </div>
        <div class="search" id="search">
            <div class="wrap"><input id="q" type="search"
                    placeholder="Search by name or model, e.g. Joy, Classic, ASBT-6001" autocomplete="off">
                <div id="results"></div>
            </div>
        </div>
    </header>
    <main>