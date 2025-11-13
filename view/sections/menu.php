<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= \AsInc\Helper::route("home") ?>" class="brand-link">
        <img src="<?= AS_DIR_VIEW_URL ?>dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">پنل کاربری</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar" style="direction: ltr">
        <div style="direction: rtl">
            <!-- Sidebar user panel -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="<?= $data["user_avatar"] ?>" class="img-circle elevation-2" alt="User  Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block"><?= $data["display_user_name"] ?></a>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <?php foreach ($data["menu"] as $section): ?>
                        <?php if (count($section['links']) > 0): // فقط اگر لینک داشته باشه نمایش بده ?>
                            <?php if ($section['title'] === 'خروج'): // لینک خروج بدون treeview ?>
                                <?php foreach ($section['links'] as $link): ?>
                                    <li class="nav-item">
                                        <a href="<?= $link['url'] ?>" class="nav-link<?= $link['active'] ? ' active' : '' ?>">
                                            <i class="nav-icon <?= $section['icon'] ?>"></i>
                                            <p><?= $link['title'] ?></p>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: // بخش‌های treeview ?>
                                <li class="nav-item has-treeview<?= $section['open'] ? ' menu-open' : '' ?>">
                                    <a href="#" class="nav-link<?= $section['active'] ? ' active' : '' ?>">
                                        <i class="nav-icon <?= $section['icon'] ?>"></i>
                                        <p>
                                            <?= $section['title'] ?>
                                            <i class="right fa fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <?php foreach ($section['links'] as $link): ?>
                                            <?php if ($link['show']): ?>
                                                <li class="nav-item">
                                                    <a href="<?= $link['url'] ?>" class="nav-link<?= $link['active'] ? ' active' : '' ?>">
                                                        <i class="fa fa-circle-o nav-icon"></i>
                                                        <p><?= $link['title'] ?></p>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
    </div>
    <!-- /.sidebar -->
</aside>
