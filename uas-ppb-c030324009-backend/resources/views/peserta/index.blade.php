<x-app-layout>
    <div class="min-h-screen py-10 relative overflow-hidden" style="background-color: #FFF0F3;">
        <!-- Background decorative elements -->
        <div class="absolute top-1/4 left-10 w-72 h-72 bg-pink-200/20 rounded-full mix-blend-multiply filter blur-3xl opacity-35 -z-10 animate-blob"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-200/20 rounded-full mix-blend-multiply filter blur-3xl opacity-35 -z-10 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Alert Session Status -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-2xl flex items-center gap-3 shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">✓</div>
                    <div class="text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
                </div>
            @endif

            <!-- Page Title Card -->
            <div class="bg-white rounded-3xl border border-pink-100 p-8 shadow-sm mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6" style="box-shadow: 0 8px 30px rgba(247, 37, 133, 0.05);">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">🌸 Kelola Data Peserta Pelatihan</h1>
                    <p class="text-slate-500 text-sm font-medium mt-1">Daftar lengkap seluruh peserta pelatihan digital yang terdaftar di database.</p>
                </div>
                <a href="{{ route('peserta.create') }}" class="w-full md:w-auto inline-flex items-center justify-center px-6 py-3.5 text-sm font-bold text-white rounded-2xl shadow-md transition-all duration-200 tracking-wide" style="background: linear-gradient(135deg, #F72585 0%, #C2185B 100%); box-shadow: 0 4px 15px rgba(247, 37, 133, 0.3);">
                    ✨ Tambah Peserta Baru
                </a>
            </div>

            <!-- Search and Filter Bar -->
            <div class="bg-white rounded-3xl border border-pink-100 p-6 shadow-sm mb-6 flex flex-col md:flex-row items-center gap-4" style="box-shadow: 0 8px 30px rgba(247, 37, 133, 0.05);">
                <div class="w-full relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pink-500/70">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" 
                           id="searchInput" 
                           onkeyup="liveSearch()" 
                           placeholder="Cari berdasarkan nama, email, NIK, atau pelatihan..." 
                           class="w-full rounded-2xl border border-pink-100 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-pink-50/20 text-sm py-3.5 pl-12 pr-4 transition-all duration-200 placeholder:text-slate-400">
                </div>
                <div class="w-full md:w-auto shrink-0 flex items-center justify-between gap-3 text-xs font-bold text-slate-400 uppercase tracking-wider">
                    <span>Hasil Pencarian: <strong id="rowCount" class="text-pink-600 font-extrabold normal-case text-sm">{{ count($pesertas) }}</strong> peserta</span>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-3xl border border-pink-100 shadow-sm overflow-hidden" style="box-shadow: 0 8px 30px rgba(247, 37, 133, 0.05);">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="pesertaTable">
                        <thead>
                            <tr class="border-b border-pink-100 text-pink-700 text-sm font-black uppercase tracking-wider" style="background-color: #FFF5F7;">
                                <th class="py-6 px-6 text-center w-16">No</th>
                                <th class="py-6 px-6">Nama / Email</th>
                                <th class="py-6 px-6">Program Pelatihan</th>
                                <th class="py-6 px-6">No. Identitas</th>
                                <th class="py-6 px-6">Tempat & Tanggal Lahir</th>
                                <th class="py-6 px-6">Kontak</th>
                                <th class="py-6 px-6 text-center w-48">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pink-50 text-slate-700 text-sm font-medium">
                            @forelse($pesertas as $index => $peserta)
                                <tr class="hover:bg-pink-50/20 transition-colors duration-150 search-row">
                                    <td class="py-6 px-6 text-center text-slate-400 font-extrabold text-sm">{{ $index + 1 }}</td>
                                    <td class="py-6 px-6">
                                        <div class="text-base font-extrabold text-slate-900 name-cell">{{ $peserta->nama }}</div>
                                        <div class="text-xs text-slate-500 font-semibold mt-1 email-cell">{{ $peserta->email }}</div>
                                    </td>
                                    <td class="py-6 px-6">
                                        @php
                                            $courseColor = 'bg-pink-50 text-pink-700 border border-pink-100';
                                            if (str_contains(strtolower($peserta->pelatihan), 'flutter')) {
                                                $courseColor = 'bg-purple-50 text-purple-700 border border-purple-100';
                                            }
                                        @endphp
                                        <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs font-black {{ $courseColor }} pelatihan-cell">
                                            {{ $peserta->pelatihan ?? 'Tidak Diketahui' }}
                                        </span>
                                    </td>
                                    <td class="py-6 px-6 text-slate-600 font-bold text-sm tracking-wide nik-cell">{{ $peserta->nomor_identitas }}</td>
                                    <td class="py-6 px-6 text-slate-700 text-sm">
                                        <span class="font-bold text-slate-800">{{ $peserta->tempat_lahir }}</span>,
                                        <span class="text-xs text-slate-500 font-semibold block mt-1">{{ \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d-m-Y') }}</span>
                                    </td>
                                    <td class="py-6 px-6 text-sm text-slate-600 font-semibold">
                                        <div class="flex items-center gap-1">📞 <span>{{ $peserta->no_telepon }}</span></div>
                                        <div class="flex items-center gap-1 mt-1">⛪ <span>{{ $peserta->agama }}</span></div>
                                    </td>
                                    <td class="py-6 px-6 text-center">
                                        <div class="flex items-center justify-center gap-2.5">
                                            <!-- Tombol Edit -->
                                            <a href="{{ route('peserta.edit', $peserta->id) }}" 
                                               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-black text-pink-600 bg-pink-50 hover:bg-pink-100 hover:text-pink-700 rounded-2xl shadow-sm border border-pink-100/50 transition-all duration-150"
                                               title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                Edit
                                            </a>
                                            
                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('peserta.destroy', $peserta->id) }}" 
                                                  method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data peserta ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-black text-rose-600 bg-rose-50 hover:bg-rose-100 hover:text-rose-700 rounded-2xl shadow-sm border border-rose-100/50 transition-all duration-150 cursor-pointer"
                                                        title="Hapus Data">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="noDataRow">
                                    <td colspan="7" class="py-12 text-center text-slate-400 font-semibold bg-pink-50/10">
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="text-3xl mb-2">👥</span>
                                            <span>Belum ada data peserta pelatihan terdaftar.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <!-- Row if Live Search has no matches -->
                            <tr id="noSearchResultsRow" class="hidden">
                                <td colspan="7" class="py-12 text-center text-slate-400 font-semibold bg-pink-50/10">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="text-3xl mb-2">🔍</span>
                                        <span>Tidak ada hasil pencarian yang cocok.</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-12 pt-6 border-t border-pink-100 text-xs sm:text-sm text-slate-400 font-medium">
                <p>© 2026 Sistem Informasi Pendaftaran Peserta Pelatihan Digital.</p>
                <p class="mt-1">Developed by <span class="text-pink-600 font-semibold">Ananda Maula Putri</span></p>
            </div>
        </div>
    </div>

    <!-- JavaScript Live Search -->
    <script>
        function liveSearch() {
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("pesertaTable");
            const rows = table.getElementsByClassName("search-row");
            const noResults = document.getElementById("noSearchResultsRow");
            let visibleCount = 0;

            for (let i = 0; i < rows.length; i++) {
                const nameCell = rows[i].querySelector(".name-cell").textContent || "";
                const emailCell = rows[i].querySelector(".email-cell").textContent || "";
                const pelatihanCell = rows[i].querySelector(".pelatihan-cell").textContent || "";
                const nikCell = rows[i].querySelector(".nik-cell").textContent || "";
                
                const match = nameCell.toLowerCase().includes(filter) || 
                              emailCell.toLowerCase().includes(filter) || 
                              pelatihanCell.toLowerCase().includes(filter) ||
                              nikCell.toLowerCase().includes(filter);

                if (match) {
                    rows[i].classList.remove("hidden");
                    visibleCount++;
                } else {
                    rows[i].classList.add("hidden");
                }
            }

            // Update result counter
            document.getElementById("rowCount").textContent = visibleCount;

            // Show 'No Results' row if nothing found
            if (rows.length > 0) {
                if (visibleCount === 0) {
                    noResults.classList.remove("hidden");
                } else {
                    noResults.classList.add("hidden");
                }
            }
        }
    </script>
</x-app-layout>

