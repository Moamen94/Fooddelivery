<section>
    <header>
        <p class="text-muted mb-4">
            تأكد من أن حسابك يستخدم كلمة مرور طويلة وعشوائية ليبقى آمناً.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        {{-- كلمة المرور الحالية --}}
        <div class="mb-3">
            <label for="current_password" class="form-label">كلمة المرور الحالية</label>
            <input id="current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" required />
            @error('current_password', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- كلمة المرور الجديدة --}}
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور الجديدة</label>
            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" required />
            @error('password', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- تأكيد كلمة المرور الجديدة --}}
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required />
            @error('password_confirmation', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center mt-4">
            <button type="submit" class="btn btn-orange">حفظ كلمة المرور</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-success ms-3 m-0"
                ><i class="fas fa-check-circle me-1"></i> تم الحفظ.</p>
            @endif
        </div>
    </form>
</section>