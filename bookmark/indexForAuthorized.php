<?php session_start(); $title = "Вход в сервис"; require_once "header.php"; require_once "./admin/stat.php";?>	
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top">
    <div class="container">
        <a class="navbar-brand entrance-for-autherized" href="#page-top">Главная</a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded textToLowerMore portfolio-item mx-auto" data-bs-toggle="modal" href="#showAddSiteModal">Добавить закладку</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded textToLowerMore" href="edit_table.php">К правке закладок</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded textToLowerMore" href="exit.php">Завершить работу</a></li>
                <?php checkAuthenticationAndAuthorization(); ?>
            </ul>
        </div>
    </div>
</nav>
<section class="" id="ServiceOfBookmarks">
    <div class="container">
        <div class="wrapper content">
                <?php	
			        //StartDB();
			        //InitDB(); // Первоначальное создание таблиц
			        //CheckLogin();
                    ShowSites();
			        //ShowAddSite();
                    EndDB();
		        ?>
        </div>   
	</div>
</section>
<?php require_once "footer.php"; ?>
<div class="portfolio-modal modal fade" id="showAddSiteModal" tabindex="-1" aria-labelledby="portfolioModal1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body text-center pb-5">
                    <div class="container">
                        <div class="row justify-content-center center">
                            <div class="col-lg-8">
                                <?php
                                    StartDB();
                                    ShowAddSite();
                                    EndDB();
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
            
