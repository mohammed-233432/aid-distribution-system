<section class="user-form-section">
    <div class="user-form-section__head">
        <span class="user-form-section__number">01</span>
        <div>
            <h3>بيانات الحساب</h3>
            <p>المعلومات الأساسية المستخدمة لتسجيل الدخول والتعريف بالمستخدم.</p>
        </div>
    </div>
    <div class="user-profile-fields">
        <div class="search-field">
            <label for="user_name">الاسم الكامل *</label>
            <input id="user_name" type="text" name="name" value="<?php echo e(old('name', $user->name ?? '')); ?>" required autocomplete="name" placeholder="مثال: أحمد محمد">
        </div>
        <div class="search-field">
            <label for="user_email">البريد الإلكتروني *</label>
            <input id="user_email" type="email" name="email" value="<?php echo e(old('email', $user->email ?? '')); ?>" required autocomplete="email" dir="ltr" placeholder="name@example.com">
        </div>
        <div class="search-field">
            <label for="user_password">كلمة المرور <?php echo e(isset($user) ? '(اختياري)' : '*'); ?></label>
            <input id="user_password" type="password" name="password" <?php echo e(isset($user) ? '' : 'required'); ?> autocomplete="new-password" minlength="8" placeholder="8 أحرف على الأقل">
            <?php if(isset($user)): ?><small>اتركها فارغة للحفاظ على كلمة المرور الحالية.</small><?php endif; ?>
        </div>
        <div class="search-field">
            <label for="user_password_confirmation">تأكيد كلمة المرور</label>
            <input id="user_password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" placeholder="أعد كتابة كلمة المرور">
        </div>
    </div>
</section>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/users/_form.blade.php ENDPATH**/ ?>