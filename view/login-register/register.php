<?php
$controller = new \App\controller\RegisterController();
$errors = $data["errors"];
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

                                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">ثبت نام در سایت</p>

                                <!-- نمایش نوتیفیکیشن‌ها -->
                                <?php if (!empty($data["errors"])) : ?>
                                    <div class="alert alert-danger">
                                        <?php foreach ($data["errors"] as $error) : ?>
                                            <p><?= htmlspecialchars($error) ?></p>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <form method="post" action="" class="mx-1 mx-md-4" novalidate>
                                    <input type="hidden" name="bl_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="email" placeholder="Email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" id="formEmail" class="form-control <?= !empty($errors['email']) ? 'border-danger' : '' ?>" />
                                            <label class="form-label <?= !empty($errors['email']) ? 'text-danger' : '' ?>" for="formEmail">ایمیل</label>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="password" placeholder="Password" name="password" id="formPassword" class="form-control <?= !empty($errors['password']) ? 'border-danger' : '' ?>" />
                                            <label class="form-label <?= !empty($errors['password']) ? 'text-danger' : '' ?>" for="formPassword">گذرواژه</label>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="password" placeholder="Confirm Password" name="password_confirm" id="formPasswordConfirm" class="form-control <?= !empty($errors['password_confirm']) ? 'border-danger' : '' ?>" />
                                            <label class="form-label <?= !empty($errors['password_confirm']) ? 'text-danger' : '' ?>" for="formPasswordConfirm">تایید گذرواژه</label>
                                        </div>
                                    </div>

                                    <?php
                                    global $aio_wp_security;
                                    $aios_captcha_type = '';

                                    if (isset($aio_wp_security) && isset($aio_wp_security->captcha_obj)) {
                                        $aios_captcha_type = $aio_wp_security->configs->get_value('aiowps_default_captcha');
                                    }

                                    if (!empty($aios_captcha_type) && 'none' !== $aios_captcha_type):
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
                                        اگر قبلا ثبت نام کرده اید ؟
                                        <a href="<?= htmlspecialchars($data["login_page_url"] ?? '#') ?>">ورود</a>
                                    </p>

                                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                        <input type="submit" name="submit_register" class="btn btn-primary btn-lg" value="ثبت نام">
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
