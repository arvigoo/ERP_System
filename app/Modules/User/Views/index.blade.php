@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen User</h1>
        <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            + Tambah User
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-5 py-5 text-sm">{{ $user->name }}</td>
                    <td class="px-5 py-5 text-sm">{{ $user->email }}</td>
                    <td class="px-5 py-5 text-sm">
                        {{-- Nanti kita tampilkan role di sini --}}
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">User</span>
                    </td>
                    <td class="px-5 py-5 text-sm text-right">
                        <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <button class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        {{-- Tombol Navigasi Halaman (Pagination) --}}
        <div class="px-5 py-5 bg-white border-t">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection