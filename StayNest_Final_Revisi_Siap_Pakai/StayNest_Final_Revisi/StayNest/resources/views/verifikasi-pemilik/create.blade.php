<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Verifikasi Akun Pemilik</h1>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <x-verification-status-banner :user="$user" />

        @if ($user->verification_status === 'belum_verifikasi' || $user->verification_status === 'ditolak')
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                <p class="text-sm text-neutral-500 mb-6">
                    Untuk keamanan dan kepercayaan penyewa, kami mewajibkan verifikasi identitas sebelum Anda dapat mempublikasikan properti/unit.
                </p>

                <form method="POST" action="{{ route('dashboard-pemilik.verifikasi.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="verification_ktp_url" class="block text-sm font-medium text-neutral-900 mb-1">
                            Foto KTP <span class="text-danger">*</span>
                        </label>
                        <input
                            type="file"
                            id="verification_ktp_url"
                            name="verification_ktp_url"
                            accept="image/jpeg,image/jpg,image/png"
                            required
                            class="w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-primary file:text-white file:text-sm file:font-medium hover:file:bg-primary-light"
                        >
                        <p class="text-xs text-neutral-500 mt-1">Format JPG/JPEG/PNG.</p>
                        @error('verification_ktp_url')
                            <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="verification_certificate_url" class="block text-sm font-medium text-neutral-900 mb-1">
                            Sertifikat/Bukti Kepemilikan <span class="text-neutral-500 font-normal">(opsional)</span>
                        </label>
                        <input
                            type="file"
                            id="verification_certificate_url"
                            name="verification_certificate_url"
                            accept="image/jpeg,image/jpg,image/png"
                            class="w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-neutral-100 file:text-neutral-900 file:text-sm file:font-medium hover:file:bg-neutral-100/70"
                        >
                        <p class="text-xs text-neutral-500 mt-1">Format JPG/JPEG/PNG.</p>
                        @error('verification_certificate_url')
                            <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-6 py-3 min-h-[44px]">
                        Kirim Dokumen Verifikasi
                    </button>
                </form>
            </div>
        @endif

        <a href="{{ route('dashboard-pemilik.index') }}" class="inline-block text-sm font-medium text-neutral-500 hover:text-neutral-900">
            &larr; Kembali ke Dashboard
        </a>
    </div>
</x-app-layout>
