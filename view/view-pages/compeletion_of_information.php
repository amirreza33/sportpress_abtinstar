<?php
$controller = new \App\controller\compeletionOfInformation();
?>
<div class="row">
    <section class="col-lg-12">
        <?php

        echo $data["display_notice"]; ?>
    </section>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="alert alert-warning text-center" role="alert" style="font-size: 1.1rem;">
                کاربر گرامی، برای استفاده از تمام قابلیت‌ها و استفاده از برنامه ابتدا می‌بایست اطلاعات خود را تکمیل کنید.
            </div>
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4>تکمیل اطلاعات کاربری</h4>
                </div>
                <div class="card-body">

                    <form id="completeProfileForm" method="post" enctype="multipart/form-data" novalidate>
                        <!-- نقش کاربر -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block mb-2">نقش کاربر (حداقل یک مورد انتخاب شود):</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="rolePlayer" name="roles[]" value="player" required
                                    <?php echo (isset($data['user_data']['roles']) && in_array('player', $data['user_data']['roles'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="rolePlayer">بازیکن</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="roleReferee" name="roles[]" value="referee" required
                                    <?php echo (isset($data['user_data']['roles']) && in_array('referee', $data['user_data']['roles'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="roleReferee">داور</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="roleOrganizer" name="roles[]" value="organizer" required
                                    <?php echo (isset($data['user_data']['roles']) && in_array('organizer', $data['user_data']['roles'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="roleOrganizer">برگزار کننده</label>
                            </div>
                            <?php if ($this->notice->get_notice('roles', 'error')): ?>
                                <div class="text-danger small mt-2"><?php echo $this->notice->get_notice('roles', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- رشته بازیکن -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block mb-2">رشته بازیکن (حداقل یک مورد انتخاب شود):</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="sportSnooker" name="player_sports[]" value="snooker" required
                                    <?php echo (isset($data['user_data']['player_sports']) && in_array('snooker', $data['user_data']['player_sports'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="sportSnooker">اسنوکر</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="sportHibal" name="player_sports[]" value="hibal" required
                                    <?php echo (isset($data['user_data']['player_sports']) && in_array('hibal', $data['user_data']['player_sports'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="sportHibal">هی بال</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="sportFoosball" name="player_sports[]" value="foosball" required
                                    <?php echo (isset($data['user_data']['player_sports']) && in_array('foosball', $data['user_data']['player_sports'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="sportFoosball">فوتبال دستی</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="pocket" name="player_sports[]" value="pocket" required
                                    <?php echo (isset($data['user_data']['player_sports']) && in_array('pocket', $data['user_data']['player_sports'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="pocket">ایت بال</label>
                            </div>
                            <?php if ($this->notice->get_notice('player_sports', 'error')): ?>
                                <div class="text-danger small mt-2"><?php echo $this->notice->get_notice('player_sports', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- نام -->
                        <div class="mb-3">
                            <label for="firstName" class="form-label">نام</label>
                            <input type="text" class="form-control" id="firstName" name="first_name" placeholder="نام خود را وارد کنید" required
                                   value="<?php echo isset($data['user_data']['first_name']) ? htmlspecialchars($data['user_data']['first_name']) : ''; ?>">
                            <?php if ($this->notice->get_notice('first_name', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('first_name', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- نام خانوادگی -->
                        <div class="mb-3">
                            <label for="lastName" class="form-label">نام خانوادگی</label>
                            <input type="text" class="form-control" id="lastName" name="last_name" placeholder="نام خانوادگی خود را وارد کنید" required
                                   value="<?php echo isset($data['user_data']['last_name']) ? htmlspecialchars($data['user_data']['last_name']) : ''; ?>">
                            <?php if ($this->notice->get_notice('last_name', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('last_name', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- موبایل -->
                        <div class="mb-3">
                            <label for="mobile" class="form-label">موبایل</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="مثال: 09123456789" pattern="^09\d{9}$" required
                                   value="<?php echo isset($data['user_data']['mobile']) ? htmlspecialchars($data['user_data']['mobile']) : ''; ?>">
                            <?php if ($this->notice->get_notice('mobile', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('mobile', 'error'); ?></div>
                            <?php endif; ?>
                            <?php if ($this->notice->get_notice('mobile_format', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('mobile_format', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- کد ملی -->
                        <div class="mb-3">
                            <label for="nationalCode" class="form-label">کد ملی</label>
                            <input type="text" class="form-control" id="nationalCode" name="national_code" placeholder="کد ملی ۱۰ رقمی" pattern="^\d{10}$" required
                                   value="<?php echo isset($data['user_data']['national_code']) ? htmlspecialchars($data['user_data']['national_code']) : ''; ?>">
                            <?php if ($this->notice->get_notice('national_code', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('national_code', 'error'); ?></div>
                            <?php endif; ?>
                            <?php if ($this->notice->get_notice('national_code_format', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('national_code_format', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- آدرس اینستا (اختیاری) -->
                        <div class="mb-3">
                            <label for="instagram" class="form-label">آدرس اینستا (اختیاری)</label>
                            <input type="url" class="form-control" id="instagram" name="instagram" placeholder="https://instagram.com/username"
                                   value="<?php echo isset($data['user_data']['instagram']) ? htmlspecialchars($data['user_data']['instagram']) : ''; ?>">
                            <?php if ($this->notice->get_notice('instagram_format', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('instagram_format', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- نام باشگاه (اختیاری) -->
                        <div class="mb-3">
                            <label for="clubName" class="form-label">نام باشگاه (اختیاری)</label>
                            <input type="text" class="form-control" id="clubName" name="club_name" placeholder="نام باشگاه خود را وارد کنید"
                                   value="<?php echo isset($data['user_data']['club_name']) ? htmlspecialchars($data['user_data']['club_name']) : ''; ?>">
                        </div>

                        <!-- نام هیئت -->
                        <div class="mb-3">
                            <label for="boardName" class="form-label">نام هیئت</label>
                            <input type="text" class="form-control" id="boardName" name="board_name" placeholder="نام هیئت را وارد کنید" required
                                   value="<?php echo isset($data['user_data']['board_name']) ? htmlspecialchars($data['user_data']['board_name']) : ''; ?>">
                            <?php if ($this->notice->get_notice('board_name', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('board_name', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- کشور -->
                        <div class="mb-3">
                            <label for="country" class="form-label">کشور</label>
                            <select class="form-select" id="country" name="country" required>
                                <option value="">انتخاب کشور</option>
                                <option value="iran" <?php echo (isset($data['user_data']['country']) && $data['user_data']['country'] === 'iran') ? 'selected' : ''; ?>>ایران</option>
                                <option value="turkey" <?php echo (isset($data['user_data']['country']) && $data['user_data']['country'] === 'turkey') ? 'selected' : ''; ?>>ترکیه</option>
                                <option value="usa" <?php echo (isset($data['user_data']['country']) && $data['user_data']['country'] === 'usa') ? 'selected' : ''; ?>>ایالات متحده آمریکا</option>
                            </select>
                            <?php if ($this->notice->get_notice('country', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('country', 'error'); ?></div>
                            <?php endif; ?>
                            <div class="invalid-feedback">لطفاً کشور را انتخاب کنید.</div>
                        </div>

                        <!-- استان -->
                        <div class="mb-3">
                            <label for="province" class="form-label">استان</label>
                            <select class="form-select" id="province" name="province" required <?php echo (isset($data['user_data']['country']) && $data['user_data']['country'] !== '') ? '' : 'disabled'; ?>>
                                <option value=""><?php echo (isset($data['user_data']['country']) && $data['user_data']['country'] !== '') ? 'انتخاب استان' : 'ابتدا کشور را انتخاب کنید'; ?></option>
                                <!-- استان‌ها با جاوااسکریپت پر می‌شوند -->
                            </select>
                            <?php if ($this->notice->get_notice('province', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('province', 'error'); ?></div>
                            <?php endif; ?>
                            <div class="invalid-feedback">لطفاً استان را انتخاب کنید.</div>
                        </div>

                        <!-- شهر -->
                        <div class="mb-3">
                            <label for="city" class="form-label">شهر</label>
                            <select class="form-select" id="city" name="city" required <?php echo (isset($data['user_data']['province']) && $data['user_data']['province'] !== '') ? '' : 'disabled'; ?>>
                                <option value=""><?php echo (isset($data['user_data']['province']) && $data['user_data']['province'] !== '') ? 'انتخاب شهر' : 'ابتدا استان را انتخاب کنید'; ?></option>
                                <!-- شهرها با جاوااسکریپت پر می‌شوند -->
                            </select>
                            <?php if ($this->notice->get_notice('city', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('city', 'error'); ?></div>
                            <?php endif; ?>
                            <div class="invalid-feedback">لطفاً شهر را انتخاب کنید.</div>
                        </div>

                        <!-- ملیت -->
                        <div class="mb-3">
                            <label for="nationality" class="form-label">ملیت</label>
                            <input type="text" class="form-control" id="nationality" name="nationality" placeholder="ملیت خود را وارد کنید" required
                                   value="<?php echo isset($data['user_data']['nationality']) ? htmlspecialchars($data['user_data']['nationality']) : ''; ?>">
                            <?php if ($this->notice->get_notice('nationality', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('nationality', 'error'); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- آپلود تصویر -->
                        <div class="mb-4">
                            <label for="profileImage" class="form-label">آپلود تصویر</label>
                            <input class="form-control" type="file" id="profileImage" name="profile_image" accept="image/*" <?php echo (empty($data['user_data']['avatar_url'])) ? 'required' : ''; ?>>
                            <?php if ($this->notice->get_notice('profile_image', 'error')): ?>
                                <div class="text-danger small mt-1"><?php echo $this->notice->get_notice('profile_image', 'error'); ?></div>
                            <?php endif; ?>
                            <div class="invalid-feedback">لطفاً یک تصویر معتبر انتخاب کنید.</div>
                            <?php if (!empty($data['user_data']['avatar_url'])): ?>
                                <div class="mt-2">
                                    <img src="<?php echo esc_url($data['user_data']['avatar_url']); ?>" alt="تصویر پروفایل" style="max-width: 150px; border-radius: 5px;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg">ثبت اطلاعات</button>
                        </div>
                    </form>

                    <script>
                        // داده نمونه استان‌ها و شهرها برای هر کشور
                        const data = {
                            iran: {
                                provinces: {
                                    tehran: ['تهران', 'ری', 'شمیرانات', 'شهریار', 'اسلامشهر', 'پردیس', 'دماوند', 'پاکدشت', 'ورامین', 'رباط‌کریم', 'فردوسیه'],
                                    esfahan: ['اصفهان', 'کاشان', 'نجف‌آباد', 'خمینی‌شهر', 'شاهین‌شهر', 'فلاورجان', 'برخوار', 'لنجان', 'زرین‌شهر', 'سمیرم'],
                                    fars: ['شیراز', 'مرودشت', 'کازرون', 'فسا', 'جهرم', 'لارستان', 'مرودشت', 'ممسنی', 'نی‌ریز', 'استهبان'],
                                    khuzestan: ['اهواز', 'دزفول', 'اندیمشک', 'آبادان', 'خرمشهر', 'بهبهان', 'شادگان', 'مسجدسلیمان', 'رامهرمز'],
                                    mazandaran: ['ساری', 'بابل', 'آمل', 'قائم‌شهر', 'نکا', 'تنکابن', 'چالوس', 'نور', 'بابلسر'],
                                    khorasan_razavi: ['مشهد', 'نیشابور', 'سبزوار', 'تربت‌حیدریه', 'قوچان', 'گناباد', 'خواف', 'فریمان'],
                                    azarbaijan_east: ['تبریز', 'مرند', 'مراغه', 'میانه', 'اهر', 'سراب', 'بستان‌آباد', 'هریس'],
                                    azarbaijan_west: ['ارومیه', 'خوی', 'ماکو', 'بوکان', 'میاندوآب', 'نقده', 'سلماس', 'پیرانشهر'],
                                    khorasan_south: ['بیرجند', 'قاین', 'نهبندان', 'سربیشه', 'درمیان'],
                                    khorasan_north: ['بجنورد', 'اسفراین', 'شیروان', 'جاجرم', 'گرمه'],
                                    golestan: ['گرگان', 'گنبدکاووس', 'آق‌قلا', 'بندرترکمن', 'علی‌آبادکتول'],
                                    zanjan: ['زنجان', 'ابهر', 'خرمدره', 'ایجرود', 'ماه‌نشان'],
                                    semnan: ['سمنان', 'شاهرود', 'دامغان', 'گرمسار', 'مهدی‌شهر'],
                                    qom: ['قم'],
                                    markazi: ['اراک', 'ساوه', 'خمین', 'دلیجان', 'محلات', 'کمیجان'],
                                    yazd: ['یزد', 'میبد', 'اردکان', 'بافق', 'مهریز'],
                                    chaharmahal_bakhtiari: ['شهركرد', 'بروجن', 'فارسان', 'لردگان'],
                                    kohgiluyeh_boyerahmad: ['یاسوج', 'دوگنبدان', 'دهدشت'],
                                    ilam: ['ایلام', 'دهلران', 'مهران', 'آبدانان'],
                                    kerman: ['کرمان', 'رفسنجان', 'سیرجان', 'بم', 'جیرفت', 'زرند', 'بردسیر'],
                                    kordestan: ['سنندج', 'دیواندره', 'سقز', 'بانه', 'مریوان'],
                                    lorestan: ['خرم‌آباد', 'دورود', 'کوهدشت', 'بروجرد', 'الشتر'],
                                    hamadan: ['همدان', 'ملایر', 'نهاوند', 'کبودرآهنگ'],
                                    ardebil: ['اردبیل', 'مشگین‌شهر', 'خلخال', 'نمین'],
                                    bushehr: ['بوشهر', 'دیر', 'کنگان', 'گناوه'],
                                    hormozgan: ['بندرعباس', 'قشم', 'بندر لنگه', 'میناب'],
                                    ilam: ['ایلام', 'دهلران', 'مهران'],
                                    north_khorasan: ['بجنورد', 'شیروان', 'اسفراین'],
                                    south_khorasan: ['بیرجند', 'قاین', 'نهبندان'],
                                    alborz: ['کرج', 'طالقان', 'نظرآباد', 'اشتهارد'],
                                    qazvin: ['قزوین', 'آبیک', 'بوئین‌زهرا'],
                                    semnan: ['سمنان', 'شاهرود', 'دامغان'],
                                    golestan: ['گرگان', 'گنبدکاووس', 'آق‌قلا'],
                                    mazandaran: ['ساری', 'بابل', 'آمل'],
                                    gilan: ['رشت', 'لاهیجان', 'آستانه اشرفیه'],
                                    khuzestan: ['اهواز', 'دزفول', 'آبادان'],
                                    esfahan: ['اصفهان', 'کاشان', 'نجف‌آباد'],
                                    fars: ['شیراز', 'مرودشت', 'کازرون'],
                                    yazd: ['یزد', 'میبد', 'اردکان'],
                                    kerman: ['کرمان', 'رفسنجان', 'سیرجان'],
                                    kordestan: ['سنندج', 'دیواندره', 'سقز'],
                                    lorestan: ['خرم‌آباد', 'دورود', 'بروجرد'],
                                    hamadan: ['همدان', 'ملایر', 'نهاوند'],
                                    ardebil: ['اردبیل', 'مشگین‌شهر', 'خلخال'],
                                    bushehr: ['بوشهر', 'دیر', 'کنگان'],
                                    hormozgan: ['بندرعباس', 'قشم', 'میناب'],
                                    ilam: ['ایلام', 'دهلران', 'مهران']
                                }
                            }
                            ,
                            turkey: {
                                provinces: {
                                    istanbul: ['استانبول', 'بکیرکوی', 'کادیکوی'],
                                    ankara: ['آنکارا', 'چانکایا', 'کوزایلی'],
                                    izmir: ['ازمیر', 'کوناک', 'کارشیاکا']
                                }
                            },
                            usa: {
                                provinces: {
                                    california: ['لس‌آنجلس', 'سان‌فرانسیسکو', 'سن‌دیگو'],
                                    texas: ['هوستون', 'دالاس', 'آستین'],
                                    newyork: ['نیویورک', 'بافلو', 'رچستر']
                                }
                            }
                        };

                        const countrySelect = document.getElementById('country');
                        const provinceSelect = document.getElementById('province');
                        const citySelect = document.getElementById('city');

                        countrySelect.addEventListener('change', function() {
                            const country = this.value;
                            provinceSelect.innerHTML = '';
                            citySelect.innerHTML = '';
                            citySelect.disabled = true;

                            if (country && data[country]) {
                                provinceSelect.disabled = false;
                                provinceSelect.innerHTML = '<option value="">انتخاب استان</option>';
                                for (const prov in data[country].provinces) {
                                    const option = document.createElement('option');
                                    option.value = prov;
                                    option.textContent = prov.charAt(0).toUpperCase() + prov.slice(1);
                                    provinceSelect.appendChild(option);
                                }
                            } else {
                                provinceSelect.disabled = true;
                                provinceSelect.innerHTML = '<option value="">ابتدا کشور را انتخاب کنید</option>';
                                citySelect.disabled = true;
                                citySelect.innerHTML = '<option value="">ابتدا استان را انتخاب کنید</option>';
                            }
                        });

                        provinceSelect.addEventListener('change', function() {
                            const country = countrySelect.value;
                            const province = this.value;
                            citySelect.innerHTML = '';

                            if (country && province && data[country] && data[country].provinces[province]) {
                                citySelect.disabled = false;
                                citySelect.innerHTML = '<option value="">انتخاب شهر</option>';
                                data[country].provinces[province].forEach(city => {
                                    const option = document.createElement('option');
                                    option.value = city;
                                    option.textContent = city;
                                    citySelect.appendChild(option);
                                });
                            } else {
                                citySelect.disabled = true;
                                citySelect.innerHTML = '<option value="">ابتدا استان را انتخاب کنید</option>';
                            }
                        });


                        const playerSportsError = document.getElementById('playerSportsError');

                        form.addEventListener('submit', function(event) {
// اعتبارسنجی نقش‌ها
                            const checkedRoles = form.querySelectorAll('input[name="roles[]"]:checked');
                            if (checkedRoles.length === 0) {
                                rolesError.style.display = 'block';
                                event.preventDefault();
                                event.stopPropagation();
                            } else {
                                rolesError.style.display = 'none';
                            }

// اعتبارسنجی رشته بازیکن
                            const checkedSports = form.querySelectorAll('input[name="player_sports[]"]:checked');
                            if (checkedSports.length === 0) {
                                playerSportsError.style.display = 'block';
                                event.preventDefault();
                                event.stopPropagation();
                            } else {
                                playerSportsError.style.display = 'none';
                            }

// اعتبارسنجی فرم کلی
                            if (!form.checkValidity()) {
                                event.preventDefault();
                                event.stopPropagation();
                            }

                            form.classList.add('was-validated');
                        });

                    </script>

                </div>
            </div>
        </div>
    </div>


</div>

