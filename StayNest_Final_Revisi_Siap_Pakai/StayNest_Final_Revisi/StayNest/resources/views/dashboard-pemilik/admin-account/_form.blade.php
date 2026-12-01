@php $admin = $admin ?? null; @endphp

<div>
    <label for="name" class="block text-sm font-medium text-neutral-900 mb-1">Nama <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $admin->name ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('name')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="email" class="block text-sm font-medium text-neutral-900 mb-1">Email <span class="text-danger">*</span></label>
    <input type="email" id="email" name="email" value="{{ old('email', $admin->email ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('email')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="phone" class="block text-sm font-medium text-neutral-900 mb-1">Telepon</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $admin->phone ?? '') }}"
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('phone')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="password" class="block text-sm font-medium text-neutral-900 mb-1">
        Password {{ $admin ? '(kosongkan jika tidak diubah)' : '' }} @unless ($admin) <span class="text-danger">*</span> @endunless
    </label>
    <input type="password" id="password" name="password" {{ $admin ? '' : 'required' }}
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('password')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="password_confirmation" class="block text-sm font-medium text-neutral-900 mb-1">Konfirmasi Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" {{ $admin ? '' : 'required' }}
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
</div>
