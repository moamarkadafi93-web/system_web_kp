<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-4">
                        <div class="font-semibold">Daftar Mahasiswa</div>
                        <a href="{{ route('admin.mahasiswa.create') }}"
                           class="px-4 py-2 bg-gray-900 text-white rounded">
                            + Tambah Mahasiswa
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border">
                            <thead>
                                <tr class="border-b bg-gray-50">
                                    <th class="text-left p-2">Nama</th>
                                    <th class="text-left p-2">Email</th>
                                    <th class="text-left p-2">NIM</th>
                                    <th class="text-left p-2">Prodi</th>
                                    <th class="text-left p-2">Angkatan</th>
                                    <th class="text-left p-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mahasiswas as $m)
                                    <tr class="border-b">
                                        <td class="p-2">{{ $m->user->name }}</td>
                                        <td class="p-2">{{ $m->user->email }}</td>
                                        <td class="p-2">{{ $m->nim }}</td>
                                        <td class="p-2">{{ $m->prodi }}</td>
                                        <td class="p-2">{{ $m->angkatan }}</td>
                                        <td class="p-2">
                                            <form action="{{ route('admin.mahasiswa.destroy', $m) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus mahasiswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-4 text-center text-gray-500">
                                            Belum ada data mahasiswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>