<x-app-layout>
<x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Profil Pengguna Rental PS
    </h2>
</x-slot>

<div class="py-10">
    <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        <div class="rounded-lg bg-white p-4 shadow sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-lg bg-white p-4 shadow sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-lg bg-white p-4 shadow sm:p-8">
            <h2 class="text-lg font-medium text-gray-900">Role Akun</h2>
            <p class="mt-1 text-sm text-gray-600">
                {{ $user->isAdmin() ? 'Administrator' : 'Pengunjung' }}
            </p>
        </div>
    </div>
</div>
</x-app-layout>
