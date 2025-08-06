<?php require_once('../includes/header.php'); ?>

<div class="jumbotron">
    <h1 class="display-4">ยินดีต้อนรับสู่ระบบจัดการข้อสอบ!</h1>
    <p class="lead">คุณสามารถจัดการข้อมูลนักเรียน, ข้อสอบ, และตรวจสอบคะแนนได้จากที่นี่</p>
    <hr class="my-4">
    <p>เลือกเมนูด้านบน หรือคลิกการ์ดด้านล่างเพื่อเริ่มต้นใช้งาน</p>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center mb-3">
            <div class="card-body">
                <h5 class="card-title">จัดการนักเรียน</h5>
                <p class="card-text">เพิ่ม, แก้ไข, หรือลบข้อมูลนักเรียน และนำเข้ารายชื่อจากไฟล์ Excel</p>
                <a href="manage_students.php" class="btn btn-primary">ไปที่หน้าจัดการนักเรียน</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center mb-3">
            <div class="card-body">
                <h5 class="card-title">จัดการข้อสอบ</h5>
                <p class="card-text">อัปโหลดชุดข้อสอบพร้อมเฉลยจากไฟล์ เพื่อสร้างคลังข้อสอบ</p>
                <a href="upload_questions.php" class="btn btn-primary">ไปที่หน้าจัดการข้อสอบ</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center mb-3">
            <div class="card-body">
                <h5 class="card-title">ดูคะแนนนักเรียน</h5>
                <p class="card-text">ตรวจสอบผลการสอบและคะแนนของนักเรียนแต่ละคน แยกตามห้องเรียน</p>
                <a href="view_scores.php" class="btn btn-primary">ไปที่หน้าดูคะแนน</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>