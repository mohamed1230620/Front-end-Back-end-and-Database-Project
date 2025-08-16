<?php 

include './inc/conn.php';
include './inc/form.php';
include './inc/select.php';




include './inc/db_close.php';

?>

<?php include_once'./parts/header.php'; ?>



        <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
            <div class="col-md-5 p-lg-5 mx-auto my-5">
                <h1 class="display-4 fw-normal">  اربح مع شعراوي  <h1>
                <p class="lead fw-normal">  باقي علي فتح التسجيل   </p>
                <h3 id="Countdown"></h3>
                <p class="lead fw-normal">  للسحب علي نسخه مجانيه من الكورس   </p>
                <a class="btn btn-outline-secondary" href="#">Coming soon</a>
            </div>
        </div>

        <ul class="list-group list-group-flush">
            <li class="list-group-item"> تابع البث المباشر علي الفصحة الفيس بوك </li>
            <li class="list-group-item"> البث عباره عن اساله واجوبه </li>
            <li class="list-group-item"> سيكون مدته ساعه  </li>
            <li class="list-group-item"> الرابح يحصل علي نسخه مجانيه  </li>
        </ul>

        <div class="position-relative  text-center ">
            <div class="col-md-5 p-lg-5 mx-auto my-5">
                <form  action="<?php $_SERVER['PHP_SELF'] ?>"  method="POST" >
                <h3>الرجاء ادخل معلوماتك </h3>

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">الاسم الاول </label>
                        <input type="text"  name="FirstName" class="form-control" id="exampleInputEmail1" value="<?php echo $FirstName?>" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text error "><?php echo $errors['FirstNameError'] ?>  </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">الاسم الاخير </label>
                        <input type="text" name="LastName"   class="form-control" id="exampleInputEmail1"  value="<?php echo $LastName?>" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text error "> <?php echo $errors['LastNameError'] ?>  </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">البريد الالكتروني </label>
                        <input type="text" class="form-control" id="exampleInputEmail1"  value="<?php echo $email?>"  aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text error "> <?php echo $errors['emailError'] ?>   </div>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary"> ارسال المعلومات </button>
                </form>
            </div>
        </div>


        <div id="cards"


<?php foreach($users as $user) : ?>
    <h1> <?php echo htmlspecialchars($user['FirstName']) . ' ' .  htmlspecialchars($user['LastName']) . '<br>' .  htmlspecialchars($user['email']) ; ?>  </h1> 
<?php endforeach ; ?>

<?php include_once'./parts/footer.php'; ?>

