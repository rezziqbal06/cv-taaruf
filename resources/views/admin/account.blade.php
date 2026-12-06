@extends('layouts.admin')

@section('title', "Pengaturan Akun — Admin CV Ta'aruf")
@section('page_title', 'Pengaturan Akun Admin')

@section('content')
    <div class="max-w-lg rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-5">
        @if ($errors->any())
            <div class="rounded-[8px] border border-[#DC2626]/25 bg-[#DC2626]/8 p-3.5 text-[13px] text-[#991B1B] space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.account.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1.5">
                <label for="name" class="block text-[13px] font-medium">Nama Admin</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-[13px] font-medium">Email Masuk</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
            </div>

            <div class="pt-2 border-t border-[var(--adm-border)] space-y-4">
                <p class="text-[12px] text-[var(--adm-muted)]">Kosongkan kata sandi jika tidak ingin mengubahnya.</p>

                <div class="space-y-1.5">
                    <label for="password" class="block text-[13px] font-medium">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-[13px] font-medium">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
            </div>

            <button type="submit" class="h-10 px-5 rounded-[8px] bg-[#2F5241] hover:bg-[#244032] text-white text-[14px] font-medium cursor-pointer">
                Simpan Pengaturan
            </button>
        </form>
    </div>
@endsection
