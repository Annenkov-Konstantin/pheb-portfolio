<?php session_start(); $title = "Правка закладок"; require_once "header.php"; ?>
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top textToLower">
    <div class="container">
        <a class="navbar-brand entrance-for-autherized" href="#page-top">Таблица правки закладок</a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded  textToLower" href="indexForAuthorized.php">Вернуться на главную</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded  textToLower" href="exit.php">Завершить работу</a></li>
                <?php checkAuthenticationAndAuthorization(); ?>
            </ul>
        </div>
    </div>
</nav>

<section class="" id="ServiceOfBookmarks">
    <div class="container">
        <div id="entrancePage" class="row justify-content-center">
            <div class="content">
            <h2 class="page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0">Изменить имеющиеся закладки:</h2>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div id="leftLowWidth" class="divider-custom-line iconToLower"></div>
            <div class="divider-custom-icon iconToLower"><i class="fa-solid fa-gears entrance-for-autherized"></i></div>
            <div id="rightLowWidth" class="divider-custom-line lowWidth iconToLower"></div>
        </div>
                <?php	
                    /*if(isset($_SESSION['iduser']))
					{*/
						EditDB();
						EndDB();
					/*}
					else
					{
						header("Location: index.php");
					}*/	
		        ?>
            </div>
        </div>
    </div>
</section>
		



<?php require_once "footer.php"; ?>
