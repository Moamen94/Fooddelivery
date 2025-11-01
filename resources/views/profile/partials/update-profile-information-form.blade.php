<section>
    <header>
        <p class="text-muted mb-4">
            تحديث معلومات الملف الشخصي لحسابك وعنوان بريدك الإلكتروني.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">الاسم</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-muted">
                        بريدك الإلكتروني غير مُوثَّق.
                        <button form="send-verification" class="btn btn-link p-0 m-0 align-baseline">
                            انقر هنا لإعادة إرسال رابط التوثيق.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success mt-2 small" role="alert">
                            تم إرسال رابط توثيق جديد إلى عنوان بريدك الإلكتروني.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center mt-4">
            <button type="submit" class="btn btn-orange">حفظ التغييرات</button>

            @if (session('status') === 'profile-updated')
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
