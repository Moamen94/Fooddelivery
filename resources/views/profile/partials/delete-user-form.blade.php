<section class="p-3">
    <header>
        <h4 class="text-danger fw-bold">حذف الحساب بشكل دائم</h4>
        <p class="text-muted mb-4">
            بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته بشكل دائم. قبل الحذف، يرجى تنزيل أي بيانات أو معلومات ترغب في الاحتفاظ بها.
        </p>
    </header>

    {{-- الزر الذي يشغل النافذة المشروطة --}}
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        حذف الحساب
    </button>
    
    {{-- رسالة التأكيد بعد الحذف --}}
    @if (session('status') === 'profile-deleted')
        <div class="alert alert-success mt-3" role="alert">
            تم حذف الحساب بنجاح.
        </div>
    @endif
</section>

{{-- النافذة المشروطة للتأكيد --}}
<div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
            @csrf
            @method('delete')

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirmUserDeletionLabel">تأكيد حذف الحساب</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من أنك تريد حذف حسابك؟ بمجرد حذف الحساب، ستفقد جميع بياناتك بشكل دائم.</p>
                <p class="fw-bold">يرجى إدخال كلمة المرور لتأكيد رغبتك في حذف حسابك نهائياً:</p>

                <div class="mb-3">
                    <label for="password_to_delete" class="form-label visually-hidden">كلمة المرور</label>
                    <input
                        id="password_to_delete"
                        name="password"
                        type="password"
                        class="form-control"
                        placeholder="كلمة المرور"
                        required
                    />
                    @error('password', 'userDeletion')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>
