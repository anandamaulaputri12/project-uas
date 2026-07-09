<x-app-layout>
    <div class="min-h-screen bg-slate-50/50 py-10 relative overflow-hidden" x-data="{ isEditing: false }">
        <!-- Background graphics -->
        <div class="absolute top-1/4 left-10 w-72 h-72 bg-pink-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-30 -z-10 animate-blob"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-purple-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-35 -z-10 animate-blob animation-delay-2000"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            
            <!-- Alert Success -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-2xl flex items-center gap-3 shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">✓</div>
                    <div class="text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
                </div>
            @endif

            <!-- Profile Summary Card -->
            <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
                <div class="absolute right-0 top-0 translate-x-10 -translate-y-10 w-36 h-36 bg-pink-50 rounded-full -z-10 opacity-60"></div>
                
                <div class="flex items-center gap-5">
                    <div class="w-20 h-20 rounded-full bg-pink-50 border border-pink-100 flex items-center justify-center text-3xl shadow-sm text-pink-600 font-extrabold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900 leading-snug">{{ $user->name }}</h3>
                        <p class="text-slate-400 text-sm font-medium mt-0.5">{{ $user->email }}</p>
                        <div class="mt-3">
                            @if($peserta)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Peserta Terdaftar
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Belum Terdaftar Pelatihan
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($peserta)
                    <button @click="isEditing = !isEditing" class="w-full md:w-auto inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-white bg-pink-600 hover:bg-pink-700 rounded-2xl shadow-md shadow-pink-100 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        <span x-text="isEditing ? 'Batal Edit' : 'Edit Profil'"></span>
                    </button>
                @endif
            </div>

            <!-- Profile Details Card -->
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-sm">
                
                @if($peserta)
                    <!-- View Mode -->
                    <div x-show="!isEditing" class="space-y-8">
                        <div>
                            <h4 class="text-sm font-black text-slate-400 uppercase tracking-wider mb-4 pb-2 border-b border-slate-100">Detail Informasi Diri</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Nomor Identitas (NIK)</span>
                                    <span class="text-base font-bold text-slate-800 block mt-1">{{ $peserta->nomor_identitas }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Nomor Telepon</span>
                                    <span class="text-base font-bold text-slate-800 block mt-1">📞 {{ $peserta->no_telepon }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Tempat Lahir</span>
                                    <span class="text-base font-bold text-slate-800 block mt-1">{{ $peserta->tempat_lahir }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</span>
                                    <span class="text-base font-bold text-slate-800 block mt-1">📅 {{ \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d-m-Y') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Agama</span>
                                    <span class="text-base font-bold text-slate-800 block mt-1">⛪ {{ $peserta->agama }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Program Pelatihan</span>
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-pink-50 text-pink-700 border border-pink-100 mt-1">
                                        {{ $peserta->pelatihan }}
                                    </span>
                                </div>
                                <div class="md:col-span-2">
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</span>
                                    <span class="text-base font-bold text-slate-800 block mt-1 leading-relaxed">{{ $peserta->alamat }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Mode -->
                    <form x-show="isEditing" style="display: none;" action="{{ route('peserta.profil.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <h4 class="text-sm font-black text-slate-400 uppercase tracking-wider mb-6 pb-2 border-b border-slate-100">✏️ Edit Profil Pribadi</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Program Pelatihan (Tidak bisa diubah)</label>
                                    <input type="text" name="pelatihan" value="{{ $peserta->pelatihan }}" readonly class="w-full rounded-2xl border-slate-100 bg-slate-50 text-slate-400 text-sm py-3.5 px-4 font-semibold cursor-not-allowed">
                                </div>
                                
                                <div>
                                    <label for="edit_nik" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nomor Identitas (NIK / KTP)</label>
                                    <input type="text" id="edit_nik" name="nomor_identitas" value="{{ old('nomor_identitas', $peserta->nomor_identitas) }}" required class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3.5 px-4 transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label for="edit_telp" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nomor Telepon</label>
                                    <input type="text" id="edit_telp" name="no_telepon" value="{{ old('no_telepon', $peserta->no_telepon) }}" required class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3.5 px-4 transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label for="edit_tempat" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tempat Lahir</label>
                                    <input type="text" id="edit_tempat" name="tempat_lahir" value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}" required class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3.5 px-4 transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label for="edit_tanggal" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Lahir</label>
                                    <input type="date" id="edit_tanggal" name="tanggal_lahir" value="{{ old('tanggal_lahir', $peserta->tanggal_lahir) }}" required class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3.5 px-4 transition-all duration-200">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label for="edit_agama" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Agama</label>
                                    <select id="edit_agama" name="agama" required class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3.5 px-4 transition-all duration-200">
                                        <option value="Islam" {{ old('agama', $peserta->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama', $peserta->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama', $peserta->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama', $peserta->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama', $peserta->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('agama', $peserta->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label for="edit_alamat" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Alamat Lengkap</label>
                                    <textarea id="edit_alamat" name="alamat" rows="3" required class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3.5 px-4 transition-all duration-200">{{ old('alamat', $peserta->alamat) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                            <button type="button" @click="isEditing = false" class="px-6 py-3.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-2xl transition-all duration-200">
                                Batal
                            </button>
                            <button type="submit" class="px-8 py-3.5 text-sm font-bold text-white bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 rounded-2xl shadow-md shadow-pink-150 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                @else
                    <!-- Empty Profile Message -->
                    <div class="bg-amber-50/50 border-l-4 border-amber-500 p-5 rounded-2xl flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">!</div>
                        <div>
                            <h5 class="text-sm font-bold text-amber-800">Profil Peserta Belum Lengkap</h5>
                            <p class="text-xs text-amber-700 font-medium mt-1 leading-relaxed">Anda belum mendaftar di program pelatihan manapun. Silakan buka halaman <a href="{{ route('peserta.dashboard') }}" class="underline font-bold text-pink-600 hover:text-pink-700">Katalog Pelatihan</a> untuk mendaftar dan melengkapi detail profil Anda.</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>


