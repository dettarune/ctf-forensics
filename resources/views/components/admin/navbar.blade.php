<div>
    <nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex items-center">
          <div class="shrink-0">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="size-8" />
          </div>
          <div class="ml-10 flex items-baseline space-x-4">

            <x-admin.nav-link
             href="/dashboard"
             :active="request()->is('dashboard')">dashboard
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/data siswa"
             :active="request()->is('data siswa')">data siswa
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/profil"
             :active="request()->is('profil')">profil
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/admin/subject"
             :active="request()->is('subjects')">subjects
            </x-admin.nav-link>

            <x-admin.nav-link
             href="admin/teacher"
             :active="request()->is('teacher')">teacher
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/classroom"
             :active="request()->is('classroom')">classroom
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/admin/guardian"
             :active="request()->is('guardian')">guardian
            </x-admin.nav-link>

          </div>
        </div>
      </div>
    </div>
</div>
