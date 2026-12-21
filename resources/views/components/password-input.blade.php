{{--
    Input password dengan ikon mata (tampilkan/sembunyikan).
    Pakai seperti <x-text-input>, contoh:
        <x-password-input id="password" name="password" class="mt-1 block w-full"
                          required autocomplete="current-password" />
    Tanpa Alpine/library tambahan.
--}}
<div style="position: relative;">
    <x-text-input {{ $attributes }} type="password" style="padding-right: 2.75rem;" />

    <button type="button" onclick="togglePasswordVisibility(this)"
            aria-label="Tampilkan password" title="Tampilkan password"
            style="position: absolute; top: 50%; right: 0.75rem; transform: translateY(-50%); background: none; border: 0; padding: 0.25rem; cursor: pointer; color: #94a3b8; line-height: 0;">
        {{-- mata terbuka: tampil saat password tersembunyi --}}
        <svg data-eye xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
        {{-- mata dicoret: tampil saat password terlihat --}}
        <svg data-eye-off xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20" aria-hidden="true" style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
        </svg>
    </button>
</div>

@once
    <script>
        function togglePasswordVisibility(button) {
            const input = button.parentElement.querySelector('input');
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.querySelector('[data-eye]').style.display = show ? 'none' : '';
            button.querySelector('[data-eye-off]').style.display = show ? '' : 'none';

            const label = show ? 'Sembunyikan password' : 'Tampilkan password';
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
        }
    </script>
@endonce
