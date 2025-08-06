$(document).ready(function() {

    // จัดการฟอร์มเพิ่มนักเรียน
    $('#addStudentForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: '../api/teacher_handler.php',
            data: $(this).serialize(), // ส่งข้อมูลทั้งหมดในฟอร์มไป
            dataType: 'json',
            success: function(response) {
                var alertBox = $('#add-student-alert');
                if (response.success) {
                    alertBox.removeClass('alert-danger').addClass('alert-success').html(response.message).show();
                    // หลังจากสำเร็จ ให้ล้างฟอร์ม
                    $('#addStudentForm')[0].reset();
                    // หน่วงเวลา 2 วินาทีแล้วโหลดหน้าเว็บใหม่เพื่ออัปเดตตาราง
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    alertBox.removeClass('alert-success').addClass('alert-danger').html(response.message).show();
                }
            },
            error: function() {
                var alertBox = $('#add-student-alert');
                alertBox.removeClass('alert-success').addClass('alert-danger').html('เกิดข้อผิดพลาดในการเชื่อมต่อ').show();
            }
        });
    });

});