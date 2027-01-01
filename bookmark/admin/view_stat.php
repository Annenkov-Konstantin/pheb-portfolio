<?php session_start(); $title="Правка групп"; require_once "header.php"; $file=file("stat.log");?>
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top">
    <div class="container">
        <a class="navbar-brand entrance-for-autherized" href="#page-top" title="Вы находитесь на странице просмотра статистики страницы indexForAuthorized.php"><h1><i class="fa-solid fa-eye"></i></h1></a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="indexForAuthorized.php" title="Назад к просмотру и редактированию Таблицы пользователей"><h1><i class="fa-solid fa-users-gear"></i></h1></a></li>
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
                	print "<table id='editGroupTable'>";
                    print "<caption><h5 class='text-reverse change-color-animation'>Статистика посещений</h5></caption>";
                    print "<tr class='firstTrOfeditSiteTable'>";
                    print "<td><h6>Время и дата</h6></td><td><h6>Данные о посетителе</h6></td><td><h6>Сервер</h6></td><td><h6>Посещенный URL</h6></td><td><h6>IP пользователя</h6></td>"; //<td><h6>Аутентифицированный пользователь</h6></td><td><h6>Аутентифицированный пользователь c запросом изнутри</h6></td><td><h6>Строка, через которую открыта страница</h6></td>
                    print "</tr>";
                    $fsize=sizeof($file);
                    // Вывод лога в обратном порядке (последняя запись сверху)
                    for($si=sizeof($file)-1; $si+1>sizeof($file)-$fsize; $si--) 
                    {
                        // Разбиваем текущую строку с помощью разделителя "|"
                        $string=explode("|",$file[$si]);
                        $q1[$si]=$string[0]; // дата и время
                        $q2[$si]=$string[1]; // имя 
                        $q3[$si]=$string[2]; // ip 
                        $q4[$si]=$string[3]; // адрес посещения
                        $q5[$si]=$string[4]; //  IP пользователя
                        /*$q6[$si]=$string[5]; //Аутентифицированный пользователь
                        $q7[$si]=$string[6]; // Аутентифицированный пользователь с запросом изнутри 
                        $q8[$si]=$string[7]; // Строка, через которую открыта страница*/
                        print "<tr><td>".$q1[$si]."</td>";
                        print "<td>".$q2[$si]."</td>";
                        print "<td>".$q3[$si]."</td>";
                        print "<td>".$q4[$si]."</td>";
                        print "<td>".$q5[$si]."</td>";
                        /*print "<td>".$q6[$si]."</td>";
                        print "<td>".$q7[$si]."</td>";
                        print "<td>".$q8[$si]."</td>";*/
                        print "</tr>";
                    } 
                    print "</table><br>";
                ?>
        </div>   
	</div>
</section>
        <?php require_once "footer.php"; ?>