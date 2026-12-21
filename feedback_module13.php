<?php
/*
Feedback - Riga

1. register.php, rreshti 25
   Emri i variables nuk bon match me rreshtin 21.
   Te rreshti 21 e ke $hashedpassword, te rreshti 25 e ke shkru $hashespassword.
   Duhet me qene $hashedpassword ne te dyja.
2. indeks.php, rreshti 8
   Largoje password-in "12345678" sepse nuk e dim a e ka shkru ate useri.
   Password-in e marrim prej formes. Ne vend te rreshtit 8 shkruaj:
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
3. dashboard.php, rreshti 51
   E ke harru me e mshel </td>.
4. login.php, rreshti 5
   Ne vend te fw= normal duhet me qene fw-normal.

Feedback - Bleroni

1. connection.php
   Lidhja me database nuk eshte. File connection.php mungon fare.
   Krijoje dhe include-oje me te njejtin emer edhe te register.php edhe te loginLogic.php.
2. login.php, rreshti 6
   Pjesa e action nuk eshte e plotesuar. Duhet me qene:
   <form action="loginLogic.php" method="post" class="w-25">
3. login.php, rreshti 11 dhe 14
   Duhet me qene name="username" dhe name="password".
4. signup.php, rreshti 14
   Duhet me qene name="password", e ke shkru "assword".
5. signup.php dhe login.php
   Te butoni mungon name="submit".
6. header.php
   Largoje </body> dhe </html>, ato mbyllen ne footer.php.
7. loginLogic.php, rreshti 3
   Ka gabim drejtshkrimor te emri i file-it (comecction.php).
8. Database
   Kolona password qenka int, duhet me qene varchar. Ekzekuto ne SQL:
   ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
   DELETE FROM users;
9. dashboard.php
   File-i mungon. Nese bon login, s'ka ku me te dergu linku.

Feedback - Ronati

1. signup.php dhe login.php
   Butoni eshte jashte formes. </form> duhet me qene pas butonit.
2. login.php, rreshti 13 dhe 16
   Duhet me qene name="username" dhe name="password".
3. loginlogic.php, rreshti 19
   Duhet me qene "select * from users ...", jo "select username from users ...".
   Perndryshe kolona password nuk merret prej database.
4. register.php, rreshti 25
   Nese useri ekziston, linku duhet me te dergu te login.php, jo te signup.php.
5. register.php (rreshti 9 dhe 10) dhe loginLogic.php (rreshti 10 dhe 11)
   Leje vetem $_POST['username'] dhe $_POST['password'].
6. header.php
   Largoje </body> dhe </html>, ato mbyllen ne footer.php.

Feedback - Daris

1. login.php, rreshti 10 dhe 12
   Duhet me qene name="username" dhe name="password".
2. login.php, rreshti 14
   Teksti i butonit duhet me qene "sign in", jo "sign up".
3. loginLogic.php, rreshti 22
   Te location duhet me qene "Location:" jo "location;".
   header('Location: dashboard.php');
4. loginLogic.php, rreshti 26
   Eshte nje < teper te pjesa <</a>.
5. dashboard.php
   Nuk qenka bere update. Mshel </h2> dhe </th>, dhe ndrysho
   foreach($users as $users) ne foreach($users as $user).

Feedback - Tuana

1. loginLogic.php, rreshti 6
   Duhet me qene 'submit', eshte shkru gabim 'sumbit'.
2. register.php, rreshti 5
   Njejt, 'sumbit' duhet me qene 'submit'.
3. signup.php
   Te input-i i password-it, name duhet me qene "password" me p te vogel.
4. register.php, rreshti 14
   Mungon barazimi. Duhet me qene: where username=:username
5. login.php
   Rreshti 9 duhet name="username", rreshti 11 name="password",
   dhe rreshti 13 teksti i butonit duhet "Sign in" jo "Sign up".
6. edit.php, rreshti 6
   Nuk duhet me qene fjala "all" aty, dhe tabela eshte "users" jo "user":
   select * from users where id=:id
7. edit.php, rreshti 33
   "password" eshte shkru gabim (pasawword).
8. update.php, rreshti 10
   Duhet me qene "update users", jo "update user".

   
      Feedback - Bleroni

1. connection.php
   Lidhja me database nuk eshte. File connection.php mungon fare.
   Krijoje dhe include-oje me te njejtin emer edhe te register.php edhe te loginLogic.php.
2. login.php, rreshti 6
   Pjesa e action nuk eshte e plotesuar. Duhet me qene:
   <form action="loginLogic.php" method="post" class="w-25">
3. login.php, rreshti 11 dhe 14
   Duhet me qene name="username" dhe name="password".
4. signup.php, rreshti 14
   Duhet me qene name="password", e ke shkru "assword".
5. signup.php dhe login.php
   Te butoni mungon name="submit".
6. header.php
   Largoje </body> dhe </html>, ato mbyllen ne footer.php.
7. loginLogic.php, rreshti 3
   Ka gabim drejtshkrimor te emri i file-it (comecction.php).
8. Database
   Kolona password qenka int, duhet me qene varchar. Ekzekuto ne SQL:
   ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
   DELETE FROM users;
9. dashboard.php
   File-i mungon. Nese bon login, s'ka ku me te dergu linku.



   */

?>
