<?php require_once('../includes/header.php'); ?>

<h3>จัดการนักเรียน</h3>
<p>คุณสามารถเพิ่มนักเรียนทีละคน หรืออัปโหลดรายชื่อจากไฟล์ได้ที่นี่</p>

<div class="row">
    <div class="col-md-5">
        <h4><_io.MdPersonAdd/> เพิ่มนักเรียนใหม่</h4>
        <form id="addStudentForm">
            <div id="add-student-alert" class="alert" style="display:none;"></div>
            <div class="form-group">
                <label for="student_fullname">ชื่อ-นามสกุล</label>
                <input type="text" class="form-control" id="student_fullname" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="student_username">ชื่อผู้ใช้ (Username)</label>
                <input type="text" class="form-control" id="student_username" name="username" required>
            </div>
            <div class="form-group">
                <label for="student_password">รหัสผ่าน</label>
                <input type="password" class="form-control" id="student_password" name="password" required>
            </div>
            <div class="form-group">
                <label for="student_class_group">ห้อง/กลุ่ม</label>
                <input type="text" class="form-control" id="student_class_group" name="class_group">
            </div>
            <input type="hidden" name="action" value="add_student">
            <button type="submit" class="btn btn-success">เพิ่มนักเรียน</button>
        </form>
    </div>

    <div class="col-md-7">
        <h4><i class="fa fa-file-excel-o"></i> นำเข้ารายชื่อนักเรียนจากไฟล์</h4>
        <div class="card bg-light p-3">
            <p>ฟังก์ชันนี้จะพร้อมใช้งานในเร็วๆ นี้</p>
        </div>
    </div>
</div>

<hr>

<h4>รายชื่อนักเรียนในระบบ</h4>
<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>ชื่อ-นามสกุล</th>
                <th>Username</th>
                <th>ห้อง/กลุ่ม</th>
                <th>สถานะ</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // ดึงข้อมูลนักเรียนจากฐานข้อมูล
            $sql = "SELECT id, full_name, username, class_group, status FROM users WHERE user_role = 'student' ORDER BY id DESC";
            $result = mysql_query($sql);
            if (mysql_num_rows($result) > 0) {
                $count = 1;
                while($row = mysql_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $count++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['class_group']) . "</td>";
                    echo "<td>" . ($row['status'] == 'active' ? '<span class="badge badge-success">ปกติ</span>' : '<span class="badge badge-danger">ไม่ใช้งาน</span>') . "</td>";
                    echo '<td><button class="btn btn-sm btn-warning">แก้ไข</button> <button class="btn btn-sm btn-danger">ลบ</button></td>';
                    echo "</tr>";
                }
            } else {
                echo '<tr><td colspan="6" class="text-center">ยังไม่มีข้อมูลนักเรียนในระบบ</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once('../includes/footer.php'); ?>