<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <style>
        .pink-bg {
            background: linear-gradient(to bottom, #FFF0F5, #FFDEE9);
            min-height: calc(100vh - 65px);
        }
        .pink-card {
            border-radius: 20px;
            border: 1px solid #F8BBD0;
            box-shadow: 0 10px 25px rgba(244,143,177,.18);
            background: #fff;
            padding: 30px;
            margin-bottom: 25px;
        }
        .pink-header {
            color: #D81B60;
            border-bottom: 2px solid #F8BBD0;
            padding-bottom: 12px;
            margin-bottom: 25px;
            font-size: 1.5rem;
            font-weight: 700;
        }
    </style>

    <div class="py-12 pink-bg">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="pink-card">
                <h3 class="pink-header">👤 Informasi Profil</h3>
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="pink-card">
                <h3 class="pink-header">🔒 Ubah Password</h3>
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="pink-card" style="border-color: #ffcdd2;">
                <h3 class="pink-header" style="color: #d32f2f; border-color: #ffcdd2;">⚠️ Hapus Akun</h3>
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


