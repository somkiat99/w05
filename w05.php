<?php
$pageTitle = "ผลการสมัครสมาชิก - W05";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="flex flex-col">
    <h1 class="text-4xl text-emerald-500">ข้อมูลการสมัครสมาชิก</h1>
    <div>
        <?php
        $fullname = $_POST["fullname"] ?? "";
        $email = $_POST["email"] ?? "";
        $phone = $_POST["phone"] ?? "";
        $memberType = $_POST["member-type"] ?? "";

        echo "ชื่อ: " . $fullname . "<br>";
        echo "อีเมล: " . $email . "<br>";
        echo "โทรศัพท์: " . $phone . "<br>";
        echo "ประเภทสมาชิก (ราคา): " . $memberType . " บาท<br>";
        ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>