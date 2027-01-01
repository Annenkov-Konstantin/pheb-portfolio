<?php session_start(); $title = "Вход в сервис"; require_once "header.php"; ?>	
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top">
    <div class="container">
        <a class="navbar-brand service-for-autherized" href="#page-top">Сервис визуальных закладок</a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="register.php">Регистрация</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="./admin/index.php">Вход для администратора</a></li>
                
            </ul>
        </div>
    </div>
</nav>
<section class="" id="ServiceOfBookmarks">
    <div class="serviceOfBookmarksEntrancePage">
        <!-- Contact Section Heading-->
        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0 entrance-for-autherized">Вход для зарегистрированных пользователей</h2>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fa-solid fa-user-tie"></i></div>
            <div class="divider-custom-line"></div>
        </div>
        <!-- Contact Section Form-->
        <div id="entrancePage" class="row justify-content-center">
            <div class="">
                <?php	
                    ShowLogin();
		        ?>
            </div>
        </div>
    </div>
</section>
<footer class="copyright py-4 text-center text-white fixed-bottom">
        <div class="container"><small>(с) Анненков 01.11.2023</small></div>

	<!-- Bootstrap core JS-->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

	<script src="https://cdn.jsdelivr.net/npm/animejs@3.0.1/lib/anime.min.js"></script>
	<!-- Core theme JS-->
	<script src="js/scripts.js"></script>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

	<script src="http://code.jquery.com/color/jquery.color-2.1.2.js"></script>

	<script type="module" src="js/main.js"></script>

	<!-- <script src="js/tilt.jquery.min.js"></script> -->
</body>
</html>
			

