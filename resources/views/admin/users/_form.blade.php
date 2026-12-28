@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- Username --}}
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
            Username (NIS)
        </label>
        <input type="text"
               name="username"
               value="{{ old('username', $user->username ?? '') }}"
               class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414]
                      focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition
                      @error('username') border-rose-500 @enderror"
               placeholder="Masukkan username / NIS"
               required>
        @error('username')
            <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama --}}
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
            Nama Lengkap
        </label>
        <input type="text"
               name="nama"
               value="{{ old('nama', $user->nama ?? '') }}"
               class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414]
                      focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition
                      @error('nama') border-rose-500 @enderror"
               placeholder="Masukkan nama lengkap"
               required>
        @error('nama')
            <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Role --}}
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
            Role
        </label>
        <select name="role"
                id="roleSelect"
                class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414]
                       focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition
                       @error('role') border-rose-500 @enderror"
                required>
            <option value="siswa"
                {{ old('role', $user->role ?? request('role','siswa')) == 'siswa' ? 'selected' : '' }}>
                Siswa
            </option>
            <option value="admin"
                {{ old('role', $user->role ?? request('role','siswa')) == 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
        @error('role')
            <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kelas --}}
    <div id="kelasWrapper">
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
            Kelas
        </label>

        <select name="kelas"
                class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414]
                       focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition
                       @error('kelas') border-rose-500 @enderror">
            <option value="">Pilih Kelas</option>

            @foreach($kelasList as $kls)
                <option value="{{ $kls->nama }}"
                    {{ old('kelas', $user->kelas ?? '') == $kls->nama ? 'selected' : '' }}>
                    {{ $kls->nama }}
                </option>
            @endforeach
        </select>

        @error('kelas')
            <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
            Password
            @isset($user)
                <span class="normal-case font-medium text-gray-400">(kosongkan jika tidak diganti)</span>
            @endisset
        </label>

        <div class="relative">
            <input type="password"
                   name="password"
                   id="passwordInput"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 pr-12 text-sm text-[#141414]
                          focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition
                          @error('password') border-rose-500 @enderror"
                   placeholder="Masukkan password"
                   {{ !isset($user) ? 'required' : '' }}>

            <button type="button"
                    onclick="togglePassword('passwordInput', this)"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-[#141414] transition-colors">
                <i class="bi bi-eye"></i>
            </button>
        </div>

        @error('password')
            <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
            Konfirmasi Password
        </label>

        <div class="relative">
            <input type="password"
                   name="password_confirmation"
                   id="passwordConfirmInput"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 pr-12 text-sm text-[#141414]
                          focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                   placeholder="Ulangi password">

            <button type="button"
                    onclick="togglePassword('passwordConfirmInput', this)"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-[#141414] transition-colors">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

</div>

{{-- Action --}}
<div class="mt-8 pt-5 border-t border-[#ECEAE4] flex justify-end gap-3">
    <a href="{{ route('admin.users.index', ['role' => request('role', $user->role ?? 'siswa')]) }}"
       class="px-5 py-2.5 text-sm font-semibold border border-[#ECEAE4] bg-white rounded-xl text-gray-700 hover:bg-[#F7F6F2] transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-6 py-2.5 text-sm font-bold bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white rounded-xl transition-colors shadow-sm cursor-pointer">
        {{ $submitLabel }}
    </button>
</div>

@push('scripts')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon  = button.querySelector('i');
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    function toggleKelasField() {
        const role = document.getElementById('roleSelect')?.value;
        const wrapper = document.getElementById('kelasWrapper');
        if (!wrapper) return;

        wrapper.style.display = (role === 'admin') ? 'none' : 'block';
    }

    document.getElementById('roleSelect')?.addEventListener('change', toggleKelasField);
    toggleKelasField();
</script>
@endpush