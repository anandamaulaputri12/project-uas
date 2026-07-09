<x-app-layout>
    <div class="min-h-screen bg-slate-50/50 py-12 relative overflow-hidden">
        <!-- Decorative blobs -->
        <div class="absolute top-1/4 left-10 w-72 h-72 bg-pink-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-30 -z-10 animate-blob"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-purple-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-35 -z-10 animate-blob animation-delay-2000"></div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('peserta.index') }}" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-pink-600 transition-colors gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Daftar Peserta
                </a>
            </div>

            <!-- Card Container -->
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 shadow-xl shadow-slate-100/50">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">✏️ Edit Data Peserta</h2>
                    <p class="text-slate-500 text-sm font-medium mt-1">Perbarui informasi diri peserta di bawah ini.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-2xl">
                        <strong class="text-rose-800 text-sm font-bold">Terjadi kesalahan input:</strong>
                        <ul class="list-disc list-inside text-xs text-rose-700 font-semibold mt-2 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peserta.update', $peserta->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nomor Identitas -->
                    <div>
                        <label for="nomor_identitas" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor Identitas (NIK/KTP)</label>
                        <input type="text" 
                               id="nomor_identitas" 
                               name="nomor_identitas" 
                               value="{{ old('nomor_identitas', $peserta->nomor_identitas) }}" 
                               required 
                               class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                        <input type="text" 
                               id="nama" 
                               name="nama" 
                               value="{{ old('nama', $peserta->nama) }}" 
                               required 
                               class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Tempat Lahir -->
                    <div>
                        <label for="tempat_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tempat Lahir</label>
                        <input type="text" 
                               id="tempat_lahir" 
                               name="tempat_lahir" 
                               value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}" 
                               required 
                               class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label for="tanggal_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal Lahir</label>
                        <input type="date" 
                               id="tanggal_lahir" 
                               name="tanggal_lahir" 
                               value="{{ old('tanggal_lahir', $peserta->tanggal_lahir) }}" 
                               required 
                               class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200">
                    </div>

                    <!-- Agama -->
                    <div>
                        <label for="agama" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Agama</label>
                        <select id="agama" 
                                name="agama" 
                                required
                                class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200">
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam" {{ old('agama', $peserta->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ old('agama', $peserta->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama', $peserta->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama', $peserta->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama', $peserta->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama', $peserta->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div>
                        <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Lengkap Tempat Tinggal</label>
                        <textarea id="alamat" 
                                  name="alamat" 
                                  rows="3" 
                                  required 
                                  class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400">{{ old('alamat', $peserta->alamat) }}</textarea>
                    </div>

                    <!-- Nomor Telepon -->
                    <div>
                        <label for="no_telepon" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor Telepon</label>
                        <input type="text" 
                               id="no_telepon" 
                               name="no_telepon" 
                               value="{{ old('no_telepon', $peserta->no_telepon) }}" 
                               required 
                               class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $peserta->email) }}" 
                               required 
                               class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200 placeholder:text-slate-400">
                    </div>

                    <!-- Program Pelatihan -->
                    <div>
                        <label for="pelatihan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Program Pelatihan</label>
                        <select id="pelatihan" 
                                name="pelatihan" 
                                required
                                class="w-full rounded-2xl border-slate-200 focus:border-pink-500 focus:ring focus:ring-pink-200/50 bg-slate-50/50 text-sm py-3 px-4 transition-all duration-200">
                            <option value="">-- Pilih Program --</option>
                            <option value="UI/UX Design Masterclass" {{ old('pelatihan', $peserta->pelatihan) == 'UI/UX Design Masterclass' ? 'selected' : '' }}>UI/UX Design Masterclass</option>
                            <option value="Flutter Mobile Developer" {{ old('pelatihan', $peserta->pelatihan) == 'Flutter Mobile Developer' ? 'selected' : '' }}>Flutter Mobile Developer</option>
                            <option value="Laravel Web Framework" {{ old('pelatihan', $peserta->pelatihan) == 'Laravel Web Framework' ? 'selected' : '' }}>Laravel Web Framework</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('peserta.index') }}" class="px-6 py-3.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-2xl transition-all duration-200">
                            Batal
                        </a>
                        <button type="submit" class="px-8 py-3.5 text-sm font-bold text-white bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 rounded-2xl shadow-md shadow-pink-150 hover:shadow-pink-200 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

