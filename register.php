<?php
$pageTitle = "สมัครสมาชิก - MyPortfolio";
include 'includes/header.php';
include 'includes/navbar.php';

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$fullname = $email = $phone = $gender = $birthdate = $branch = $member_type = "";
$isSubmitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isSubmitted = true;
    $fullname    = test_input($_POST["fullname"] ?? "");
    $email       = test_input($_POST["email"] ?? "");
    $phone       = test_input($_POST["phone"] ?? "");
    $gender      = test_input($_POST["gender"] ?? "");
    $birthdate   = test_input($_POST["birthdate"] ?? "");
    $branch      = test_input($_POST["branch"] ?? "");
    $member_type = test_input($_POST["member-type"] ?? "");
}
?>

<main class="max-w-3xl mx-auto px-6 py-12 w-full">
    <div class="rounded-xl border border-slate-300 bg-white p-8 shadow-sm">
        <div class="mb-6 border-b border-slate-200 pb-4">
            <h1 class="text-3xl font-bold text-emerald-600">ยินดีต้อนรับสู่หน้าสมัครสมาชิก</h1>
            <h2 class="text-base font-medium text-slate-600 mt-1">แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์</h2>
        </div>

        <?php if ($isSubmitted): ?>
            <div class="mb-8 rounded-lg border border-emerald-300 bg-emerald-50/70 p-6">
                <div class="flex items-center justify-between border-b border-emerald-200 pb-3 mb-4">
                    <h3 class="text-lg font-bold text-emerald-900">ข้อมูลการสมัครสมาชิกที่ได้รับ</h3>
                    <span class="rounded-full bg-emerald-100 border border-emerald-300 px-3 py-0.5 text-xs font-semibold text-emerald-800">บันทึกสำเร็จ</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-700">
                    <p><strong class="text-slate-900">1. ชื่อ-นามสกุล:</strong> <?php echo $fullname ?: '-'; ?></p>
                    <p><strong class="text-slate-900">2. อีเมล:</strong> <?php echo $email ?: '-'; ?></p>
                    <p><strong class="text-slate-900">3. โทรศัพท์:</strong> <?php echo $phone ?: '-'; ?></p>
                    <p><strong class="text-slate-900">4. เพศ:</strong> <?php echo $gender ?: '-'; ?></p>
                    <p><strong class="text-slate-900">5. วันเดือนปีเกิด:</strong> <?php echo $birthdate ?: '-'; ?></p>
                    <p><strong class="text-slate-900">6. สาขาที่เข้าใช้บริการ:</strong> <?php echo $branch ?: '-'; ?></p>
                    <p class="sm:col-span-2"><strong class="text-slate-900">7. ประเภทสมาชิก (ค่าบริการ):</strong> <?php echo $member_type ? number_format((int)$member_type) . ' บาท/ปี' : '-'; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="space-y-5">
            <div class="flex flex-col gap-1.5">
                <label for="fullname" class="text-sm font-medium text-slate-700">1. ชื่อ-นามสกุล</label>
                <input type="text" name="fullname" id="fullname" placeholder="กรอกชื่อ-นามสกุล" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-medium text-slate-700">2. อีเมล</label>
                    <input type="email" name="email" id="email" placeholder="example@email.com" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="phone" class="text-sm font-medium text-slate-700">3. โทรศัพท์</label>
                    <input type="tel" name="phone" id="phone" placeholder="08X-XXX-XXXX" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <span class="text-sm font-medium text-slate-700">4. เพศ</span>
                    <div class="grid grid-cols-2 gap-3">
                        <label for="gender-male" class="flex items-center gap-2.5 rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 cursor-pointer hover:bg-slate-100 transition">
                            <input type="radio" name="gender" id="gender-male" value="ชาย" class="size-4 accent-black" />
                            <span class="text-sm text-slate-800">ชาย</span>
                        </label>
                        <label for="gender-female" class="flex items-center gap-2.5 rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 cursor-pointer hover:bg-slate-100 transition">
                            <input type="radio" name="gender" id="gender-female" value="หญิง" class="size-4 accent-black" />
                            <span class="text-sm text-slate-800">หญิง</span>
                        </label>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="birthdate" class="text-sm font-medium text-slate-700">5. วันเดือนปีเกิด</label>
                    <input type="date" name="birthdate" id="birthdate" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="branch" class="text-sm font-medium text-slate-700">6. สาขาที่ต้องการใช้บริการ</label>
                <select name="branch" id="branch" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
                    <option value="">-- เลือกสาขา --</option>
                    <option value="สาขาจันทบุรี">สาขาจันทบุรี</option>
                    <option value="สาขาระยอง">สาขาระยอง</option>
                    <option value="สาขาชลบุรี">สาขาชลบุรี</option>
                </select>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-sm font-medium text-slate-700">7. ประเภทสมาชิก</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label for="member-normal" class="flex items-start gap-3 rounded-lg border border-slate-300 bg-slate-50 p-4 cursor-pointer hover:bg-slate-100 transition">
                        <input type="radio" name="member-type" id="member-normal" value="2000" class="mt-0.5 size-4 accent-black" />
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-900">ประเภทสมาชิกปกติ</span>
                            <span class="text-xs text-slate-600 mt-0.5">ค่าบริการปีละ 2,000 บาท</span>
                        </div>
                    </label>

                    <label for="member-premium" class="flex items-start gap-3 rounded-lg border border-slate-300 bg-slate-50 p-4 cursor-pointer hover:bg-slate-100 transition">
                        <input type="radio" name="member-type" id="member-premium" value="10000" class="mt-0.5 size-4 accent-black" />
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-900">ประเภทสมาชิกพรีเมียม</span>
                            <span class="text-xs text-slate-600 mt-0.5">ค่าบริการปีละ 10,000 บาท</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="w-full sm:w-auto cursor-pointer rounded-md bg-black px-8 py-2.5 text-sm font-medium tracking-wide text-white transition hover:opacity-80">
                    Register
                </button>
                <button type="reset" class="w-full sm:w-auto cursor-pointer rounded-md border border-slate-300 bg-white px-6 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                    ล้างข้อมูล
                </button>
            </div>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>