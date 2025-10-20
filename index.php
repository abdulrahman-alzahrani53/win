<?php
include './inc/db.php'; 
include './inc/form.php';
include './inc/select.php'; 


include './inc/dbclose.php';

 ?>

<?php include_once './parts/header.php'; ?>


<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
        <img src="data:image/png;base64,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" alt="">
        <h1 class="display-4 fw-normal">اربح مع عبدالرحمن</h1>
        <p class="lead fw-normal">باقي على فتح التسجيل</p>
        <h3 id="countdown"></h3>   
        <p class="lead fw-normal">للسحب على نسخة مجانية من برنامج</p>
        <a class="btn btn-outline-secondary" href="#">Coming soon</a>
    </div>
    
</div>


<ul class="list-group list-group-flush">
    <li class="list-group-item">مشروع الفائز</li>
    <li class="list-group-item">تم ارساله على قيت هب</li>
    <li class="list-group-item">عبدالرحمن حسين الزهراني</li>
</ul>


<form class="mt-5" action="index.php" method="POST">
    <h3>الرجاء ادخل معلوماتك</h3>
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">الاسم الأول</label>
        <input type="text" name="firstName" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        <div id="emailHelp" class="form-text error"></div>
    </div>
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">الاسم الأخير</label>
        <input type="text" name="lastName" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        <div id="emailHelp" class="form-text error"></div>
    </div>
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">البريد الالكتروني</label>
        <input type="text" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        <div id="emailHelp" class="form-text error"></div>
    </div>
    <div class="d-grid gap-2 col-3 mx-auto my-5">
    <button type="submit" name="submit" class="btn btn-primary">إرسال المعلومات</button>
     </div>
</form> 


 

    
    <?php
// يتم تضمين هذا الكود بعد جلب بيانات المستخدمين
// على سبيل المثال: $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
// وتأكد أنك تستخدم فئات Bootstrap لتظهر البطاقات بشكل صحيح.
?>

 <div class="loader-con">
<div     id="loader">
<canvas id="circularLoader" width="200" height="200"></canvas>
 </div>
</div>

<div class="d-grid gap-2 col-6 mx-auto my-5">
    
<button type="button" id = "winner" class="btn btn-primary" >
  الفائز بالسحب هو
</div>
<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">الفائز</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <h1> <?php echo htmlspecialchars($user['firstName']) . ' ' .   htmlspecialchars($user['lastName']); ?> </h1> 
            </div>
            <div class="modal-footer">
              
            </div>
        </div>
    </div>
</div>


<div id="cards" class="row mb-5 pb-5 justify-content-center">
   
   
        
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    
                    <h5 class="card-title text-success">
                        <?php 
                     
                        echo htmlspecialchars($user['firstName']) . ' ' . htmlspecialchars($user['lastName']); 
                        ?>
                    </h5>
                    
                    <p class="card-text text-muted">
                        البريد: <?php echo htmlspecialchars($user['email']); ?>
                    </p>
                    
                </div>
            </div>
        </div>
        
   
    </div>
    
<?php include_once './parts/footer.php'; ?>