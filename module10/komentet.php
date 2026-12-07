<?php
/*
Leke
Nuk i ke match emrat e kolonave, ne database i ke me shkronja te vogla.
Te file dashboard mrena foreach permisoje edhe foreach duhet me bo $Users as $user jo $getUsers,dmth ti i ke bo fetch edhe nuk i ke perdor te dhenat.
ne file dashboard apet ne table < > po mungojne ne td.

Daris
ne file dashboard ke harru me mshel h2 edhe th.
ne file dashboard te foreach duhet $users as $user, se tani po i marrim nje user per rresht edhe tani ne secilin rresht $user["id"].
ne file dashboard rreshti 59 emri i file duhet me qene index.php jo .html.
Edhe ne file index rreshti 34 ke harru me mshel linkun </a>.

Nar
Ne file connection duhet me kane veq lidhja me database, largoje formen prej atyhit,
forma duhet me qene veq ne file index.
Ne file index rreshti 34 duhet me ndrru pjesen action add.php, duhet me bo index.php.
Ne file dashboard ne foreach duhet me qene $users as $us
er, ndroje njehere te rreshti 25 e bon $users edhe tani edhe te rreshti 39.

Bleron
Ne database kolone e ke username e jo email, edhe password e ke int.
Ose fshije database edhe niher e bon prej fillimit ose ekzekutoje qit pjese te kodit ne SQL mrena phpMyAdmin:

  ALTER TABLE users
    CHANGE username email VARCHAR(255) NOT NULL,
    MODIFY password VARCHAR(255) NOT NULL;

edhe ne file dashboard rreshti 26 eshte double (execute).
edhe nuk e ke mshel tr, rreshti 46.

Ronat
Ne file index rreshti 36 duhet me ndrru pjesen action add.php, duhet me bo index.php.
Kolonen id ne database e paske me ID te madhe, dmth duhet me ndrru ne rreshtin 42 $user['ID'].
Edhe emri i databazes eshte gabim, e ke vetem digital, largo 2 ne file connection.

Tuana
Kur e paske kriju tabelen, kolona password ka mbet int e tash i ruan vetem numrat.
Ose fshije database ose ekzekutoje qit pjese te kodit mrena SQL ne phpMyAdmin:

  ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
*/
?>