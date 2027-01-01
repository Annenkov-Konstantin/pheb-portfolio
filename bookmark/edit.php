<?php session_start(); $title = "Правка закладки"; require_once "header.php"; ?>
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top">
    <div class="container">
        <a class="navbar-brand textToLower" href="#page-top">Правка закладок</a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
				<li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded textToLowerMore" href="edit_table.php">Назад</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded textToLowerMore" href="indexForAuthorized.php">На главную</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded textToLowerMore" href="exit.php">Завершить работу</a></li>
                <?php checkAuthenticationAndAuthorization(); ?>
            </ul>
        </div>
    </div>
</nav>

<section class="" id="ServiceEditOfBookmarks">
    <div class="container">
        <div id="entrancePage" class="">            
            <h2 class="page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0">Править выбранную закладку:</h2>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fa-solid fa-pen-nib"></i></div>
            <div class="divider-custom-line"></div>
        </div>
			<div class="contenttableEditSite">
                
<?php
				//StartDB();
                EditBookmark();
                EndDB();
?>
			</div>
    	</div>
	</div>
</section>


<?php require_once "footer.php"; ?>

