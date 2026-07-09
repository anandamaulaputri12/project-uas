<x-app-layout>
    <style>
        /* ===== BASE ===== */
        .dash-root {
            background: #FFF0F3;
            min-height: calc(100vh - 65px);
        }

        /* ===== HERO SECTION ===== */
        .dash-hero {
            background: linear-gradient(135deg, #F72585 0%, #E91E8C 55%, #f472b6 100%);
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            box-shadow: 0 10px 30px -10px rgba(247, 37, 133, 0.3);
        }
        .dash-hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }
        .dash-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            padding: 4px 12px;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            backdrop-filter: blur(4px);
        }
        .dash-hero-name {
            color: white;
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }
        .dash-hero-sub {
            color: rgba(255,255,255,0.85);
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 600px;
        }
        .dash-hero-sub strong {
            color: #fde047;
            font-weight: 700;
        }

        /* ===== STATS STRIP ===== */
        .dash-stats-strip {
            display: flex;
            gap: 16px;
            margin-top: -1.5rem;
            position: relative;
            z-index: 10;
            margin-bottom: 2rem;
            padding: 0 1.5rem;
        }
        .dash-stat-card {
            flex: 1;
            background: white;
            border-radius: 20px;
            padding: 1.25rem 1rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid rgba(247, 37, 133, 0.08);
        }
        .dash-stat-num {
            font-size: 1.625rem;
            font-weight: 800;
            color: #e91e8c;
            line-height: 1;
        }
        .dash-stat-label {
            font-size: 0.7rem;
            color: #94a3b8;
            margin-top: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ===== STATUS BANNER ===== */
        .dash-status-banner {
            border-radius: 20px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .dash-status-banner.registered {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }
        .dash-status-banner.unregistered {
            background: #fffbeb;
            border: 1px solid #fef3c7;
        }
        .dash-status-icon {
            width: 44px; height: 44px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 1.25rem;
        }
        .dash-status-icon.registered { background: #16a34a; }
        .dash-status-icon.unregistered { background: #d97706; }
        
        .dash-status-text-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .dash-status-text-title.registered { color: #166534; }
        .dash-status-text-title.unregistered { color: #92400e; }
        .dash-status-text-body {
            font-size: 0.9rem;
            color: #475569;
            margin-top: 2px;
            font-weight: 500;
        }

        /* ===== CARDS ===== */
        .dash-pelatihan-card {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            position: relative;
            overflow: hidden;
        }
        .dash-pelatihan-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 5px; height: 100%;
        }
        .dash-pelatihan-card.pink-card::before { background: linear-gradient(180deg, #F72585, #f472b6); }
        .dash-pelatihan-card.blue-card::before { background: linear-gradient(180deg, #c026d3, #e879f9); }
        .dash-pelatihan-card.orange-card::before { background: linear-gradient(180deg, #db2777, #f9a8d4); }
        
        .dash-pelatihan-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            border-color: #e2e8f0;
        }
        .dash-card-icon-wrap {
            width: 56px; height: 56px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .dash-card-icon-wrap.pink-icon { background: #fce7f3; color: #F72585; }
        .dash-card-icon-wrap.blue-icon { background: #fdf4ff; color: #c026d3; }
        .dash-card-icon-wrap.orange-icon { background: #fff1f2; color: #e11d48; }
        
        .dash-card-body { flex: 1; min-width: 0; }
        .dash-card-badge {
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            border-radius: 20px;
            padding: 2px 8px;
            display: inline-block;
            margin-bottom: 6px;
        }
        .dash-card-badge.pink-badge { background: #fce7f3; color: #be185d; }
        .dash-card-badge.blue-badge { background: #fdf4ff; color: #a21caf; }
        .dash-card-badge.orange-badge { background: #fff1f2; color: #be123c; }
        
        .dash-card-title {
            font-size: 1.05rem;
            font-weight: 850;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .dash-card-desc {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
        }
        .dash-card-meta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .dash-card-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 500;
        }
        .dash-card-arrow {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: #f8fafc;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: #94a3b8;
            transition: background 0.2s, color 0.2s;
        }
        .dash-pelatihan-card:hover .dash-card-arrow {
            background: #fce7f3;
            color: #F72585;
        }

        /* ===== MODAL BOTTOM SHEET ===== */
        .dash-modal-overlay {
            position: fixed; inset: 0;
            background: rgba(15, 23, 42, 0.4);
            z-index: 50;
            backdrop-filter: blur(4px);
        }
        .dash-modal-sheet {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: white;
            border-radius: 28px 28px 0 0;
            z-index: 51;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 -10px 40px rgba(0,0,0,0.08);
            border-top: 1px solid #f1f5f9;
        }
        .dash-modal-handle {
            width: 44px; height: 4px;
            background: #cbd5e1;
            border-radius: 2px;
            margin: 14px auto 20px;
        }
        .dash-modal-inner { padding: 0 1.5rem 2.5rem; }
        .dash-modal-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .dash-modal-icon-wrap {
            width: 60px; height: 60px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
        }
        .dash-modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
        }
        .dash-modal-sub {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }
        
        .dash-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 1.5rem;
        }
        .dash-detail-chip {
            background: #f8fafc;
            border-radius: 16px;
            padding: 0.9rem 1rem;
            border: 1px solid #e2e8f0;
        }
        .dash-detail-chip-label {
            font-size: 0.65rem;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .dash-detail-chip-value {
            font-size: 0.9rem;
            font-weight: 750;
            color: #0f172a;
        }
        .dash-modal-desc {
            background: #f8fafc;
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
            font-size: 0.875rem;
            color: #475569;
            line-height: 1.6;
        }
        .dash-btn-register {
            width: 100%;
            background: linear-gradient(135deg, #F72585, #C2185B);
            color: white;
            font-weight: 700;
            padding: 1rem;
            border-radius: 16px;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            box-shadow: 0 4px 15px rgba(247, 37, 133, 0.25);
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .dash-btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(247, 37, 133, 0.35);
        }
        .dash-btn-disabled {
            width: 100%;
            background: #f1f5f9;
            color: #94a3b8;
            font-weight: 700;
            padding: 1rem;
            border-radius: 16px;
            border: none;
            cursor: not-allowed;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* ===== FORM ===== */
        .dash-form-summary {
            background: #FFF5F7;
            border: 1px solid #fce7f3;
            border-radius: 20px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .dash-form-summary-label {
            font-size: 0.7rem;
            font-weight: 800;
            color: #F72585;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .dash-form-summary-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0f172a;
        }
        .dash-form-summary-meta {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 2px;
        }
        .dash-form-section {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            border: 1px solid #fce7f3;
        }
        .dash-form-section-title {
            font-size: 0.85rem;
            font-weight: 800;
            color: #F72585;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #fce7f3;
        }
        .dash-field-group {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .dash-field {
            position: relative;
        }
        .dash-field-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #F72585;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .dash-field-textarea .dash-field-icon {
            top: 1.25rem;
            transform: none;
        }
        .dash-field input,
        .dash-field select,
        .dash-field textarea {
            width: 100%;
            border-radius: 14px;
            border: 1.5px solid #fce7f3;
            padding: 0.85rem 1rem 0.85rem 3rem;
            font-size: 0.9rem;
            color: #0f172a;
            background: #FFF9FB;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .dash-field input:focus,
        .dash-field select:focus,
        .dash-field textarea:focus {
            border-color: #F72585;
            box-shadow: 0 0 0 3px rgba(247, 37, 133, 0.12);
        }
        .dash-field input:disabled {
            background: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
            border-color: #e2e8f0;
        }
        .dash-btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #F72585, #C2185B);
            color: white;
            font-weight: 800;
            padding: 1rem;
            border-radius: 16px;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(247, 37, 133, 0.3);
            transition: transform 0.15s, box-shadow 0.15s;
            margin-top: 1.5rem;
        }
        .dash-btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(247, 37, 133, 0.4);
        }

        .dash-modal-sheet::-webkit-scrollbar { width: 0; }
    </style>

    @php
    $pelatihans = [
        [
            'title'        => 'UI/UX Design Masterclass',
            'desc'         => 'Belajar desain antarmuka dan pengalaman pengguna.',
            'category'     => 'Design',
            'card_class'   => 'pink-card',
            'icon_class'   => 'pink-icon',
            'badge_class'  => 'pink-badge',
            'icon'         => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>',
            'date'         => '15 Agustus 2026',
            'quota'        => '50 Peserta',
            'location'     => 'Online (Zoom)',
        ],
        [
            'title'        => 'Flutter Mobile Developer',
            'desc'         => 'Bangun aplikasi Android & iOS dengan satu kode base.',
            'category'     => 'Mobile Dev',
            'card_class'   => 'blue-card',
            'icon_class'   => 'blue-icon',
            'badge_class'  => 'blue-badge',
            'icon'         => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>',
            'date'         => '20 Agustus 2026',
            'quota'        => '30 Peserta',
            'location'     => 'Gedung IT, Ruang 402',
        ],
        [
            'title'        => 'Laravel Web Framework',
            'desc'         => 'Pelatihan backend website dengan PHP Laravel 11.',
            'category'     => 'Backend',
            'card_class'   => 'orange-card',
            'icon_class'   => 'orange-icon',
            'badge_class'  => 'orange-badge',
            'icon'         => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>',
            'date'         => '25 Agustus 2026',
            'quota'        => '40 Peserta',
            'location'     => 'Laboratorium Komputer',
        ],
    ];
    @endphp

    <div class="dash-root py-8" x-data="{ showModal: false, showForm: false, activeData: {}, selectedPelatihan: null }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            
            {{-- ===== CATALOG VIEW ===== --}}
            <div x-show="!showForm">
                
                {{-- HERO --}}
                <div class="dash-hero mb-8">
                    <div class="dash-hero-badge">
                        <svg class="w-3.5 h-3.5 text-white animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Portal Pelatihan Digital
                    </div>
                    <h1 class="dash-hero-name">Halo, {{ $user->name ?? 'Peserta' }}! 👋</h1>
                    @if($peserta)
                        <p class="dash-hero-sub">Anda sudah terdaftar di pelatihan <strong>{{ $peserta->pelatihan }}</strong>. Jelajahi katalog pelatihan lain di bawah ini.</p>
                    @else
                        <p class="dash-hero-sub">Selamat datang! Pilih pelatihan digital terbaik di bawah ini untuk meningkatkan keterampilan industri Anda.</p>
                    @endif
                </div>

                {{-- STATS STRIP --}}
                <div class="dash-stats-strip">
                    <div class="dash-stat-card">
                        <div class="dash-stat-num">3</div>
                        <div class="dash-stat-label">Pelatihan</div>
                    </div>
                    <div class="dash-stat-card">
                        <div class="dash-stat-num">120</div>
                        <div class="dash-stat-label">Total Kuota</div>
                    </div>
                    <div class="dash-stat-card">
                        <div class="dash-stat-num">{{ $peserta ? '1' : '0' }}</div>
                        <div class="dash-stat-label">Didaftarkan</div>
                    </div>
                </div>

                {{-- STATUS BANNER --}}
                @if($peserta)
                    <div class="dash-status-banner registered">
                        <div class="dash-status-icon registered">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <div class="dash-status-text-title registered">Sudah Terdaftar</div>
                            <div class="dash-status-text-body">{{ $peserta->pelatihan }}</div>
                        </div>
                    </div>
                @else
                    <div class="dash-status-banner unregistered">
                        <div class="dash-status-icon unregistered">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="dash-status-text-title unregistered">Belum Terdaftar</div>
                            <div class="dash-status-text-body">Pilih salah satu program di bawah untuk memulai pendaftaran.</div>
                        </div>
                    </div>
                @endif

                {{-- SECTION HEADER --}}
                <div class="flex items-center justify-between mb-4 mt-6">
                    <span class="text-lg font-black text-slate-800 tracking-tight">Katalog Program Pelatihan</span>
                    <span class="text-xs font-semibold bg-pink-50 text-pink-700 px-3 py-1 rounded-full border border-pink-100">{{ count($pelatihans) }} Program Tersedia</span>
                </div>

                {{-- PELATIHAN CARDS --}}
                <div class="flex flex-col gap-4 pb-12">
                    @foreach($pelatihans as $p)
                        <div class="dash-pelatihan-card {{ $p['card_class'] }}"
                             @click="activeData = {{ json_encode($p) }}; showModal = true">
                            <div class="dash-card-icon-wrap {{ $p['icon_class'] }}">
                                {!! $p['icon'] !!}
                            </div>
                            <div class="dash-card-body">
                                <span class="dash-card-badge {{ $p['badge_class'] }}">{{ $p['category'] }}</span>
                                <div class="dash-card-title">{{ $p['title'] }}</div>
                                <div class="dash-card-desc">{{ $p['desc'] }}</div>
                                <div class="dash-card-meta">
                                    <span class="dash-card-meta-item">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $p['date'] }}
                                    </span>
                                    <span class="dash-card-meta-item">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $p['quota'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="dash-card-arrow">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ===== MODAL BOTTOM SHEET ===== --}}
            <div x-show="showModal" style="display:none" class="fixed inset-0 z-50">
                <div class="dash-modal-overlay" @click="showModal = false"></div>
                <div class="dash-modal-sheet"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="translate-y-full"
                     x-transition:enter-end="translate-y-0"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="translate-y-0"
                     x-transition:leave-end="translate-y-full">
                    <div class="dash-modal-handle"></div>
                    <div class="dash-modal-inner">
                        <div class="dash-modal-header">
                            <div :class="'dash-modal-icon-wrap ' + (activeData.icon_class ?? '')">
                                <div x-html="activeData.icon"></div>
                            </div>
                            <div>
                                <div class="dash-modal-title" x-text="activeData.title"></div>
                                <div class="dash-modal-sub" x-text="activeData.category"></div>
                            </div>
                        </div>

                        <div class="dash-detail-grid">
                            <div class="dash-detail-chip">
                                <div class="dash-detail-chip-label">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Tanggal Pelaksanaan
                                </div>
                                <div class="dash-detail-chip-value" x-text="activeData.date"></div>
                            </div>
                            <div class="dash-detail-chip">
                                <div class="dash-detail-chip-label">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Kapasitas Kuota
                                </div>
                                <div class="dash-detail-chip-value" x-text="activeData.quota"></div>
                            </div>
                            <div class="dash-detail-chip" style="grid-column: span 2;">
                                <div class="dash-detail-chip-label">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lokasi Kegiatan
                                </div>
                                <div class="dash-detail-chip-value" x-text="activeData.location"></div>
                            </div>
                        </div>

                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Pelatihan</div>
                        <div class="dash-modal-desc" x-text="activeData.desc"></div>

                        @if($peserta)
                            <button type="button" class="dash-btn-disabled" disabled>
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Anda Sudah Terdaftar di Program Lain
                            </button>
                        @else
                            <button type="button" class="dash-btn-register"
                                    @click="selectedPelatihan = activeData.title; showModal = false; showForm = true">
                                Daftar Program Ini Sekarang →
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ===== FORM VIEW ===== --}}
            @if(!$peserta)
                <div x-show="showForm" style="display:none">
                    <button @click="showForm = false" class="inline-flex items-center text-sm font-bold text-pink-600 hover:text-pink-700 transition-colors gap-1.5 mb-6">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Katalog Pelatihan
                    </button>

                    {{-- Summary Card (seperti mobile) --}}
                    <div class="dash-form-summary">
                        <div class="dash-form-summary-label">Pelatihan yang Dipilih:</div>
                        <div class="dash-form-summary-title" x-text="selectedPelatihan"></div>
                        <div class="dash-form-summary-meta">Pendaftar: {{ $user->name }}</div>
                        <div class="dash-form-summary-meta">Email: {{ $user->email }}</div>
                    </div>

                    <div class="dash-form-section">
                        <div class="dash-form-section-title">Identitas Diri</div>

                        <form action="{{ route('peserta.profil.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="pelatihan" x-model="selectedPelatihan">

                            <div class="dash-field-group">
                                <!-- Nomor Identitas -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                    </div>
                                    <input type="text" id="form_nik" name="nomor_identitas" required placeholder="Nomor Identitas">
                                </div>

                                <!-- Nama -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <input type="text" value="{{ $user->name }}" name="_nama_display" disabled placeholder="Nama">
                                    <input type="hidden" name="_nama_hidden" value="{{ $user->name }}">
                                </div>

                                <!-- Tempat Lahir -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <input type="text" id="form_tempat" name="tempat_lahir" required placeholder="Tempat Lahir">
                                </div>

                                <!-- Tanggal Lahir -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <input type="date" id="form_tanggal" name="tanggal_lahir" required placeholder="Tanggal Lahir (mm/dd/yyyy)">
                                </div>

                                <!-- Agama -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <select id="form_agama" name="agama" required>
                                        <option value="">Agama</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Kristen">Kristen</option>
                                        <option value="Katolik">Katolik</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Buddha">Buddha</option>
                                        <option value="Konghucu">Konghucu</option>
                                    </select>
                                </div>

                                <!-- Alamat -->
                                <div class="dash-field dash-field-textarea">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    </div>
                                    <textarea id="form_alamat" name="alamat" rows="3" required placeholder="Alamat"></textarea>
                                </div>

                                <!-- Nomor Telepon -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    </div>
                                    <input type="text" id="form_telp" name="no_telepon" required placeholder="Nomor Telepon">
                                </div>

                                <!-- Email -->
                                <div class="dash-field">
                                    <div class="dash-field-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <input type="email" value="{{ $user->email }}" disabled placeholder="Email">
                                    <input type="hidden" name="email" value="{{ $user->email }}">
                                </div>
                            </div>

                            <button type="submit" class="dash-btn-submit">
                                SUBMIT PENDAFTARAN
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>


