<?php
$controller = new \App\controller\LoginController() ;
$errors = $data["errors"] ;
?>
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" crossorigin="anonymous" />
<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<section class="vh-100" style="background-color: #eee;">
    <div class="container h-200">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-lg-12 col-xl-11">
                <div class="card text-black" style="border-radius: 25px;">
                    <div class="card-body p-md-5">
                        <div class="row justify-content-center">
                            <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">ورود به سایت</p>

                                <!-- نمایش نوتیفیکیشن‌ها -->
                                <?php
                                if (!empty($data["errors"])) : ?>
                                    <div class="alert alert-danger">
                                        <?php foreach ($data["errors"] as $error) : ?>
                                            <p><?= htmlspecialchars($error) ?></p>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <form method="post" action="" class="mx-1 mx-md-4" novalidate>
                                    <input type="hidden" name="bl_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="text" placeholder="email" name="username" value="<?= htmlspecialchars($username ?? '') ?>" id="form3Example1c" class="form-control <?= !empty($errors['username']) ? 'border-danger' : '' ?>" />
                                            <label class="form-label <?= !empty($errors['username']) ? 'text-danger' : '' ?>" for="form3Example1c">نام کاربری</label>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="password" placeholder="password" name="password" id="form3Example4c" class="form-control <?= !empty($errors['password']) ? 'border-danger' : '' ?>" />
                                            <label class="form-label <?= !empty($errors['password']) ? 'text-danger' : '' ?>" for="form3Example4c">گذرواژه</label>
                                        </div>
                                    </div>

                                    <div class="captchadiv form-check d-flex flex-fill mb-2">
                                        <div class="g-recaptcha <?= !empty($errors['captcha']) ? 'text-danger' : '' ?>" data-sitekey="<?= htmlspecialchars($google_captcha_site_key ?? '') ?>"></div>
                                    </div>
                                    <?php
                                    // ============================================
                                    // 🆕 CAPTCHA (AIOS)
                                    // ============================================
                                    global $aio_wp_security;
                                    $aios_captcha_type = '';

                                    if (isset($aio_wp_security) && isset($aio_wp_security->captcha_obj)) {
                                        $aios_captcha_type = $aio_wp_security->configs->get_value('aiowps_default_captcha');
                                    }

                                    if (!empty($aios_captcha_type) && 'none' !== $aios_captcha_type):
                                        // اسکریپت خارجی (برای reCAPTCHA و Turnstile)
                                    if ('google-recaptcha-v2' === $aios_captcha_type): ?>
                                        <script src="https://www.google.com/recaptcha/api.js?hl=fa" async defer></script>
                                    <?php elseif ('cloudflare-turnstile' === $aios_captcha_type): ?>
                                        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                                    <?php endif; ?>

                                        <div class="aios-captcha-wrap my-3">
                                            <?php $aio_wp_security->captcha_obj->display_captcha_form($aios_captcha_type); ?>
                                        </div>
                                    <?php endif; ?>

                                    <p class="form-check d-flex justify-content-center">
                                        اگر هنوز ثبت نام نکرده اید ؟
                                        <a href="<?= htmlspecialchars($data["register_page_url"] ?? '#') ?>">ثبت نام</a>
                                    </p>

                                    <div class="form-check d-flex justify-content-center mb-5">
                                        فراموشی گذر واژه و نام کاربری؟
                                        <a href="<?= wp_lostpassword_url() ?>">بازگرداندن گذر واژه</a>
                                    </div>




                                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                        <input type="submit" name="submit_login" class="btn btn-primary btn-lg" value="ورود به سیستم">
                                    </div>
                                </form>

                            </div>

                            <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                                <img src="<?= AS_DIR_VIEW_URL ?>/login-register/draw1.webp" class="img-fluid" alt="Sample image" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
