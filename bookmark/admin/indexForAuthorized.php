<?php session_start(); $title="Вход для администратора"; require_once "header.php";?>
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top">
    <div class="container">
        <a class="navbar-brand entrance-for-autherized" href="#page-top" title="Вы находитесь на странице редактирования Таблицы 'Клиенты'"><h1><i class="fa-solid fa-users-gear"></i></h1></a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="show_table_user_group.php" title="К просмотру и редактированию Таблицы 'Группы'"><h1><i class="fa-solid fa-table-list"></i></h1></a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="view_stat.php" title="Смотреть статистику"><h1><i class="fa-solid fa-eye"></i></h1></a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="reset_all.php" title="Удалить Таблицы БД и пересоздать их заново"><h1><i class="fa-brands fa-expeditedssl"></i></h1></a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="../indexForAuthorized.php" title="К просмотру Ваших закладок"><h1><i class="fa-solid fa-bookmark"></i></h1></a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="exit.php" title="Завершить сеанс"><h1><i class="fa-solid fa-arrow-right-to-bracket"></i></h1></a></li>
            </ul>
        </div>
    </div>
</nav>
<section class="page-section_4" id="ServiceOfBookmarks">
    <div class="serviceOfBookmarksEntrancePage">
        <!-- Contact Section Heading-->
        <h2 class="page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0">Панель администрирования</h2>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fa-brands fa-fort-awesome"></i></div>
            <div class="divider-custom-line"></div>
        </div>
        <!-- Contact Section Form-->
        <div class="wrapper content">
                <?php
                StartDB();
                CheckAdmin();
                EndDB();
                ?>
        </div>   
	</div>
</section>
<?php require_once "footer.php";?>