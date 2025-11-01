@extends('layouts.app')

@section('title', 'إدارة الملف الشخصي')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h1 class="text-center mb-5 fw-bold text-orange">
                <i class="fas fa-user-circle me-2"></i> إعدادات الحساب
            </h1>

            <div class="row">
                
                {{-- 1. تحديث معلومات الملف الشخصي --}}
                <div class="col-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-orange text-white fw-bold">
                            <i class="fas fa-info-circle me-2"></i> معلومات الحساب
                        </div>
                        <div class="card-body">
                            {{-- تضمين قالب Breeze لتحديث المعلومات، ستحتاج إلى تعديله لاحقاً لـ Bootstrap --}}
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                {{-- 2. تحديث كلمة المرور --}}
                <div class="col-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-orange text-white fw-bold">
                            <i class="fas fa-lock me-2"></i> تحديث كلمة المرور
                        </div>
                        <div class="card-body">
                            {{-- تضمين قالب Breeze لتحديث كلمة المرور، ستحتاج إلى تعديله لاحقاً لـ Bootstrap --}}
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                {{-- 3. حذف الحساب --}}
                <div class="col-12 mb-4">
                    <div class="card shadow-sm border-danger">
                        <div class="card-header bg-danger text-white fw-bold">
                            <i class="fas fa-trash-alt me-2"></i> حذف الحساب
                        </div>
                        <div class="card-body">
                            {{-- تضمين قالب Breeze لحذف الحساب، ستحتاج إلى تعديله لاحقاً لـ Bootstrap --}}
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
</div>

<style>
/* الأنماط لتوحيد العلامة التجارية */
.text-orange {
    color: #ff8c00 !important;
}
.bg-orange {
    background-color: #ff8c00 !important;
}
</style>
@endsection