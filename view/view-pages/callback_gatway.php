<div class="container mt-5" style="max-width: 600px; margin: auto; text-align: center;">
    <?php if ($data['success']): ?>
        <div class="alert alert-success" role="alert" style="font-size: 1.2rem;">
            <i class="fa fa-check-circle"></i>
            <strong>پرداخت با موفقیت انجام شد!</strong>
            <p><?= htmlspecialchars($data['message']) ?></p>
            <a href="<?= \AsInc\Helper::route('playerHome') ?>" class="btn btn-primary mt-3">بازگشت به صفحه اصلی</a>
        </div>
    <?php else: ?>
        <div class="alert alert-danger" role="alert" style="font-size: 1.2rem;">
            <i class="fa fa-times-circle"></i>
            <strong>پرداخت ناموفق بود!</strong>
            <p><?= htmlspecialchars($data['message']) ?></p>
            <a href="<?= \AsInc\Helper::route('playerHome') ?>" class="btn btn-secondary mt-3">بازگشت به صفحه اصلی</a>
        </div>
    <?php endif; ?>
</div>
