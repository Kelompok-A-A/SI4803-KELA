<x-app-layout>

    <x-slot name="header">

        <div class="sd-header">

            <div>

                <h2 class="sd-header-title">Analisis Struktur Sosial</h2>

                <p class="sd-header-subtitle">Spatial Temporal Analyst · SIGUPM</p>

            </div>

            <span class="sd-header-tag">Social Dynamics</span>

        </div>

    </x-slot>



    <div class="social-dynamics-page">

        <div class="sd-container">

            {{-- Notifikasi --}}

            @if (session('success'))

                <div class="sd-alert sd-alert-success" role="status">

                    <span class="sd-alert-icon">✓</span>

                    <span>{{ session('success') }}</span>

                </div>

            @endif



            @if (session('error'))
                <div class="sd-alert sd-alert-error" role="alert">
                    <span class="sd-alert-icon">!</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())

                <div class="sd-alert sd-alert-error" role="alert">

                    <div>

                        <strong>Terjadi kesalahan:</strong>

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                </div>

            @endif



            {{-- Pengantar halaman --}}

            <section class="sd-page-intro">

                <div>

                    <span class="sd-eyebrow">SPATIAL TEMPORAL ANALYSIS</span>

                    <h1>Social Dynamics Analysis</h1>

                    <p>Identifikasi aktor, hubungan, dan perkembangan struktur sosial masyarakat berdasarkan data yang tercatat.</p>

                </div>

                <div class="sd-intro-mark" aria-hidden="true">◎</div>

            </section>

            {{-- Akses Historical Network Snapshot --}}
            <section class="sd-card" id="historical-network-snapshot">
                <div class="sd-section-heading sd-section-heading-between">
                    <div class="sd-section-heading">
                        <div class="sd-section-icon">◷</div>
                        <div>
                            <h2>Historical Network Snapshot</h2>
                            <p>Simpan kondisi jaringan sosial pada waktu tertentu dan bandingkan perubahan struktur antarperiode.</p>
                        </div>
                    </div>
                    <a href="{{ route('social-dynamics.snapshots.index') }}" class="sd-button sd-button-primary">
                        Buka Historical Snapshot →
                    </a>
                </div>
            </section>

            {{-- Data Quality Monitoring --}}
            <section class="sd-card sd-data-quality-card" id="data-quality" aria-labelledby="data-quality-title">
                <div class="sd-section-heading">
                    <div class="sd-section-icon">✓</div>
                    <div>
                        <h2 id="data-quality-title">Data Quality Monitoring</h2>
                        <p>Pemeriksaan kelengkapan dan konsistensi data yang menjadi dasar analisis sosial.</p>
                    </div>
                    <span class="sd-quality-status {{ $dataQualityIssueCount === 0 ? 'is-clean' : 'has-issues' }}">
                        {{ $dataQualityIssueCount === 0 ? 'Tidak ada temuan' : $dataQualityIssueCount . ' jenis temuan' }}
                    </span>
                </div>
                <div class="sd-quality-grid">
                    <article class="sd-quality-metric"><span>Aktor tanpa wilayah</span><strong>{{ $actorsWithoutRegion }}</strong><small>Perlu dilengkapi jika wilayah diketahui</small></article>
                    <article class="sd-quality-metric"><span>Relasi tanpa tanggal mulai</span><strong>{{ $relationshipsWithoutStartDate }}</strong><small>Membatasi analisis temporal</small></article>
                    <article class="sd-quality-metric"><span>Relasi tanpa histori</span><strong>{{ $relationshipsWithoutHistory }}</strong><small>Perlu ditinjau kelengkapan audit perubahan</small></article>
                    <article class="sd-quality-metric"><span>Rentang tanggal tidak valid</span><strong>{{ $relationshipsWithInvalidDateRange }}</strong><small>Tanggal akhir lebih awal dari tanggal mulai</small></article>
                </div>
                <div class="sd-quality-findings">
                    @if ($dataQualityIssueCount === 0)
                        <p class="sd-quality-clean-note">Seluruh pemeriksaan dasar yang tersedia tidak menemukan masalah pada empat indikator ini.</p>
                    @else
                        <strong>Hal yang perlu ditinjau</strong>
                        <ul>
                            @foreach ($dataQualityIssues as $issue)
                                <li>{{ $issue }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <p class="sd-analysis-footnote">Pemeriksaan ini tidak mengubah data secara otomatis. Aktor tanpa wilayah atau relasi tanpa tanggal tidak selalu salah; lengkapi hanya jika informasi tersebut memang tersedia dan terverifikasi.</p>
            </section>

            {{-- Ringkasan statistik --}}

            <section class="sd-stats-grid" aria-label="Ringkasan data sosial">

                <article class="sd-stat-card">

                    <div class="sd-stat-top">

                        <span class="sd-stat-label">Total Aktor Sosial</span>

                        <span class="sd-stat-icon">♙</span>

                    </div>

                    <div class="sd-stat-value">{{ $totalActors }}</div>

                    <p>Individu, kelompok, dan organisasi</p>

                </article>



                <article class="sd-stat-card">

                    <div class="sd-stat-top">

                        <span class="sd-stat-label">Hubungan Sosial</span>

                        <span class="sd-stat-icon">↔</span>

                    </div>

                    <div class="sd-stat-value">{{ $totalRelationships }}</div>

                    <p>Relasi yang tercatat antaraktor</p>

                </article>



                <article class="sd-stat-card">

                    <div class="sd-stat-top">

                        <span class="sd-stat-label">Kelompok Sosial</span>

                        <span class="sd-stat-icon">◉</span>

                    </div>

                    <div class="sd-stat-value">{{ $totalGroups }}</div>

                    <p>Kelompok yang terdaftar</p>

                </article>



                <article class="sd-stat-card">

                    <div class="sd-stat-top">

                        <span class="sd-stat-label">Event Terverifikasi</span>

                        <span class="sd-stat-icon">✓</span>

                    </div>

                    <div class="sd-stat-value">{{ $totalApprovedEvents }}</div>

                    <p>Event yang telah disetujui</p>

                </article>

                <article class="sd-stat-card">
                    <div class="sd-stat-top">
                        <span class="sd-stat-label">Hubungan Konflik</span>
                        <span class="sd-stat-icon sd-stat-icon-danger">!</span>
                    </div>
                    <div class="sd-stat-value sd-stat-value-danger">{{ $totalConflictRelationships ?? 0 }}</div>
                    <p>Relasi dengan kondisi konflik</p>
                </article>

                <article class="sd-stat-card">
                    <div class="sd-stat-top">
                        <span class="sd-stat-label">Hubungan Positif</span>
                        <span class="sd-stat-icon">↗</span>
                    </div>
                    <div class="sd-stat-value">{{ $totalPositiveRelationships ?? 0 }}</div>
                    <p>Relasi kolaboratif dan harmonis</p>
                </article>

            </section>



            {{-- Social Intelligence Overview --}}
            <section class="sd-card sd-intelligence-card" id="social-intelligence-overview">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <span class="sd-intelligence-eyebrow">SOCIAL INTELLIGENCE OVERVIEW</span>
                        <h2>Ikhtisar Intelijen Sosial</h2>
                        <p>Gambaran kondisi hubungan dan struktur jaringan berdasarkan data yang tersimpan saat ini.</p>
                    </div>
                    <span class="sd-intelligence-live">Data sistem</span>
                </div>

                <div class="sd-intelligence-kpis">
                    <article class="sd-intelligence-kpi">
                        <span>Total Hubungan</span>
                        <strong>{{ $totalRelationships }}</strong>
                        <small>Seluruh relasi tercatat</small>
                    </article>
                    <article class="sd-intelligence-kpi sd-intelligence-kpi-warning">
                        <span>Rasio Konflik/Tegang</span>
                        <strong>{{ number_format($relationshipRiskRate, 1) }}%</strong>
                        <small>{{ $totalConflictRelationships }} dari {{ $totalRelationships }} hubungan</small>
                    </article>
                    <article class="sd-intelligence-kpi">
                        <span>Kepadatan Jaringan*</span>
                        <strong>{{ number_format($networkDensity, 1) }}%</strong>
                        <small>Estimasi pasangan relasi berarah</small>
                    </article>
                </div>

                <div class="sd-intelligence-grid">
                    <div class="sd-intelligence-panel">
                        <h3>Distribusi Status Hubungan</h3>
                        <div class="sd-distribution-list">
                            @foreach ($relationshipStatusDistribution as $item)
                                <div class="sd-distribution-row">
                                    <div class="sd-distribution-label">
                                        <span>{{ $item['label'] }}</span>
                                        <strong>{{ $item['total'] }} <small>({{ number_format($item['percentage'], 1) }}%)</small></strong>
                                    </div>
                                    <div class="sd-distribution-track">
                                        <span class="sd-distribution-fill sd-distribution-{{ $item['status'] }}" style="width: {{ $item['percentage'] }}%"></span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="sd-intelligence-panel">
                        <h3>Temuan Awal Sistem</h3>
                        <ul class="sd-intelligence-insights">
                            @foreach ($intelligenceHighlights as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <p class="sd-intelligence-note">
                    *Kepadatan jaringan merupakan estimasi deskriptif dari jumlah hubungan dibandingkan kemungkinan pasangan aktor berarah. Angka ini tidak menunjukkan kualitas hubungan, pengaruh aktor, ataupun prediksi konflik. Analisis mengikuti data yang telah dicatat.
                </p>
            </section>

            {{-- Relationship Risk Monitoring --}}
            <section class="sd-card" id="relationship-risk-monitoring">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <h2>Relationship Risk Monitoring</h2>
                        <p>Pemantauan hubungan sosial yang tercatat dalam kondisi konflik atau tegang dan masih aktif.</p>
                    </div>
                    <span class="sd-count-pill">{{ $totalMonitoredRisk }} hubungan dipantau</span>
                </div>

                <div class="sd-risk-summary">
                    <article class="sd-risk-card sd-risk-high">
                        <span>Risiko Tinggi</span>
                        <strong>{{ $totalHighRisk }}</strong>
                        <small>Hubungan berstatus konflik</small>
                    </article>
                    <article class="sd-risk-card sd-risk-medium">
                        <span>Risiko Sedang</span>
                        <strong>{{ $totalMediumRisk }}</strong>
                        <small>Hubungan berstatus tegang</small>
                    </article>
                    <article class="sd-risk-card sd-risk-total">
                        <span>Total Dipantau</span>
                        <strong>{{ $totalMonitoredRisk }}</strong>
                        <small>Hubungan aktif berisiko</small>
                    </article>
                </div>

                <div class="sd-risk-list">
                    <h3>Daftar Prioritas Pemantauan</h3>
                    @forelse ($priorityRiskRelationships as $risk)
                        <article class="sd-risk-item">
                            <div class="sd-risk-item-top">
                                <div>
                                    <strong>
                                        {{ $risk->sourceActor?->name ?? 'Aktor tidak ditemukan' }}
                                        <span>↔</span>
                                        {{ $risk->targetActor?->name ?? 'Aktor tidak ditemukan' }}
                                    </strong>
                                    <small>Jenis hubungan: {{ ucfirst($risk->relationship_type) }}</small>
                                </div>
                                <span class="sd-risk-badge sd-risk-badge-{{ $risk->risk_level }}">
                                    Risiko {{ ucfirst($risk->risk_level) }}
                                </span>
                            </div>

                            <div class="sd-risk-item-description">
                                <span>Status: <strong>{{ ucfirst($risk->current_status) }}</strong></span>
                                <p>{{ $risk->risk_explanation }}</p>
                            </div>

                            <div class="sd-risk-item-footer">
                                <span>Riwayat perubahan: {{ $risk->histories->count() }} catatan</span>
                                <a href="#tambah-hubungan">Lihat pengelolaan hubungan</a>
                            </div>
                        </article>
                    @empty
                        <div class="sd-risk-empty">
                            <strong>Tidak ada hubungan berisiko aktif.</strong>
                            <p>Belum ditemukan hubungan aktif dengan status konflik atau tegang.</p>
                        </div>
                    @endforelse
                </div>

                <p class="sd-risk-disclaimer">
                    Klasifikasi risiko didasarkan pada status hubungan yang tercatat dalam sistem dan bukan merupakan prediksi konflik otomatis.
                </p>
            </section>

            {{-- Relationship Intelligence: analisis perubahan histori --}}
            <section class="sd-card sd-relationship-intelligence" id="relationship-intelligence">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <span class="sd-intelligence-eyebrow">RELATIONSHIP INTELLIGENCE</span>
                        <h2>Analisis Dinamika Hubungan</h2>
                        <p>Membaca arah perubahan kondisi hubungan berdasarkan histori yang tercatat selama 30 hari terakhir.</p>
                    </div>
                    <span class="sd-count-pill">30 hari terakhir</span>
                </div>

                <div class="sd-ri-summary">
                    <article class="sd-ri-metric">
                        <span>Total Perubahan</span>
                        <strong>{{ $relationshipChangeCountLast30Days }}</strong>
                        <small>Perubahan status, tidak termasuk pencatatan awal</small>
                    </article>
                    <article class="sd-ri-metric sd-ri-improved">
                        <span>Perubahan Membaik</span>
                        <strong>{{ $relationshipImprovementCount }}</strong>
                        <small>Status bergerak ke kondisi lebih positif</small>
                    </article>
                    <article class="sd-ri-metric sd-ri-deteriorated">
                        <span>Perubahan Memburuk</span>
                        <strong>{{ $relationshipDeteriorationCount }}</strong>
                        <small>Status bergerak ke kondisi lebih negatif</small>
                    </article>
                    <article class="sd-ri-metric">
                        <span>Tidak Berubah</span>
                        <strong>{{ $relationshipUnchangedCount }}</strong>
                        <small>Perubahan tercatat dengan status setara</small>
                    </article>
                </div>

                <div class="sd-ri-grid">
                    <div class="sd-intelligence-panel">
                        <h3>Temuan Dinamika Hubungan</h3>
                        <ul class="sd-intelligence-insights">
                            @foreach ($relationshipIntelligenceFindings as $finding)
                                <li>{{ $finding }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="sd-intelligence-panel">
                        <h3>Dasar Interpretasi</h3>
                        <p class="sd-ri-explanation">Sistem membandingkan status sebelumnya dengan status baru menggunakan urutan: Konflik → Tegang → Netral → Membaik → Kolaboratif → Harmonis. Perubahan ke arah status yang lebih positif dihitung membaik, sedangkan arah sebaliknya dihitung memburuk.</p>
                    </div>
                </div>

                <details class="sd-ri-history" open>
                    <summary style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 12px; list-style: none;">
                        <h3 style="margin: 0;">Perubahan Status Terbaru</h3>
                        <span class="sd-button sd-button-small sd-button-primary">Sembunyikan / Tampilkan</span>
                    </summary>
                    @forelse ($recentRelationshipChanges as $history)
                        <article class="sd-ri-history-item">
                            <div class="sd-ri-history-main">
                                <strong>
                                    {{ $history->socialRelationship?->sourceActor?->name ?? 'Aktor tidak ditemukan' }}
                                    <span>↔</span>
                                    {{ $history->socialRelationship?->targetActor?->name ?? 'Aktor tidak ditemukan' }}
                                </strong>
                                <small>{{ $history->changed_at?->format('d/m/Y') ?? $history->changed_at }}</small>
                            </div>
                            <div class="sd-ri-transition">
                                <span>{{ ucfirst($history->previous_status) }}</span>
                                <span aria-hidden="true">→</span>
                                <strong>{{ ucfirst($history->new_status) }}</strong>
                                <span class="sd-ri-direction sd-ri-direction-{{ $history->change_direction }}">{{ $history->change_direction_label }}</span>
                            </div>
                            <p>{{ $history->notes ?: 'Tidak ada catatan tambahan.' }}</p>
                            <small class="sd-ri-byline">Dicatat oleh: {{ $history->changer?->name ?? 'Pengguna tidak tersedia' }}</small>
                        </article>
                    @empty
                        <div class="sd-risk-empty">
                            <strong>Belum ada perubahan status dalam 30 hari terakhir.</strong>
                            <p>Riwayat perubahan akan muncul setelah status hubungan diperbarui.</p>
                        </div>
                    @endforelse
                </details>
                <p class="sd-intelligence-note">Analisis ini bersifat deskriptif dan hanya menggunakan histori yang tersimpan. Urutan status merupakan aturan interpretasi sistem, bukan penilaian objektif atas seluruh konteks hubungan sosial.</p>
            </section>

            {{-- Social Network Intelligence --}}
            <section class="sd-card sd-network-intelligence" id="social-network-intelligence">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <span class="sd-intelligence-eyebrow">SOCIAL NETWORK INTELLIGENCE</span>
                        <h2>Analisis Struktur Jaringan Sosial</h2>
                        <p>Mengidentifikasi aktor dengan koneksi terbanyak, cakupan konektivitas, dan aktor yang belum memiliki relasi tercatat.</p>
                    </div>
                    <span class="sd-count-pill">{{ $totalActors }} aktor dianalisis</span>
                </div>

                <div class="sd-ri-summary sd-sni-summary">
                    <article class="sd-ri-metric">
                        <span>Aktor Terhubung</span>
                        <strong>{{ $connectedActorCount }}</strong>
                        <small>{{ $networkCoverageRate }}% dari seluruh aktor</small>
                    </article>
                    <article class="sd-ri-metric">
                        <span>Aktor Tanpa Koneksi</span>
                        <strong>{{ $isolatedActorCount }}</strong>
                        <small>Belum memiliki relasi tercatat</small>
                    </article>
                    <article class="sd-ri-metric">
                        <span>Rata-rata Koneksi</span>
                        <strong>{{ $averageDegree }}</strong>
                        <small>Koneksi per aktor</small>
                    </article>
                    <article class="sd-ri-metric">
                        <span>Koneksi Terbanyak</span>
                        <strong>{{ $maximumObservedDegree }}</strong>
                        <small>Jumlah relasi pada aktor teratas</small>
                    </article>
                </div>

                <div class="sd-ri-grid">
                    <div class="sd-intelligence-panel">
                        <h3>Aktor dengan Koneksi Terbanyak</h3>
                        @forelse ($mostConnectedActors as $networkActor)
                            <div class="sd-sni-actor-row">
                                <div class="sd-sni-actor-info">
                                    <strong>{{ $networkActor->name }}</strong>
                                    <small>{{ ucfirst($networkActor->actor_type) }} · {{ $networkActor->region?->name ?? 'Wilayah belum ditentukan' }}</small>
                                </div>
                                <span class="sd-sni-degree">{{ $networkActor->connection_count }} koneksi</span>
                            </div>
                        @empty
                            <p class="sd-ri-explanation">Belum ada aktor yang memiliki koneksi dalam data jaringan.</p>
                        @endforelse
                    </div>
                    <div class="sd-intelligence-panel">
                        <h3>Temuan Jaringan</h3>
                        <ul class="sd-intelligence-insights">
                            @foreach ($socialNetworkFindings as $finding)
                                <li>{{ $finding }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <p class="sd-intelligence-note">Jumlah koneksi dihitung dari relasi yang tercatat dan setiap relasi menambah satu koneksi pada masing-masing aktor yang terlibat. Indikator ini merupakan degree count sederhana, bukan bukti pengaruh, kepemimpinan, atau peran sebagai penghubung antarkelompok.</p>
            </section>

            {{-- Temporal Intelligence: tren perubahan sosial selama enam bulan --}}
            <section class="sd-card sd-temporal-intelligence" id="temporal-intelligence">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <span class="sd-intelligence-eyebrow">TEMPORAL INTELLIGENCE</span>
                        <h2>Tren Perkembangan Hubungan Sosial</h2>
                        <p>Melihat pembentukan, pengakhiran, dan perubahan status hubungan berdasarkan tanggal serta histori yang tersimpan.</p>
                    </div>
                    <span class="sd-count-pill">6 bulan terakhir</span>
                </div>

                <div class="sd-ri-summary sd-ti-summary">
                    <article class="sd-ri-metric">
                        <span>Hubungan Baru</span>
                        <strong>{{ $temporalNewRelationshipCount }}</strong>
                        <small>Mulai tercatat pada periode analisis</small>
                    </article>
                    <article class="sd-ri-metric sd-ri-deteriorated">
                        <span>Hubungan Berakhir</span>
                        <strong>{{ $temporalEndedRelationshipCount }}</strong>
                        <small>Berdasarkan tanggal akhir hubungan</small>
                    </article>
                    <article class="sd-ri-metric sd-ri-improved">
                        <span>Perubahan Status</span>
                        <strong>{{ $temporalStatusChangeCount }}</strong>
                        <small>Catatan histori perubahan status</small>
                    </article>
                    <article class="sd-ri-metric">
                        <span>Puncak Aktivitas Bulanan</span>
                        <strong>{{ $temporalPeakActivity }}</strong>
                        <small>Kejadian tertinggi dalam satu bulan</small>
                    </article>
                </div>

                <div class="sd-intelligence-panel sd-ti-chart-panel">
                    <div class="sd-ti-chart-heading">
                        <div>
                            <h3>Aktivitas Hubungan per Bulan</h3>
                            <p>{{ \Illuminate\Support\Carbon::parse($temporalStartDate)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($temporalEndDate)->format('d M Y') }}</p>
                        </div>
                        <div class="sd-ti-legend">
                            <span><i class="sd-ti-dot sd-ti-new"></i>Hubungan baru</span>
                            <span><i class="sd-ti-dot sd-ti-ended"></i>Berakhir</span>
                            <span><i class="sd-ti-dot sd-ti-changes"></i>Perubahan status</span>
                        </div>
                    </div>
                    <div class="sd-ti-month-list">
                        @foreach ($temporalTrend as $month)
                            @php
                                $monthTotal = $month['new_relationships'] + $month['ended_relationships'] + $month['status_changes'];
                                $barScale = max(1, $temporalPeakActivity);
                            @endphp
                            <div class="sd-ti-month-row">
                                <div class="sd-ti-month-label">{{ $month['label'] }}</div>
                                <div class="sd-ti-bars" aria-label="{{ $month['label'] }}: {{ $monthTotal }} kejadian">
                                    <div class="sd-ti-bar sd-ti-new" style="width: {{ ($month['new_relationships'] / $barScale) * 100 }}%"></div>
                                    <div class="sd-ti-bar sd-ti-ended" style="width: {{ ($month['ended_relationships'] / $barScale) * 100 }}%"></div>
                                    <div class="sd-ti-bar sd-ti-changes" style="width: {{ ($month['status_changes'] / $barScale) * 100 }}%"></div>
                                </div>
                                <strong class="sd-ti-month-total">{{ $monthTotal }}</strong>
                            </div>
                        @endforeach
                    </div>
                    <p class="sd-ti-chart-footnote">Panjang setiap indikator dibandingkan dengan jumlah kejadian tertinggi pada satu bulan dalam periode ini. Nilai 0 berarti belum ada catatan pada kategori tersebut.</p>
                </div>

                <div class="sd-intelligence-panel sd-ti-findings">
                    <h3>Temuan Temporal</h3>
                    <ul class="sd-intelligence-insights">
                        @foreach ($temporalFindings as $finding)
                            <li>{{ $finding }}</li>
                        @endforeach
                    </ul>
                </div>
                <p class="sd-intelligence-note">Analisis ini bersifat deskriptif. Hubungan baru dihitung dari started_at, hubungan berakhir dari ended_at, dan perubahan status dari histori. Sistem belum merekonstruksi kondisi status seluruh jaringan pada masa lalu karena belum tersedia snapshot berkala.</p>
            </section>

            {{-- Conflict Trend Detection --}}
            <section class="sd-card sd-conflict-trend sd-premium-analysis" id="conflict-trend-detection">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <span class="sd-intelligence-eyebrow">CONFLICT TREND DETECTION</span>
                        <h2>Analisis Eskalasi Hubungan</h2>
                        <p>Memantau perubahan histori yang bergerak menuju status lebih berisiko dalam enam bulan terakhir.</p>
                    </div>
                    <span class="sd-count-pill">Analisis historis</span>
                </div>

                <div class="sd-analysis-kpis">
                    <article class="sd-analysis-kpi">
                        <span>Total Riwayat Berstatus Konflik/Tegang</span>
                        <strong>{{ $totalRiskStatusEntries }}</strong>
                        <small>Jumlah perubahan histori yang berakhir pada status konflik atau tegang</small>
                    </article>
                    <article class="sd-analysis-kpi is-alert">
                        <span>Perubahan Menuju Risiko Lebih Tinggi</span>
                        <strong>{{ $totalRiskEscalations }}</strong>
                        <small>Perubahan status yang bergerak ke tingkat risiko lebih tinggi</small>
                    </article>
                    <article class="sd-analysis-kpi">
                        <span>Puncak Riwayat Berisiko</span>
                        <strong>{{ $peakRiskMonth && $peakRiskMonth['risk_entries'] > 0 ? $peakRiskMonth['risk_entries'] : 0 }}</strong>
                        <small>Periode dengan riwayat berisiko terbanyak: {{ $riskTrendPeakLabel }}</small>
                    </article>
                    <article class="sd-analysis-kpi {{ $riskTrendDelta > 0 ? 'is-alert' : 'is-positive' }}">
                        <span>Selisih Riwayat Bulan Terakhir</span>
                        <strong>{{ $riskTrendDelta > 0 ? '+' : '' }}{{ $riskTrendDelta }}</strong>
                        <small>{{ ucfirst($riskTrendDirection) }} {{ abs($riskTrendDelta) }} riwayat dibanding bulan sebelumnya</small>
                    </article>
                </div>

                <div class="sd-analysis-panel sd-trend-panel">
                    <div class="sd-analysis-panel-heading">
                        <div>
                            <h3>Tren Riwayat Berisiko dan Eskalasi</h3>
                            <p>Jumlah perubahan status yang tercatat setiap bulan selama enam bulan terakhir.</p>
                        </div>
                        <div class="sd-analysis-legend">
                            <span><i class="sd-legend-risk"></i>Riwayat berstatus konflik/tegang</span>
                            <span><i class="sd-legend-escalation"></i>Eskalasi</span>
                        </div>
                    </div>
                    @php
                        $trendMax = max(1, (int) max($conflictTrend->max('risk_entries') ?? 0, $conflictTrend->max('escalations') ?? 0));
                        $trendRiskPoints = [];
                        $trendEscalationPoints = [];
                        $trendCount = max(1, $conflictTrend->count());
                        foreach ($conflictTrend as $trendIndex => $trendMonth) {
                            $x = 58 + ($trendCount > 1 ? ($trendIndex * (790 / ($trendCount - 1))) : 395);
                            $riskY = 205 - (((int) $trendMonth['risk_entries'] / $trendMax) * 165);
                            $escalationY = 205 - (((int) $trendMonth['escalations'] / $trendMax) * 165);
                            $trendRiskPoints[] = round($x, 1) . ',' . round($riskY, 1);
                            $trendEscalationPoints[] = round($x, 1) . ',' . round($escalationY, 1);
                        }
                    @endphp
                    <div class="sd-trend-chart-wrap">
                        <svg class="sd-trend-chart" viewBox="0 0 900 270" role="img" aria-label="Grafik tren catatan berisiko dan eskalasi enam bulan terakhir">
                            @foreach ([40, 95, 150, 205] as $gridY)
                                <line x1="58" y1="{{ $gridY }}" x2="848" y2="{{ $gridY }}" class="sd-chart-gridline" />
                            @endforeach
                            <polyline points="{{ implode(' ', $trendRiskPoints) }}" class="sd-chart-line sd-chart-line-risk" />
                            <polyline points="{{ implode(' ', $trendEscalationPoints) }}" class="sd-chart-line sd-chart-line-escalation" />
                            @foreach ($conflictTrend as $trendIndex => $trendMonth)
                                @php
                                    $x = 58 + ($trendCount > 1 ? ($trendIndex * (790 / ($trendCount - 1))) : 395);
                                    $riskY = 205 - (((int) $trendMonth['risk_entries'] / $trendMax) * 165);
                                    $escalationY = 205 - (((int) $trendMonth['escalations'] / $trendMax) * 165);
                                @endphp
                                <circle cx="{{ $x }}" cy="{{ $riskY }}" r="5" class="sd-chart-point-risk"><title>{{ $trendMonth['label'] }}: {{ $trendMonth['risk_entries'] }} catatan berisiko</title></circle>
                                <circle cx="{{ $x }}" cy="{{ $escalationY }}" r="4" class="sd-chart-point-escalation"><title>{{ $trendMonth['label'] }}: {{ $trendMonth['escalations'] }} eskalasi</title></circle>
                                <text x="{{ $x }}" y="238" text-anchor="middle" class="sd-chart-month-label">{{ $trendMonth['label'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                    <div class="sd-trend-data-table">
                        <div class="sd-trend-data-head"><span>Periode</span><span>Catatan berisiko</span><span>Eskalasi</span></div>
                        @foreach ($conflictTrend as $trendMonth)
                            <div class="sd-trend-data-row"><span>{{ $trendMonth['label'] }}</span><strong>{{ $trendMonth['risk_entries'] }}</strong><strong>{{ $trendMonth['escalations'] }}</strong></div>
                        @endforeach
                    </div>
                    <p class="sd-analysis-footnote">Satu hubungan dapat memiliki beberapa catatan histori, sehingga angka grafik menunjukkan frekuensi perubahan yang tersimpan, bukan jumlah hubungan unik. Grafik ini juga bukan prediksi konflik.</p>
                    <div class="sd-analysis-footnote" style="margin-top: 12px; padding: 12px 14px; border: 1px solid rgba(45, 212, 191, .22); border-radius: 10px; background: rgba(15, 118, 110, .08);">
                        <strong style="color: #5eead4;">Kondisi Hubungan Saat Ini</strong>
                        <p style="margin: 5px 0 0;">Saat ini terdapat <strong>{{ $totalMonitoredRisk }}</strong> hubungan aktif berstatus Konflik atau Tegang yang masuk pemantauan risiko. Angka ini berbeda dari grafik karena grafik menghitung seluruh catatan perubahan historis, sedangkan angka ini menghitung hubungan aktif berdasarkan status terkini.</p>
                    </div>
                </div>
            </section>

            {{-- Community Detection --}}
            <section class="sd-card sd-community-detection sd-premium-analysis" id="community-detection">
                <div class="sd-section-heading sd-section-heading-between">
                    <div>
                        <span class="sd-intelligence-eyebrow">COMMUNITY DETECTION</span>
                        <h2>Peta Komunitas Jaringan</h2>
                        <p>Visualisasi komponen aktor yang terhubung berdasarkan relasi yang tercatat.</p>
                    </div>
                    <span class="sd-count-pill">{{ $communityCount }} komunitas</span>
                </div>
                <div class="sd-analysis-kpis sd-community-kpis">
                    <article class="sd-analysis-kpi"><span>Komunitas Terhubung</span><strong>{{ $communityCount }}</strong><small>Komponen jaringan teridentifikasi</small></article>
                    <article class="sd-analysis-kpi"><span>Anggota Terbesar</span><strong>{{ $largestCommunitySize }}</strong><small>Aktor pada komponen terbesar</small></article>
                    <article class="sd-analysis-kpi"><span>Aktor Terhubung</span><strong>{{ $connectedActorCount }}</strong><small>Dari {{ $totalActors }} aktor terdaftar</small></article>
                    <article class="sd-analysis-kpi"><span>Aktor Terisolasi</span><strong>{{ $isolatedActorCount }}</strong><small>Belum memiliki relasi tercatat</small></article>
                </div>

                <div class="sd-community-layout">
                    <div class="sd-analysis-panel sd-community-map-panel">
                        <div class="sd-analysis-panel-heading"><div><h3>Visualisasi Keterhubungan</h3><p>Garis menunjukkan relasi yang tercatat; titik menunjukkan aktor.</p></div></div>
                        @forelse ($detectedCommunities as $communityIndex => $community)
                            @php
                                $nodeCount = max(1, count($community['members']));
                                $centerX = 350; $centerY = 155; $radiusX = min(225, 75 + ($nodeCount * 24)); $radiusY = min(105, 35 + ($nodeCount * 12));
                                $nodePositions = [];
                                foreach ($community['members'] as $nodeIndex => $member) {
                                    $angle = (- pi() / 2) + (2 * pi() * $nodeIndex / $nodeCount);
                                    $nodePositions[$member['id']] = [
                                        'x' => $centerX + cos($angle) * $radiusX,
                                        'y' => $centerY + sin($angle) * $radiusY,
                                    ];
                                }
                            @endphp
                            <div class="sd-community-map-block">
                                <div class="sd-community-map-title"><span class="sd-community-color-dot"></span><strong>Komunitas {{ $communityIndex + 1 }}</strong><small>{{ $community['size'] }} aktor · {{ count($community['edges']) }} relasi</small></div>
                                <svg class="sd-community-svg" viewBox="0 0 700 310" role="img" aria-label="Peta Komunitas {{ $communityIndex + 1 }}">
                                    @foreach ($community['edges'] as $edge)
                                        @if (isset($nodePositions[$edge['source']], $nodePositions[$edge['target']]))
                                            <line x1="{{ $nodePositions[$edge['source']]['x'] }}" y1="{{ $nodePositions[$edge['source']]['y'] }}" x2="{{ $nodePositions[$edge['target']]['x'] }}" y2="{{ $nodePositions[$edge['target']]['y'] }}" class="sd-community-edge" />
                                        @endif
                                    @endforeach
                                    @foreach ($community['members'] as $nodeIndex => $member)
                                        @php $position = $nodePositions[$member['id']]; @endphp
                                        <circle cx="{{ $position['x'] }}" cy="{{ $position['y'] }}" r="22" class="sd-community-node"><title>{{ $member['name'] }}</title></circle>
                                        <text x="{{ $position['x'] }}" y="{{ $position['y'] + 39 }}" text-anchor="middle" class="sd-community-node-label">{{ \Illuminate\Support\Str::limit($member['name'], 19) }}</text>
                                    @endforeach
                                </svg>
                            </div>
                        @empty
                            <div class="sd-community-empty"><span>Belum ada jaringan terhubung</span><p>Tambahkan relasi antaraktor untuk membentuk komponen komunitas.</p></div>
                        @endforelse
                    </div>
                    <div class="sd-analysis-panel sd-community-members-panel">
                        <h3>Anggota Komunitas</h3>
                        @forelse ($detectedCommunities as $communityIndex => $community)
                            <div class="sd-community-member-group">
                                <div class="sd-community-member-heading"><strong>Komunitas {{ $communityIndex + 1 }}</strong><span>{{ $community['size'] }} aktor</span></div>
                                @foreach ($community['members'] as $member)
                                    <div class="sd-community-member"><span class="sd-community-avatar">{{ strtoupper(substr($member['name'], 0, 1)) }}</span><div><strong>{{ $member['name'] }}</strong><small>{{ ucfirst($member['type']) }}</small></div></div>
                                @endforeach
                            </div>
                        @empty
                            <p class="sd-analysis-muted">Belum ada anggota komunitas.</p>
                        @endforelse
                        @if ($isolatedActorCount > 0)
                            <div class="sd-community-isolated-note"><strong>{{ $isolatedActorCount }} aktor terisolasi</strong><small>Aktor ini belum memiliki relasi dalam data jaringan.</small></div>
                        @endif
                    </div>
                </div>
                <p class="sd-analysis-footnote">Metode menggunakan connected components dengan relasi dua arah. Satu komunitas besar berarti semua aktor berada dalam satu komponen yang saling terhubung melalui jalur relasi, bukan berarti setiap aktor berhubungan langsung satu sama lain.</p>
            </section>

            {{-- Form tambah aktor --}}

            <section class="sd-card" id="manajemen-aktor">

                <div class="sd-section-heading">

                    <div class="sd-section-icon">♙</div>

                    <div>

                        <h2>Manajemen Aktor Sosial</h2>

                        <p>Tambahkan individu, kelompok, atau organisasi yang terlibat dalam aktivitas sosial.</p>

                    </div>

                </div>



                <form action="{{ route('social-dynamics.actors.store') }}" method="POST">

                    @csrf

                    <div class="sd-form-grid">

                        <div class="sd-field">

                            <label for="actor-name">Nama Aktor <span>\*</span></label>

                            <input id="actor-name" type="text" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Contoh: Karang Taruna RW 01">

                            @error('name') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="actor-type">Jenis Aktor <span>\*</span></label>

                            <select id="actor-type" name="actor_type" required>

                                <option value="">Pilih jenis aktor</option>

                                <option value="individu" @selected(old('actor_type') === 'individu')>Individu</option>

                                <option value="kelompok" @selected(old('actor_type') === 'kelompok')>Kelompok</option>

                                <option value="organisasi" @selected(old('actor_type') === 'organisasi')>Organisasi</option>

                            </select>

                            @error('actor_type') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="actor-category">Kategori Sosial <span>\*</span></label>

                            <input id="actor-category" type="text" name="category" value="{{ old('category') }}" required maxlength="255" placeholder="Contoh: Pemuda, Pendidikan, Lingkungan">

                            @error('category') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="actor-region">Wilayah</label>

                            <select id="actor-region" name="region_id">

                                <option value="">Pilih wilayah</option>

                                @foreach ($regions as $region)

                                    <option value="{{ $region->id }}" @selected((string) old('region_id') === (string) $region->id)>{{ $region->name }}</option>

                                @endforeach

                            </select>

                            @error('region_id') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field sd-field-full">

                            <label for="actor-description">Deskripsi</label>

                            <textarea id="actor-description" name="description" rows="3" maxlength="2000" placeholder="Tuliskan deskripsi singkat aktor sosial...">{{ old('description') }}</textarea>

                            @error('description') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>

                    </div>



                    <div class="sd-form-actions">

                        <button type="submit" class="sd-button sd-button-primary">＋ Tambahkan Aktor</button>

                    </div>

                </form>

            </section>



            {{-- Daftar aktor --}}

            <section class="sd-card">

                <div class="sd-section-heading sd-section-heading-between">

                    <div>

                        <h2>Daftar Aktor Sosial</h2>

                        <p>Data individu, kelompok, dan organisasi yang terdaftar dalam sistem.</p>

                    </div>

                    <span class="sd-count-pill">{{ $actors->total() }} aktor</span>

                </div>



                <div class="sd-table-wrap">

                    <table class="sd-table">

                        <thead>

                            <tr>

                                <th>Nama Aktor</th>

                                <th>Jenis</th>

                                <th>Kategori</th>

                                <th>Wilayah</th>

                                <th class="sd-text-center">Jumlah Event</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($actors as $actor)

                                <tr>

                                    <td class="sd-table-primary">{{ $actor->name }}</td>

                                    <td><span class="sd-type-pill">{{ ucfirst($actor->actor_type) }}</span></td>

                                    <td>{{ $actor->category ?: '-' }}</td>

                                    <td>{{ $actor->region?->name ?? '-' }}</td>

                                    <td class="sd-text-center"><span class="sd-number-pill">{{ $actor->events_count }}</span></td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="sd-empty-cell">Belum ada aktor sosial. Tambahkan aktor melalui formulir di atas.</td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                @if ($actors->hasPages())

                    <div class="sd-pagination">{{ $actors->links() }}</div>

                @endif

            </section>



            {{-- Form hubungan antaraktor --}}

            <section class="sd-card" id="tambah-hubungan">

                <div class="sd-section-heading">

                    <div class="sd-section-icon">↔</div>

                    <div>

                        <h2>Hubungan Antaraktor</h2>

                        <p>Catat bentuk hubungan yang terbentuk antara dua aktor sosial.</p>

                    </div>

                </div>



                <form action="{{ route('social-dynamics.relationships.store') }}" method="POST">

                    @csrf

                    <div class="sd-form-grid">

                        <div class="sd-field">

                            <label for="source-actor">Aktor Pertama <span>\*</span></label>

                            <select id="source-actor" name="source_actor_id" required>

                                <option value="">Pilih aktor pertama</option>

                                @foreach ($allActors as $actor)

                                    <option value="{{ $actor->id }}" @selected((string) old('source_actor_id') === (string) $actor->id)>{{ $actor->name }}</option>

                                @endforeach

                            </select>

                            @error('source_actor_id') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="target-actor">Aktor Kedua <span>\*</span></label>

                            <select id="target-actor" name="target_actor_id" required>

                                <option value="">Pilih aktor kedua</option>

                                @foreach ($allActors as $actor)

                                    <option value="{{ $actor->id }}" @selected((string) old('target_actor_id') === (string) $actor->id)>{{ $actor->name }}</option>

                                @endforeach

                            </select>

                            @error('target_actor_id') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="relationship-type">Jenis Hubungan <span>\*</span></label>

                            <select id="relationship-type" name="relationship_type" required>

                                <option value="">Pilih jenis hubungan</option>

                                @foreach (['kolaborasi' => 'Kolaborasi', 'koordinasi' => 'Koordinasi', 'dukungan' => 'Dukungan', 'komunikasi' => 'Komunikasi', 'konflik' => 'Konflik'] as $value => $label)

                                    <option value="{{ $value }}" @selected(old('relationship_type') === $value)>{{ $label }}</option>

                                @endforeach

                            </select>

                            @error('relationship_type') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="relationship-start">Tanggal Mulai Hubungan</label>

                            <input id="relationship-start" type="date" name="started_at" value="{{ old('started_at') }}">

                            @error('started_at') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="relationship-end">Tanggal Berakhir</label>

                            <input id="relationship-end" type="date" name="ended_at" value="{{ old('ended_at') }}">

                            @error('ended_at') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>



                        <div class="sd-field">

                            <label for="relationship-notes">Keterangan</label>

                            <input id="relationship-notes" type="text" name="notes" value="{{ old('notes') }}" maxlength="1000" placeholder="Keterangan hubungan sosial">

                            @error('notes') <small class="sd-field-error">{{ $message }}</small> @enderror

                        </div>

                    </div>



                    <div class="sd-form-actions">

                        <button type="submit" class="sd-button sd-button-primary">＋ Simpan Hubungan</button>

                    </div>

                </form>

            </section>



            {{-- Daftar hubungan --}}

            <section class="sd-card">

                <div class="sd-section-heading sd-section-heading-between">

                    <div>

                        <h2>Daftar Hubungan Antaraktor</h2>

                        <p>Daftar relasi yang menjadi dasar visualisasi jaringan sosial.</p>

                    </div>

                    <span class="sd-count-pill">{{ $relationships->total() }} hubungan</span>

                </div>



                <div class="sd-table-wrap">

                    <table class="sd-table">

                        <thead>

                            <tr>

                                <th>Aktor Pertama</th>

                                <th>Hubungan</th>

                                <th>Aktor Kedua</th>

                                <th>Tanggal Mulai</th>

                                <th>Status Terkini</th>

                                <th>Kelola Status &amp; Riwayat</th>

                                <th>Keterangan</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($relationships as $relationship)

                                <tr>

                                    <td class="sd-table-primary">{{ $relationship->sourceActor?->name ?? '-' }}</td>

                                    <td><span class="sd-relation-pill sd-relation-{{ strtolower($relationship->relationship_type) }}">{{ ucfirst($relationship->relationship_type) }}</span></td>

                                    <td class="sd-table-primary">{{ $relationship->targetActor?->name ?? '-' }}</td>

                                    <td>{{ $relationship->started_at?->format('d/m/Y') ?? '-' }}</td>

                                    @php
                                        $statusLabels = [
                                            'konflik' => 'Konflik',
                                            'tegang' => 'Tegang',
                                            'netral' => 'Netral',
                                            'membaik' => 'Membaik',
                                            'kolaboratif' => 'Kolaboratif',
                                            'harmonis' => 'Harmonis',
                                        ];
                                        $currentStatus = $relationship->current_status ?? 'netral';
                                    @endphp
                                    <td>
                                        <span class="sd-status-pill sd-status-{{ $currentStatus }}">
                                            {{ $statusLabels[$currentStatus] ?? ucfirst($currentStatus) }}
                                        </span>
                                    </td>
                                    <td class="sd-relationship-management">
                                        <form action="{{ route('social-dynamics.relationships.status.update', $relationship) }}"
                                              method="POST" class="sd-status-form">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sd-sr-only" for="relationship-status-{{ $relationship->id }}">Ubah status hubungan</label>
                                            <select id="relationship-status-{{ $relationship->id }}" name="current_status" required>
                                                @foreach ($statusLabels as $statusValue => $statusLabel)
                                                    <option value="{{ $statusValue }}" @selected($currentStatus === $statusValue)>{{ $statusLabel }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="notes" maxlength="1000"
                                                   placeholder="Catatan perubahan (opsional)"
                                                   aria-label="Catatan perubahan status">
                                            <button type="submit" class="sd-button sd-button-small sd-button-primary">Simpan</button>
                                        </form>

                                        <details class="sd-history-details">
                                            <summary>Lihat riwayat ({{ $relationship->histories->count() }})</summary>
                                            <div class="sd-history-timeline">
                                                @forelse ($relationship->histories as $history)
                                                    <article class="sd-history-item">
                                                        <span class="sd-history-marker"></span>
                                                        <div class="sd-history-content">
                                                            <strong>{{ $statusLabels[$history->new_status] ?? ucfirst($history->new_status) }}</strong>
                                                            <small>
                                                                {{ $history->changed_at?->format('d/m/Y') ?? $history->created_at?->format('d/m/Y H:i') ?? '-' }}
                                                                · {{ $history->changer?->name ?? 'Sistem' }}
                                                            </small>
                                                            @if ($history->previous_status)
                                                                <p>{{ $statusLabels[$history->previous_status] ?? ucfirst($history->previous_status) }} → {{ $statusLabels[$history->new_status] ?? ucfirst($history->new_status) }}</p>
                                                            @else
                                                                <p>Status awal hubungan</p>
                                                            @endif
                                                            @if ($history->notes)
                                                                <p class="sd-history-note">{{ $history->notes }}</p>
                                                            @endif
                                                        </div>
                                                    </article>
                                                @empty
                                                    <p class="sd-history-empty">Belum ada riwayat perubahan status.</p>
                                                @endforelse
                                            </div>
                                        </details>
                                    </td>

                                    <td>{{ $relationship->notes ?: '-' }}</td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="sd-empty-cell">Belum ada hubungan antaraktor yang tercatat.</td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                @if ($relationships->hasPages())

                    <div class="sd-pagination">{{ $relationships->links() }}</div>

                @endif

            </section>



            {{-- Social Network Graph --}}

            <section class="sd-card">

                <div class="sd-section-heading sd-section-heading-between sd-graph-heading">

                    <div class="sd-section-heading">

                        <div class="sd-section-icon">◎</div>

                        <div>

                            <h2>Social Network Graph</h2>

                            <p>Visualisasi hubungan dan interaksi antaraktor sosial berdasarkan data relasi.</p>

                        </div>

                    </div>

                    <button type="button" id="graph-fit" class="sd-button sd-button-outline">Atur Tampilan</button>

                </div>



                <div class="sd-graph-legend">

                    <span><i class="sd-legend-dot sd-dot-individu"></i> Individu</span>

                    <span><i class="sd-legend-dot sd-dot-kelompok"></i> Kelompok</span>

                    <span><i class="sd-legend-dot sd-dot-organisasi"></i> Organisasi</span>

                    <span><i class="sd-legend-line"></i> Hubungan antaraktor</span>
                    <span><i class="sd-legend-status sd-legend-conflict"></i> Konflik / Tegang</span>
                    <span><i class="sd-legend-status sd-legend-neutral"></i> Netral</span>
                    <span><i class="sd-legend-status sd-legend-positive"></i> Membaik / Kolaboratif / Harmonis</span>

                </div>



                <div id="social-network" class="sd-graph-canvas" role="img" aria-label="Grafik jaringan hubungan antaraktor sosial">

                    <div class="sd-graph-loading">Memuat visualisasi jaringan sosial...</div>

                </div>



                <div class="sd-graph-footer">

                    <span id="graph-summary">Node menunjukkan aktor sosial dan garis menunjukkan hubungan antaraktor.</span>

                    <span id="graph-status" class="sd-graph-status">Memuat data</span>

                </div>

            </section>



            {{-- Analisis temporal --}}

            <section class="sd-card">

                <div class="sd-section-heading">

                    <div class="sd-section-icon">◷</div>

                    <div>

                        <h2>Analisis Perubahan Struktur Sosial</h2>

                        <p>Pilih rentang waktu untuk melihat hubungan sosial yang aktif pada periode tersebut.</p>

                    </div>

                </div>



                <form id="temporal-form" class="sd-form-grid sd-temporal-form">

                    <div class="sd-field">

                        <label for="temporal-start">Tanggal Mulai <span>\*</span></label>

                        <input id="temporal-start" type="date" name="start_date" required>

                    </div>

                    <div class="sd-field">

                        <label for="temporal-end">Tanggal Akhir <span>\*</span></label>

                        <input id="temporal-end" type="date" name="end_date" required>

                    </div>

                    <div class="sd-field sd-temporal-action">

                        <label class="sd-label-spacer">Aksi</label>

                        <button type="submit" class="sd-button sd-button-primary">Analisis Periode</button>

                    </div>

                </form>



                <div id="temporal-result" class="sd-temporal-result" aria-live="polite">

                    <strong>Belum ada analisis</strong>

                    <p>Pilih tanggal mulai dan tanggal akhir, kemudian tekan tombol Analisis Periode.</p>

                </div>
                <div id="activity-stage-result" class="sd-stage-result" aria-live="polite">
                    <div class="sd-stage-heading">
                        <h3>Kategorisasi Tahapan Aktivitas Sosial</h3>
                        <p>Hasil klasifikasi aktivitas aktor berdasarkan keterlibatan aktor dan relasi sosial yang tercatat pada periode analisis.</p>
                    </div>
                    <p class="sd-stage-empty">Jalankan Analisis Periode untuk melihat kategori Initiation, Development, dan Consolidation.</p>
                </div>

            </section>

        </div>

    </div>



    {{-- Cytoscape --}}

    <script src="https://cdn.jsdelivr.net/npm/cytoscape@3.30.4/dist/cytoscape.min.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', () => {

            const graphContainer = document.getElementById('social-network');

            const graphStatus = document.getElementById('graph-status');

            const graphSummary = document.getElementById('graph-summary');

            const fitButton = document.getElementById('graph-fit');

            let socialGraph = null;



            const showGraphError = (message) => {

                graphContainer.innerHTML = `<div class="sd-graph-message sd-graph-error">${message}</div>`;

                graphStatus.textContent = 'Gagal memuat';

            };



            if (typeof cytoscape === 'undefined') {

                showGraphError('Library visualisasi tidak berhasil dimuat. Periksa koneksi internet atau pemuatan Cytoscape.js.');

            } else {

                fetch(@json(route('social-dynamics.network-data')), {

                    headers: { 'Accept': 'application/json' }

                })

                .then(response => {

                    if (!response.ok) throw new Error(`Server mengembalikan status ${response.status}.`);

                    return response.json();

                })

                .then(payload => {

                    const rawNodes = Array.isArray(payload.nodes) ? payload.nodes : [];

                    const rawEdges = Array.isArray(payload.edges) ? payload.edges : [];



                    // API mengirim format Cytoscape { data: {...} }.

                    // Normalisasi juga mendukung jika API mengirim objek data secara langsung.

                    const nodes = rawNodes.map((item, index) => {

                        const source = item.data ?? item;

                        const id = String(source.id ?? `actor-${index + 1}`);

                        return {

                            group: 'nodes',

                            data: {

                                ...source,

                                id,

                                label: String(source.label ?? source.name ?? `Aktor ${index + 1}`),

                                actorType: String(source.type ?? source.actor_type ?? 'individu').toLowerCase()

                            }

                        };

                    });



                    const nodeIds = new Set(nodes.map(node => node.data.id));

                    const edges = rawEdges.map((item, index) => {

                        const source = item.data ?? item;

                        return {

                            group: 'edges',

                            data: {

                                ...source,

                                id: `relationship-${String(source.id ?? index + 1)}`, // Prefix agar ID edge tidak bentrok dengan ID node.

                                source: String(source.source ?? source.source_actor_id ?? ''),

                                target: String(source.target ?? source.target_actor_id ?? ''),

                                label: String(source.label ?? source.relationship_type ?? 'Hubungan').toLowerCase(),
                                status: String(source.status ?? source.current_status ?? 'netral').toLowerCase()

                            }

                        };

                    }).filter(edge =>

                        nodeIds.has(edge.data.source) && nodeIds.has(edge.data.target)

                    );



                    if (nodes.length === 0) {

                        graphContainer.innerHTML = '<div class="sd-graph-message">Belum ada aktor sosial untuk divisualisasikan. Tambahkan aktor terlebih dahulu.</div>';

                        graphStatus.textContent = 'Belum ada aktor';

                        graphSummary.textContent = 'Grafik akan muncul setelah aktor sosial ditambahkan.';

                        return;

                    }



                    // Hapus placeholder loading sebelum Cytoscape membuat canvas.

                    // Jika tidak dihapus, tulisan loading akan tetap menutupi grafik.

                    graphContainer.replaceChildren();



                    socialGraph = cytoscape({

                        container: graphContainer,

                        // Render canvas pada resolusi lebih tinggi agar node, garis, dan teks lebih tajam.
                        // Dibatasi 3x agar tetap ringan pada layar dengan DPR tinggi.
                        pixelRatio: Math.min((window.devicePixelRatio || 1) * 2, 3),

                        elements: { nodes, edges },

                        minZoom: 0.35,

                        maxZoom: 2.5,

                        wheelSensitivity: 0.18,

                        style: [

                            {

                                selector: 'node',

                                style: {

                                    'background-color': '#0F766E',

                                    'border-color': '#99F6E4',

                                    'border-width': 3,

                                    'width': 72,
                                    'height': 72,

                                    'label': 'data(label)',

                                    'color': '#E2E8F0',

                                    'font-size': 15,
                                    'font-weight': 700,

                                    'text-valign': 'bottom',

                                    'text-halign': 'center',

                                    'text-margin-y': 12,

                                    'text-wrap': 'wrap',

                                    'text-max-width': 190,

                                    'text-background-color': '#111C32',

                                    'text-background-opacity': 0.98,

                                    'text-background-padding': 6,

                                    'overlay-opacity': 0

                                }

                            },

                            { selector: 'node[actorType = "individu"]', style: { 'background-color': '#0F766E' } },

                            { selector: 'node[actorType = "kelompok"]', style: { 'background-color': '#2563EB', 'border-color': '#BFDBFE' } },

                            { selector: 'node[actorType = "organisasi"]', style: { 'background-color': '#0D9488', 'border-color': '#99F6E4' } },

                            {

                                selector: 'edge',

                                style: {

                                    'width': 3.5,
                                    'line-color': '#94A3B8',

                                    'target-arrow-color': '#64748B',

                                    'target-arrow-shape': 'triangle',

                                    'arrow-scale': 1.15,

                                    'curve-style': 'bezier',

                                    'line-cap': 'round',

                                    'opacity': 1,

                                    'label': 'data(label)',

                                    'font-size': 13,

                                    'font-weight': 700,

                                    'color': '#CBD5E1',

                                    'text-rotation': 'autorotate',

                                    'text-background-color': '#111C32',

                                    'text-background-opacity': 0.98,

                                    'text-background-padding': 6,

                                    'z-index': 10

                                }

                            },

                            { selector: 'edge[label = "kolaborasi"]', style: { 'line-color': '#0F766E', 'target-arrow-color': '#0F766E' } },

                            { selector: 'edge[label = "koordinasi"]', style: { 'line-color': '#2563EB', 'target-arrow-color': '#2563EB' } },

                            { selector: 'edge[label = "dukungan"]', style: { 'line-color': '#16A34A', 'target-arrow-color': '#16A34A' } },

                            { selector: 'edge[label = "komunikasi"]', style: { 'line-color': '#D97706', 'target-arrow-color': '#D97706' } },

                            { selector: 'edge[label = "konflik"]', style: { 'line-color': '#DC2626', 'target-arrow-color': '#DC2626' } },
                            { selector: 'edge[status = "konflik"]', style: { 'line-color': '#EF4444', 'target-arrow-color': '#EF4444', 'line-style': 'dashed', 'width': 4.5 } },
                            { selector: 'edge[status = "tegang"]', style: { 'line-color': '#F97316', 'target-arrow-color': '#F97316', 'line-style': 'dashed', 'width': 4 } },
                            { selector: 'edge[status = "netral"]', style: { 'line-color': '#94A3B8', 'target-arrow-color': '#94A3B8', 'line-style': 'solid' } },
                            { selector: 'edge[status = "membaik"]', style: { 'line-color': '#2DD4BF', 'target-arrow-color': '#2DD4BF', 'line-style': 'solid', 'width': 4 } },
                            { selector: 'edge[status = "kolaboratif"]', style: { 'line-color': '#22C55E', 'target-arrow-color': '#22C55E', 'line-style': 'solid', 'width': 4.5 } },
                            { selector: 'edge[status = "harmonis"]', style: { 'line-color': '#A3E635', 'target-arrow-color': '#A3E635', 'line-style': 'solid', 'width': 5 } },

                            { selector: ':selected', style: { 'overlay-color': '#14B8A6', 'overlay-opacity': 0.12 } }

                        ],

                        layout: {

                            name: 'cose',

                            animate: true,

                            animationDuration: 650,

                            animationEasing: 'ease-out',

                            randomize: true,

                            nodeRepulsion: 65000,

                            idealEdgeLength: 250,

                            edgeElasticity: 100,

                            nestingFactor: 1.2,

                            gravity: 0.12,

                            componentSpacing: 260,

                            padding: 35,

                            fit: true

                        }

                    });



                    graphStatus.textContent = `${nodes.length} aktor · ${edges.length} hubungan`;

                    graphSummary.textContent = edges.length

                        ? `Menampilkan ${nodes.length} aktor dan ${edges.length} hubungan sosial dari database.`

                        : `Ada ${nodes.length} aktor, tetapi belum ada hubungan yang dapat divisualisasikan.`;



                    if (edges.length !== rawEdges.length) {

                        console.warn('Sebagian relasi tidak ditampilkan karena source/target tidak cocok dengan ID node.', {

                            received: rawEdges.length,

                            rendered: edges.length,

                            rawEdges

                        });

                    }



                    socialGraph.on('layoutstop', () => socialGraph.fit(undefined, 55));

                    socialGraph.on('tap', 'node', event => {

                        const node = event.target;

                        graphSummary.textContent = `${node.data('label')} · ${node.data('actorType')}`;

                    });

                    socialGraph.on('tap', 'edge', event => {

                        const edge = event.target;

                        const statusText = {
                            konflik: 'Konflik', tegang: 'Tegang', netral: 'Netral',
                            membaik: 'Membaik', kolaboratif: 'Kolaboratif', harmonis: 'Harmonis'
                        }[edge.data('status')] ?? edge.data('status');
                        graphSummary.textContent = `${edge.source().data('label')} → ${edge.target().data('label')} · ${edge.data('label')} · Kondisi: ${statusText}`;

                    });

                })

                .catch(error => {

                    console.error('Social Network Graph:', error);

                    showGraphError(`Visualisasi gagal dimuat: ${error.message}`);

                });

            }



            fitButton?.addEventListener('click', () => {

                if (socialGraph) socialGraph.fit(undefined, 55);

            });



            window.addEventListener('resize', () => {

                if (socialGraph) {

                    socialGraph.resize();

                    socialGraph.fit(undefined, 55);

                }

            });



            // Analisis temporal

            const temporalForm = document.getElementById('temporal-form');

            const temporalResult = document.getElementById('temporal-result');



            const createMetric = (label, value, description = '') => {

                const card = document.createElement('article');

                card.className = 'sd-temporal-metric';

                const caption = document.createElement('span');

                caption.className = 'sd-temporal-metric-label';

                caption.textContent = label;

                const number = document.createElement('strong');

                number.className = 'sd-temporal-metric-value';

                number.textContent = value ?? 0;

                card.append(caption, number);

                if (description) {

                    const note = document.createElement('small');

                    note.textContent = description;

                    card.append(note);

                }

                return card;

            };



            const createAnalysisList = (titleText, items, formatter, emptyText) => {

                const section = document.createElement('section');

                section.className = 'sd-temporal-list-section';

                const heading = document.createElement('h3');

                heading.textContent = titleText;

                section.append(heading);

                const list = document.createElement('ul');

                list.className = 'sd-temporal-list';

                if (Array.isArray(items) && items.length) {

                    items.forEach(item => {

                        const li = document.createElement('li');

                        li.textContent = formatter(item);

                        list.append(li);

                    });

                } else {

                    const li = document.createElement('li');

                    li.className = 'sd-temporal-empty';

                    li.textContent = emptyText;

                    list.append(li);

                }

                section.append(list);

                return section;

            };



            temporalForm?.addEventListener('submit', event => {

                event.preventDefault();



                const startDate = temporalForm.elements.start_date.value;

                const endDate = temporalForm.elements.end_date.value;



                if (startDate && endDate && startDate > endDate) {

                    temporalResult.textContent = '';

                    const title = document.createElement('strong');

                    title.textContent = 'Tanggal tidak valid';

                    const message = document.createElement('p');

                    message.textContent = 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.';

                    temporalResult.append(title, message);

                    return;

                }



                const params = new URLSearchParams(new FormData(temporalForm));

                const submitButton = temporalForm.querySelector('button[type="submit"]');

                submitButton.disabled = true;

                submitButton.textContent = 'Menganalisis...';

                temporalResult.textContent = 'Analisis sedang diproses. Mohon tunggu...';



                fetch(@json(route('social-dynamics.temporal-analysis')) + '?' + params.toString(), {

                    headers: { 'Accept': 'application/json' }

                })

                .then(response => {

                    if (!response.ok) throw new Error(`Analisis gagal (HTTP ${response.status}).`);

                    return response.json();

                })

                .then(data => {

                    const periodStart = data.period?.start ?? startDate;

                    const periodEnd = data.period?.end ?? endDate;

                    temporalResult.textContent = '';



                    const title = document.createElement('strong');

                    title.className = 'sd-temporal-result-title';

                    title.textContent = 'Hasil Analisis Struktur Sosial';

                    const period = document.createElement('p');

                    period.className = 'sd-temporal-period';

                    period.textContent = `Periode: ${periodStart} sampai ${periodEnd}`;

                    temporalResult.append(title, period);



                    const metrics = document.createElement('div');

                    metrics.className = 'sd-temporal-metrics-grid';

                    metrics.append(

                        createMetric('Hubungan Aktif di Awal', data.active_at_start),

                        createMetric('Hubungan Aktif di Akhir', data.active_at_end ?? data.total_relationships),

                        createMetric('Hubungan Baru', data.new_relationships),

                        createMetric('Hubungan Berakhir', data.ended_relationships),

                        createMetric('Aktor Baru', data.new_actors),

                        createMetric('Total Aktor di Akhir Periode', data.total_actors),

                        createMetric('Perubahan Bersih Hubungan', data.net_change, 'Hubungan akhir dikurangi hubungan awal')

                    );

                    temporalResult.append(metrics);



                    const breakdown = document.createElement('div');

                    breakdown.className = 'sd-temporal-breakdown';

                    breakdown.append(

                        createAnalysisList(

                            'Kategori Hubungan Aktif',

                            data.relationship_type_summary,

                            item => `${String(item.relationship_type ?? 'Lainnya').replaceAll('\_', ' ')}: ${item.total ?? 0} hubungan`,

                            'Belum ada hubungan aktif pada akhir periode.'

                        ),

                        createAnalysisList(

                            'Aktor dengan Hubungan Terbanyak',

                            data.most_connected_actors,

                            item => `${item.name} — ${item.active_relationships} hubungan aktif (${item.actor_type ?? 'aktor'})`,

                            'Belum ada aktor yang memiliki hubungan aktif.'

                        ),

                        createAnalysisList(

                            'Hubungan Baru Selama Periode',

                            data.new_relationship_details,

                            item => `${item.source_actor?.name ?? 'Aktor tidak ditemukan'} → ${item.target_actor?.name ?? 'Aktor tidak ditemukan'} · ${item.relationship_type ?? '-'}`,

                            'Tidak ada hubungan baru pada periode ini.'

                        ),

                        createAnalysisList(

                            'Hubungan yang Berakhir',

                            data.ended_relationship_details,

                            item => `${item.source_actor?.name ?? 'Aktor tidak ditemukan'} → ${item.target_actor?.name ?? 'Aktor tidak ditemukan'} · ${item.relationship_type ?? '-'}`,

                            'Tidak ada hubungan yang berakhir pada periode ini.'

                        )

                    );

                    temporalResult.append(breakdown);

                    const stageResult = document.getElementById('activity-stage-result');
                    if (stageResult) {
                        stageResult.replaceChildren();
                        const heading = document.createElement('div');
                        heading.className = 'sd-stage-heading';
                        const headingTitle = document.createElement('h3');
                        headingTitle.textContent = 'Kategorisasi Tahapan Aktivitas Sosial';
                        const headingText = document.createElement('p');
                        headingText.textContent = 'Klasifikasi operasional berdasarkan keterlibatan aktor dan relasi aktif yang tercatat.';
                        heading.append(headingTitle, headingText);
                        stageResult.append(heading);

                        const metadata = {
                            initiation: ['Initiation', 'Aktivitas tercatat dengan 0–1 aktor.', 'sd-stage-initiation'],
                            development: ['Development', 'Aktivitas melibatkan minimal dua aktor, tetapi indikator konsolidasi belum terpenuhi.', 'sd-stage-development'],
                            consolidation: ['Consolidation', 'Aktivitas melibatkan beberapa aktor dengan minimal dua relasi aktif di antara mereka.', 'sd-stage-consolidation']
                        };
                        const cards = document.createElement('div');
                        cards.className = 'sd-stage-grid';
                        (data.activity_stage_summary ?? []).forEach(item => {
                            const meta = metadata[item.stage] ?? metadata.initiation;
                            const card = document.createElement('article');
                            card.className = `sd-stage-card ${meta[2]}`;
                            const title = document.createElement('h4');
                            title.textContent = meta[0];
                            const count = document.createElement('strong');
                            count.textContent = item.total ?? 0;
                            const description = document.createElement('p');
                            description.textContent = meta[1];
                            card.append(title, count, description);
                            cards.append(card);
                        });
                        stageResult.append(cards);

                        const detailsTitle = document.createElement('h4');
                        detailsTitle.className = 'sd-stage-detail-title';
                        detailsTitle.textContent = 'Rincian Kategorisasi Aktivitas';
                        stageResult.append(detailsTitle);
                        const detailsList = document.createElement('div');
                        detailsList.className = 'sd-stage-detail-list';
                        const details = data.activity_stage_details ?? [];
                        if (details.length) {
                            details.forEach(item => {
                                const row = document.createElement('article');
                                row.className = 'sd-stage-detail';
                                const content = document.createElement('div');
                                const eventTitle = document.createElement('strong');
                                eventTitle.textContent = item.title ?? 'Aktivitas tanpa judul';
                                const info = document.createElement('p');
                                info.textContent = `${item.occurred_at ?? '-'} · ${item.actor_count ?? 0} aktor · ${item.active_relationships ?? 0} relasi aktif`;
                                const reason = document.createElement('small');
                                reason.textContent = item.reason ?? '';
                                content.append(eventTitle, info, reason);
                                const badge = document.createElement('span');
                                badge.className = `sd-stage-badge ${metadata[item.stage]?.[2] ?? ''}`;
                                badge.textContent = item.stage_label ?? 'Belum dikategorikan';
                                row.append(content, badge);
                                detailsList.append(row);
                            });
                        } else {
                            const empty = document.createElement('p');
                            empty.className = 'sd-stage-empty';
                            empty.textContent = 'Belum ada event terverifikasi pada periode ini.';
                            detailsList.append(empty);
                        }
                        stageResult.append(detailsList);
                        const note = document.createElement('p');
                        note.className = 'sd-stage-note';
                        note.textContent = 'Catatan: kategori ini merupakan indikator berdasarkan data event dan relasi yang tersedia, bukan bukti hubungan sebab-akibat.';
                        stageResult.append(note);
                    }
                })

                .catch(error => {

                    temporalResult.textContent = '';

                    const title = document.createElement('strong');

                    title.textContent = 'Analisis tidak berhasil';

                    const message = document.createElement('p');

                    message.textContent = error.message;

                    temporalResult.append(title, message);

                })

                .finally(() => {

                    submitButton.disabled = false;

                    submitButton.textContent = 'Analisis Periode';

                });

            });

        });

    </script>



    <style>

        :root {

            --sd-primary: #0F766E;

            --sd-primary-dark: #115E59;

            --sd-accent: #14B8A6;

            --sd-bg: #F1F5F9;

            --sd-surface: #FFFFFF;

            --sd-text: #1E293B;

            --sd-muted: #64748B;

            --sd-border: #E2E8F0;

        }



        .sd-header { display:flex; align-items:center; justify-content:space-between; gap:16px; }

        /\* Header halaman: tingkatkan kontras teks di atas background navy \*/

        .sd-header-title {

            color: #FFFFFF !important;

            font-size: 1.45rem;

            font-weight: 800;

            line-height: 1.35;

            letter-spacing: -0.02em;

            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.18);

        }

        .sd-header-subtitle {

            color: #CBD5E1 !important;

            font-size: .92rem;

            font-weight: 500;

            line-height: 1.5;

            margin-top: 5px;

        }

        .sd-header-tag { display:inline-flex; align-items:center; border:1px solid #99F6E4; border-radius:999px; background:#F0FDFA; color:var(--sd-primary-dark); padding:7px 12px; font-size:.72rem; font-weight:700; white-space:nowrap; }



        .social-dynamics-page { min-height:100vh; background:var(--sd-bg); color:var(--sd-text); padding:30px 0 48px; }

        .sd-container { width:min(100% - 32px, 1240px); margin:0 auto; display:flex; flex-direction:column; gap:22px; }

        .sd-page-intro { display:flex; justify-content:space-between; align-items:center; gap:20px; padding:8px 2px 4px; }

        .sd-eyebrow { display:block; color:var(--sd-primary); font-size:.68rem; font-weight:800; letter-spacing:.12em; margin-bottom:7px; }

        .sd-page-intro h1 { color:var(--sd-text); font-size:clamp(1.45rem, 3vw, 1.9rem); font-weight:800; letter-spacing:-.03em; line-height:1.2; }

        .sd-page-intro p { max-width:720px; margin-top:8px; color:var(--sd-muted); font-size:.9rem; line-height:1.65; }

        .sd-intro-mark { display:grid; place-items:center; width:58px; height:58px; flex:0 0 58px; border-radius:18px; background:#CCFBF1; color:var(--sd-primary); font-size:2rem; }



        .sd-stats-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }

        .sd-stat-card { min-width:0; padding:20px; border:1px solid var(--sd-border); border-radius:15px; background:var(--sd-surface); box-shadow:0 3px 12px rgba(15,23,42,.035); transition:transform .18s ease,box-shadow .18s ease; }

        .sd-stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(15,23,42,.07); }

        .sd-stat-top { display:flex; align-items:center; justify-content:space-between; gap:10px; }

        .sd-stat-label { color:var(--sd-muted); font-size:.8rem; font-weight:600; }

        .sd-stat-icon { display:grid; place-items:center; width:35px; height:35px; border-radius:11px; background:#CCFBF1; color:var(--sd-primary); font-size:1.15rem; }

        .sd-stat-value { margin-top:13px; color:var(--sd-primary); font-size:2rem; font-weight:800; line-height:1; }

        .sd-stat-card p { margin-top:9px; color:#94A3B8; font-size:.72rem; line-height:1.5; }



        .sd-card { min-width:0; padding:24px; border:1px solid var(--sd-border); border-radius:16px; background:var(--sd-surface); box-shadow:0 3px 12px rgba(15,23,42,.035); }

        .sd-section-heading { display:flex; align-items:center; gap:13px; margin-bottom:21px; }

        .sd-section-heading > div:last-child { min-width:0; }

        .sd-section-heading h2 { color:var(--sd-text); font-size:1.02rem; font-weight:750; line-height:1.4; }

        .sd-section-heading p { margin-top:4px; color:var(--sd-muted); font-size:.79rem; line-height:1.55; }

        .sd-section-icon { display:grid; place-items:center; width:40px; height:40px; flex:0 0 40px; border-radius:12px; background:#CCFBF1; color:var(--sd-primary); font-size:1.35rem; }

        .sd-section-heading-between { justify-content:space-between; }

        .sd-section-heading-between > div:first-child { margin-bottom:0; }

        .sd-count-pill { display:inline-flex; align-items:center; padding:6px 10px; border-radius:999px; background:#F0FDFA; color:var(--sd-primary-dark); font-size:.7rem; font-weight:700; white-space:nowrap; }



        .sd-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px 20px; }

        .sd-field { display:flex; flex-direction:column; min-width:0; }

        .sd-field-full { grid-column:1/-1; }

        .sd-field label { display:block; margin-bottom:7px; color:#334155; font-size:.78rem; font-weight:650; }

        .sd-field label span { color:#DC2626; }

        .sd-field input,.sd-field select,.sd-field textarea { display:block; width:100%; min-height:43px; border:1px solid #CBD5E1; border-radius:9px; background:#FFFFFF; color:var(--sd-text); padding:10px 12px; font:inherit; font-size:.82rem; outline:none; transition:border-color .15s ease,box-shadow .15s ease; }

        .sd-field textarea { min-height:90px; resize:vertical; }

        .sd-field input::placeholder,.sd-field textarea::placeholder { color:#94A3B8; opacity:1; }

        .sd-field input:focus,.sd-field select:focus,.sd-field textarea:focus { border-color:var(--sd-primary); box-shadow:0 0 0 3px rgba(15,118,110,.12); }

        .sd-field-error { margin-top:5px; color:#B91C1C; font-size:.72rem; }

        .sd-form-actions { display:flex; justify-content:flex-end; margin-top:20px; }

        .sd-button { display:inline-flex; justify-content:center; align-items:center; gap:7px; min-height:41px; padding:9px 16px; border:1px solid transparent; border-radius:9px; font-size:.78rem; font-weight:700; cursor:pointer; transition:*background* .15s ease,border-color .15s ease,transform .15s ease; }

        .sd-button:hover { transform:translateY(-1px); }

        .sd-button:disabled { opacity:.65; cursor:wait; transform:none; }

        .sd-button-primary { background:var(--sd-primary); border-color:var(--sd-primary); color:#FFFFFF; }

        .sd-button-primary:hover { background:var(--sd-primary-dark); border-color:var(--sd-primary-dark); }

        .sd-button-outline { background:#FFFFFF; border-color:#CBD5E1; color:#334155; }

        .sd-button-outline:hover { background:#F0FDFA; border-color:#5EEAD4; color:var(--sd-primary-dark); }



        .sd-table-wrap { width:100%; overflow-x:auto; border:1px solid var(--sd-border); border-radius:11px; }

        .sd-table { width:100%; min-width:680px; border-collapse:separate; border-spacing:0; text-align:left; font-size:.78rem; }

        .sd-table thead th { padding:13px 15px; background:#F1F5F9; color:#475569; font-size:.7rem; font-weight:750; white-space:nowrap; border-bottom:1px solid var(--sd-border); }

        .sd-table tbody td { padding:13px 15px; color:#475569; vertical-align:middle; border-bottom:1px solid #EEF2F7; line-height:1.5; }

        .sd-table tbody tr:last-child td { border-bottom:0; }

        .sd-table tbody tr:hover td { background:#F8FAFC; }

        .sd-table-primary { color:var(--sd-text)!important; font-weight:650; }

        .sd-text-center { text-align:center!important; }

        .sd-type-pill,.sd-number-pill,.sd-relation-pill { display:inline-flex; align-items:center; justify-content:center; border-radius:999px; padding:5px 9px; font-size:.68rem; font-weight:700; white-space:nowrap; }

        .sd-type-pill { background:#F1F5F9; color:#475569; }

        .sd-number-pill { min-width:27px; background:#CCFBF1; color:var(--sd-primary-dark); }

        .sd-relation-pill { background:#CCFBF1; color:var(--sd-primary-dark); }

        .sd-relation-koordinasi { background:#DBEAFE; color:#1D4ED8; }

        .sd-relation-dukungan { background:#DCFCE7; color:#166534; }

        .sd-relation-komunikasi { background:#FEF3C7; color:#92400E; }

        .sd-relation-konflik { background:#FEE2E2; color:#991B1B; }

        .sd-empty-cell { padding:30px!important; text-align:center; color:#94A3B8!important; }

        .sd-pagination { margin-top:17px; }

        .sd-pagination nav { display:flex; justify-content:space-between; align-items:center; gap:12px; }



        .sd-graph-heading { align-items:center; }

        .sd-graph-legend { display:flex; flex-wrap:wrap; gap:12px 20px; padding:11px 13px; margin:-4px 0 14px; border:1px solid var(--sd-border); border-radius:10px; background:#F8FAFC; }

        .sd-graph-legend span { display:inline-flex; align-items:center; gap:7px; color:#475569; font-size:.7rem; font-weight:600; }

        .sd-legend-dot { display:inline-block; width:10px; height:10px; border-radius:50%; }

        .sd-dot-individu { background:#0F766E; }

        .sd-dot-kelompok { background:#2563EB; }

        .sd-dot-organisasi { background:#0D9488; }

        .sd-legend-line { display:inline-block; width:20px; height:3px; border-radius:3px; background:#64748B; }

        .sd-graph-canvas { position:relative; width:100%; height:620px; min-height:520px; overflow:hidden; border:1px solid #DCE5EE; border-radius:12px; background-color:#F8FAFC; background-image:radial-gradient(#DCE5EE 1px,transparent 1px); background-size:20px 20px; }

        .sd-graph-loading,.sd-graph-message { display:flex; align-items:center; justify-content:center; width:100%; height:100%; min-height:400px; padding:25px; color:#64748B; text-align:center; font-size:.82rem; }

        .sd-graph-error { color:#B91C1C; }

        .sd-graph-footer { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:12px; color:#94A3B8; font-size:.7rem; }

        .sd-graph-status { color:var(--sd-primary); font-weight:700; text-align:right; }



        .sd-temporal-form { align-items:end; }

        .sd-temporal-action .sd-button { width:100%; }

        .sd-label-spacer { visibility:hidden; }

        .sd-temporal-result { margin-top:20px; padding:19px; border:1px solid #CCFBF1; border-radius:12px; background:#F0FDFA; color:#115E59; font-size:.8rem; line-height:1.7; }

        .sd-temporal-result-title { display:block; margin-bottom:4px; color:#115E59; font-size:.95rem; }

        .sd-temporal-period { margin-bottom:15px; color:#0F766E; }

        .sd-temporal-metrics-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }

        .sd-temporal-metric { display:flex; flex-direction:column; gap:5px; min-width:0; padding:14px; border:1px solid #CCFBF1; border-radius:10px; background:#FFFFFF; }

        .sd-temporal-metric-label { color:#64748B; font-size:.7rem; font-weight:650; }

        .sd-temporal-metric-value { color:#0F766E; font-size:1.55rem; font-weight:800; line-height:1.2; overflow-wrap:anywhere; }

        .sd-temporal-metric small { color:#94A3B8; font-size:.65rem; line-height:1.4; }

        .sd-temporal-breakdown { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; margin-top:16px; }

        .sd-temporal-list-section { min-width:0; padding:15px; border:1px solid #E2E8F0; border-radius:10px; background:#FFFFFF; }

        .sd-temporal-list-section h3 { margin-bottom:9px; color:#334155; font-size:.8rem; font-weight:750; }

        .sd-temporal-list { display:flex; flex-direction:column; gap:7px; margin:0; padding:0; list-style:none; }

        .sd-temporal-list li { padding:8px 10px; border-radius:7px; background:#F8FAFC; color:#475569; font-size:.72rem; line-height:1.5; overflow-wrap:anywhere; }

        .sd-temporal-list li.sd-temporal-empty { color:#94A3B8; font-style:italic; }



        /* Status hubungan, pengelolaan, dan timeline */
        .sd-stat-icon-danger { background: rgba(239,68,68,.14); color: #FCA5A5; }
        .sd-stat-value-danger { color: #F87171 !important; }
        .sd-status-pill { display:inline-flex; align-items:center; justify-content:center; padding:6px 10px; border-radius:999px; font-size:.68rem; font-weight:800; white-space:nowrap; border:1px solid transparent; }
        .sd-status-konflik { color:#FCA5A5; background:rgba(239,68,68,.15); border-color:rgba(248,113,113,.25); }
        .sd-status-tegang { color:#FDBA74; background:rgba(249,115,22,.15); border-color:rgba(251,146,60,.25); }
        .sd-status-netral { color:#CBD5E1; background:rgba(148,163,184,.15); border-color:rgba(148,163,184,.25); }
        .sd-status-membaik { color:#99F6E4; background:rgba(45,212,191,.14); border-color:rgba(45,212,191,.25); }
        .sd-status-kolaboratif { color:#86EFAC; background:rgba(34,197,94,.14); border-color:rgba(74,222,128,.25); }
        .sd-status-harmonis { color:#BEF264; background:rgba(163,230,53,.14); border-color:rgba(163,230,53,.25); }
        .sd-relationship-management { min-width:280px; }
        .sd-status-form { display:grid; grid-template-columns:minmax(115px,1fr); gap:7px; min-width:190px; }
        .sd-status-form select, .sd-status-form input { width:100%; min-height:35px; border:1px solid #3A506C; border-radius:7px; padding:7px 9px; background:#0B1428; color:#E5EDF8; font:inherit; font-size:.7rem; }
        .sd-button-small { min-height:32px; padding:6px 10px; font-size:.68rem; }
        .sd-history-details { margin-top:9px; }
        .sd-history-details summary { color:#5EEAD4; font-size:.7rem; font-weight:700; cursor:pointer; }
        .sd-history-timeline { display:grid; gap:10px; margin-top:10px; padding:10px; border:1px solid #293750; border-radius:9px; background:#0B1428; }
        .sd-history-item { display:flex; gap:9px; position:relative; }
        .sd-history-marker { width:9px; height:9px; flex:0 0 9px; margin-top:5px; border-radius:50%; background:#2DD4BF; box-shadow:0 0 0 3px rgba(45,212,191,.12); }
        .sd-history-content { display:grid; gap:3px; min-width:0; }
        .sd-history-content strong { color:#E2EAF5; font-size:.72rem; }
        .sd-history-content small { color:#8294AE; font-size:.63rem; }
        .sd-history-content p { color:#B9C7D9; font-size:.68rem; overflow-wrap:anywhere; }
        .sd-history-note { padding:7px 9px; border-radius:6px; background:#1A2941; }
        .sd-history-empty { color:#8294AE; font-size:.68rem; }
        .sd-legend-status { display:inline-block; width:20px; height:3px; border-radius:3px; }
        .sd-legend-conflict { background:#EF4444; }
        .sd-legend-neutral { background:#94A3B8; }
        .sd-legend-positive { background:#22C55E; }
        .sd-sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        @media (max-width: 640px) { .sd-relationship-management { min-width:240px; } }

        .sd-alert { display:flex; align-items:flex-start; gap:11px; padding:14px 16px; border:1px solid; border-radius:11px; font-size:.82rem; line-height:1.6; }

        .sd-alert-success { border-color:#BBF7D0; background:#F0FDF4; color:#166534; }

        .sd-alert-error { border-color:#FECACA; background:#FEF2F2; color:#991B1B; }

        .sd-alert-icon { display:grid; place-items:center; width:22px; height:22px; flex:0 0 22px; border-radius:50%; background:#DCFCE7; font-weight:800; }

        .sd-alert ul { margin:6px 0 0 18px; list-style:disc; }



        .sd-stage-result { margin-top:18px; padding:19px; border:1px solid #CFFAFE; border-radius:12px; background:#F8FAFC; color:#1E293B; }
        .sd-stage-result h3 { color:#0F766E; font-size:.95rem; font-weight:800; }
        .sd-stage-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-top:15px; }
        .sd-stage-card { display:flex; flex-direction:column; gap:8px; padding:15px; border:1px solid #E2E8F0; border-radius:10px; background:#FFFFFF; }
        .sd-stage-card h4 { font-size:.8rem; font-weight:800; }
        .sd-stage-card strong { color:#0F766E; font-size:1.8rem; }
        .sd-stage-detail-list { display:grid; gap:8px; margin-top:14px; }
        .sd-stage-detail { padding:11px; border-radius:8px; background:#FFFFFF; color:#475569; font-size:.72rem; }
        .sd-stage-note { margin-top:12px; padding:10px; border-radius:8px; background:#EFF6FF; color:#1E40AF; font-size:.68rem; }
        @media (max-width: 900px) { .sd-stage-grid { grid-template-columns:1fr; } }

        @media (max-width: 900px) {

            .sd-stats-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }

            .sd-graph-canvas { height:540px; min-height:460px; }

        }

        /* Date inputs: gunakan native dark controls agar teks dan ikon kalender terlihat */
        .social-dynamics-page input[type="date"],
        .sd-page input[type="date"] {
            color: #F8FAFC !important;
            color-scheme: dark;
            background-color: #0B1428 !important;
        }

        .social-dynamics-page input[type="date"]::-webkit-datetime-edit,
        .sd-page input[type="date"]::-webkit-datetime-edit {
            color: #F8FAFC !important;
        }

        .social-dynamics-page input[type="date"]::-webkit-calendar-picker-indicator,
        .sd-page input[type="date"]::-webkit-calendar-picker-indicator {
            filter: brightness(0) invert(1) !important;
            opacity: 1 !important;
            cursor: pointer;
        }

        /* Paksa ikon kalender Chrome/Edge menjadi putih pada tema gelap. */
        .social-dynamics-page input[type="date"]::-webkit-calendar-picker-indicator,
        .sd-page input[type="date"]::-webkit-calendar-picker-indicator {
            -webkit-appearance: none;
            appearance: none;
            background-color: transparent !important;
            filter: brightness(0) saturate(100%) invert(100%) !important;
            opacity: 1 !important;
            cursor: pointer;
        }

        @media (max-width: 640px) {

            .social-dynamics-page { padding:20px 0 35px; }

            .sd-container { width:min(100% - 22px,1240px); gap:15px; }

            .sd-card { padding:17px; border-radius:13px; }

            .sd-stats-grid { grid-template-columns:1fr 1fr; gap:10px; }

            .sd-stat-card { padding:14px; }

            .sd-stat-value { font-size:1.65rem; }

            .sd-form-grid { grid-template-columns:1fr; gap:14px; }

            .sd-field-full { grid-column:auto; }

            .sd-page-intro { align-items:flex-start; }

            .sd-intro-mark { width:45px; height:45px; flex-basis:45px; border-radius:13px; font-size:1.5rem; }

            .sd-section-heading-between { align-items:flex-start; }

            .sd-graph-heading { flex-direction:column; align-items:stretch; }

            .sd-graph-heading > .sd-button { align-self:flex-start; }

            .sd-graph-canvas { height:480px; min-height:420px; }

            .sd-graph-footer { align-items:flex-start; flex-direction:column; }

            .sd-temporal-metrics-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }

            .sd-temporal-breakdown { grid-template-columns:1fr; }

            .sd-graph-status { text-align:left; }

            .sd-form-actions { justify-content:stretch; }

            .sd-form-actions .sd-button { width:100%; }

            .sd-label-spacer { display:none; }

        }


        /* ================================================
           SIGUPM SHARED THEME — NAVY / TEAL
           Visual alignment with the other SIGUPM dashboards
        ================================================ */
        .social-dynamics-page {
            --sd-primary: #14B8A6;
            --sd-primary-dark: #0F766E;
            --sd-accent: #2DD4BF;
            --sd-bg: #070D1E;
            --sd-surface: #111C32;
            --sd-text: #E5EDF8;
            --sd-muted: #9AAAC2;
            --sd-border: #293750;
            background: var(--sd-bg) !important;
            color: var(--sd-text) !important;
        }

        .sd-header {
            background: #0B1428 !important;
            border: 1px solid #263650 !important;
            border-radius: 16px !important;
            padding: 20px 24px !important;
            box-shadow: 0 8px 24px rgba(0,0,0,.18) !important;
        }
        .sd-header-title { color: #F8FAFC !important; }
        .sd-header-subtitle { color: #A8B8CE !important; }
        .sd-header-tag {
            background: rgba(20,184,166,.12) !important;
            border-color: rgba(45,212,191,.35) !important;
            color: #99F6E4 !important;
        }

        .sd-page-intro h1,
        .sd-section-heading h2,
        .sd-stage-result h3,
        .sd-stage-detail-title { color: #F1F5F9 !important; }
        .sd-page-intro p,
        .sd-section-heading p,
        .sd-stat-label,
        .sd-stat-card p,
        .sd-graph-footer { color: #9AAAC2 !important; }
        .sd-eyebrow { color: #5EEAD4 !important; }

        .sd-card,
        .sd-stat-card {
            background: #111C32 !important;
            border-color: #293750 !important;
            box-shadow: 0 5px 18px rgba(0,0,0,.16) !important;
        }
        .sd-stat-card:hover,
        .sd-card:hover { border-color: #36516D !important; }
        .sd-stat-icon,
        .sd-section-icon,
        .sd-intro-mark {
            background: rgba(20,184,166,.14) !important;
            color: #5EEAD4 !important;
        }
        .sd-stat-value { color: #5EEAD4 !important; }
        .sd-count-pill,
        .sd-number-pill,
        .sd-relation-pill {
            background: rgba(20,184,166,.15) !important;
            color: #99F6E4 !important;
        }

        .sd-field label { color: #D6E1EF !important; }
        .sd-field input,
        .sd-field select,
        .sd-field textarea {
            background: #0B1428 !important;
            border-color: #354761 !important;
            color: #E5EDF8 !important;
        }
        .sd-field input::placeholder,
        .sd-field textarea::placeholder { color: #8294AE !important; }
        .sd-field input:focus,
        .sd-field select:focus,
        .sd-field textarea:focus {
            border-color: #2DD4BF !important;
            box-shadow: 0 0 0 3px rgba(45,212,191,.13) !important;
        }
        .sd-button-primary {
            background: #0F766E !important;
            border-color: #14B8A6 !important;
            color: #F0FDFA !important;
        }
        .sd-button-primary:hover {
            background: #0D9488 !important;
            border-color: #2DD4BF !important;
        }
        .sd-button-outline {
            background: #17243B !important;
            border-color: #3A506C !important;
            color: #DCE7F5 !important;
        }
        .sd-button-outline:hover {
            background: rgba(20,184,166,.14) !important;
            border-color: #2DD4BF !important;
            color: #99F6E4 !important;
        }

        .sd-table-wrap { border-color: #293750 !important; }
        .sd-table thead th {
            background: #1B2A43 !important;
            color: #DCE7F5 !important;
            border-bottom-color: #354761 !important;
        }
        .sd-table tbody td {
            background: #111C32 !important;
            color: #B9C7D9 !important;
            border-bottom-color: #263650 !important;
        }
        .sd-table tbody tr:hover td { background: #1A2941 !important; }
        .sd-table-primary { color: #F1F5F9 !important; }
        .sd-type-pill { background: #24334C !important; color: #D5E1F0 !important; }
        .sd-relation-koordinasi { background: rgba(59,130,246,.17) !important; color: #93C5FD !important; }
        .sd-relation-dukungan { background: rgba(34,197,94,.15) !important; color: #86EFAC !important; }
        .sd-relation-komunikasi { background: rgba(245,158,11,.15) !important; color: #FCD34D !important; }
        .sd-relation-konflik { background: rgba(239,68,68,.15) !important; color: #FCA5A5 !important; }

        .sd-graph-legend {
            background: #0B1428 !important;
            border-color: #293750 !important;
        }
        .sd-graph-legend span { color: #C5D2E3 !important; }
        .sd-graph-canvas {
            background-color: #0B1428 !important;
            background-image: radial-gradient(#263650 1px, transparent 1px) !important;
            border-color: #293750 !important;
        }
        .sd-graph-loading,
        .sd-graph-message { color: #A8B8CE !important; }
        .sd-graph-error { color: #FCA5A5 !important; }
        .sd-graph-status { color: #5EEAD4 !important; }
        .sd-dot-individu { background: #14B8A6 !important; }
        .sd-dot-kelompok { background: #60A5FA !important; }
        .sd-dot-organisasi { background: #2DD4BF !important; }
        .sd-legend-line { background: #94A3B8 !important; }

        .sd-temporal-result {
            background: #0D2430 !important;
            border-color: rgba(45,212,191,.28) !important;
            color: #D5F5F0 !important;
        }
        .sd-temporal-result-title { color: #F0FDFA !important; }
        .sd-temporal-period { color: #99F6E4 !important; }
        .sd-temporal-metric {
            background: #111C32 !important;
            border-color: #2A4655 !important;
        }
        .sd-temporal-metric-label { color: #A8B8CE !important; }
        .sd-temporal-metric-value { color: #5EEAD4 !important; }
        .sd-temporal-metric small { color: #8294AE !important; }
        .sd-temporal-list-section {
            background: #0B1428 !important;
            border-color: #293750 !important;
        }
        .sd-temporal-list-section h3 { color: #E2EAF5 !important; }
        .sd-temporal-list li {
            background: #1A2941 !important;
            color: #C5D2E3 !important;
        }
        .sd-temporal-list li.sd-temporal-empty { color: #8294AE !important; }

        .sd-stage-result {
            background: #0D1B30 !important;
            border-color: #29465A !important;
            color: #DCE7F5 !important;
        }
        .sd-stage-result h3 { color: #5EEAD4 !important; }
        .sd-stage-result p { color: #A8B8CE !important; }
        .sd-stage-card {
            background: #111C32 !important;
            border-color: #293750 !important;
        }
        .sd-stage-card h4 { color: #DCE7F5 !important; }
        .sd-stage-card strong { color: #5EEAD4 !important; }
        .sd-stage-card p { color: #A8B8CE !important; }
        .sd-stage-detail {
            background: #1A2941 !important;
            color: #D2DDEC !important;
        }
        .sd-stage-detail strong { color: #F1F5F9 !important; }
        .sd-stage-detail p,
        .sd-stage-detail small { color: #A8B8CE !important; }
        .sd-stage-note {
            background: rgba(59,130,246,.12) !important;
            color: #BFDBFE !important;
        }
        .sd-stage-badge {
            background: rgba(20,184,166,.16) !important;
            color: #99F6E4 !important;
        }

        .sd-alert-success {
            background: rgba(34,197,94,.12) !important;
            border-color: rgba(74,222,128,.28) !important;
            color: #BBF7D0 !important;
        }
        .sd-alert-error {
            background: rgba(239,68,68,.12) !important;
            border-color: rgba(248,113,113,.3) !important;
            color: #FECACA !important;
        }
        .sd-alert-icon { background: rgba(34,197,94,.18) !important; color: #86EFAC !important; }

        /* Date inputs: gunakan native dark controls agar teks dan ikon kalender terlihat */
        .social-dynamics-page input[type="date"],
        .sd-page input[type="date"] {
            color: #F8FAFC !important;
            color-scheme: dark;
            background-color: #0B1428 !important;
        }

        .social-dynamics-page input[type="date"]::-webkit-datetime-edit,
        .sd-page input[type="date"]::-webkit-datetime-edit {
            color: #F8FAFC !important;
        }

        .social-dynamics-page input[type="date"]::-webkit-calendar-picker-indicator,
        .sd-page input[type="date"]::-webkit-calendar-picker-indicator {
            filter: brightness(0) invert(1) !important;
            opacity: 1 !important;
            cursor: pointer;
        }

        /* Paksa ikon kalender Chrome/Edge menjadi putih pada tema gelap. */
        .social-dynamics-page input[type="date"]::-webkit-calendar-picker-indicator,
        .sd-page input[type="date"]::-webkit-calendar-picker-indicator {
            -webkit-appearance: none;
            appearance: none;
            background-color: transparent !important;
            filter: brightness(0) saturate(100%) invert(100%) !important;
            opacity: 1 !important;
            cursor: pointer;
        }

        @media (max-width: 640px) {
            .sd-header { align-items: flex-start !important; flex-direction: column !important; }
        }


        /* Relationship Risk Monitoring */
        .sd-risk-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin: 20px 0 26px;
        }
        .sd-risk-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 18px;
            border: 1px solid var(--sd-border);
            border-radius: 13px;
            background: var(--sd-surface);
        }
        .sd-risk-card span {
            color: var(--sd-muted);
            font-size: .8rem;
            font-weight: 700;
        }
        .sd-risk-card strong {
            color: var(--sd-text);
            font-size: 2rem;
            font-weight: 800;
        }
        .sd-risk-card small {
            color: var(--sd-muted);
            font-size: .75rem;
        }
        .sd-risk-high { border-left: 4px solid #EF4444; }
        .sd-risk-high strong { color: #F87171; }
        .sd-risk-medium { border-left: 4px solid #F59E0B; }
        .sd-risk-medium strong { color: #FBBF24; }
        .sd-risk-total { border-left: 4px solid #14B8A6; }
        .sd-risk-total strong { color: #2DD4BF; }
        .sd-risk-list { display: grid; gap: 13px; }
        .sd-risk-list h3 {
            margin-bottom: 3px;
            color: var(--sd-text);
            font-size: .95rem;
            font-weight: 800;
        }
        .sd-risk-item {
            padding: 17px;
            border: 1px solid var(--sd-border);
            border-radius: 12px;
            background: #0D1B30;
        }
        .sd-risk-item-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .sd-risk-item-top strong {
            color: #F1F5F9;
            font-size: .88rem;
        }
        .sd-risk-item-top small {
            display: block;
            margin-top: 6px;
            color: var(--sd-muted);
            font-size: .75rem;
        }
        .sd-risk-badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 800;
            white-space: nowrap;
        }
        .sd-risk-badge-tinggi {
            background: rgba(239, 68, 68, .15);
            color: #FCA5A5;
        }
        .sd-risk-badge-sedang {
            background: rgba(245, 158, 11, .15);
            color: #FCD34D;
        }
        .sd-risk-item-description {
            margin-top: 15px;
            color: #CBD5E1;
            font-size: .8rem;
        }
        .sd-risk-item-description p {
            margin-top: 7px;
            color: var(--sd-muted);
            line-height: 1.6;
        }
        .sd-risk-item-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid var(--sd-border);
            color: var(--sd-muted);
            font-size: .72rem;
        }
        .sd-risk-item-footer a {
            color: #5EEAD4;
            font-weight: 700;
            text-decoration: none;
        }
        .sd-risk-item-footer a:hover { text-decoration: underline; }
        .sd-risk-empty {
            padding: 25px;
            border: 1px dashed var(--sd-border);
            border-radius: 12px;
            text-align: center;
        }
        .sd-risk-empty strong { color: #5EEAD4; }
        .sd-risk-empty p {
            margin-top: 7px;
            color: var(--sd-muted);
            font-size: .8rem;
        }
        .sd-risk-disclaimer {
            margin-top: 18px;
            color: var(--sd-muted);
            font-size: .72rem;
            line-height: 1.6;
        }

    
        /* Social Intelligence Overview - Phase 1 */
        .sd-intelligence-card { overflow: hidden; }
        .sd-intelligence-eyebrow { display:block; margin-bottom:7px; color:#5EEAD4; font-size:.68rem; font-weight:900; letter-spacing:.12em; }
        .sd-intelligence-live { display:inline-flex; align-items:center; border:1px solid rgba(45,212,191,.25); border-radius:999px; padding:7px 11px; color:#99F6E4; background:rgba(20,184,166,.1); font-size:.7rem; font-weight:800; white-space:nowrap; }
        .sd-intelligence-kpis { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:13px; margin:18px 0; }
        .sd-intelligence-kpi { display:flex; flex-direction:column; gap:7px; padding:17px; border:1px solid var(--sd-border); border-radius:13px; background:rgba(15,31,54,.72); }
        .sd-intelligence-kpi span { color:#AFC1D8; font-size:.76rem; font-weight:700; }
        .sd-intelligence-kpi strong { color:#5EEAD4; font-size:1.8rem; line-height:1.1; }
        .sd-intelligence-kpi small { color:#91A4BD; font-size:.68rem; }
        .sd-intelligence-kpi-warning strong { color:#FBBF24; }
        .sd-intelligence-grid { display:grid; grid-template-columns:1.1fr .9fr; gap:14px; }
        .sd-intelligence-panel { min-width:0; padding:17px; border:1px solid var(--sd-border); border-radius:12px; background:rgba(10,22,40,.55); }
        .sd-intelligence-panel h3 { margin:0 0 15px; color:#F1F5F9; font-size:.88rem; font-weight:800; }
        .sd-distribution-list { display:grid; gap:13px; }
        .sd-distribution-label { display:flex; justify-content:space-between; gap:12px; margin-bottom:6px; color:#C9D6E6; font-size:.73rem; }
        .sd-distribution-label strong { color:#F1F5F9; white-space:nowrap; }
        .sd-distribution-label small { color:#91A4BD; font-weight:500; }
        .sd-distribution-track { height:8px; overflow:hidden; border-radius:99px; background:#24364F; }
        .sd-distribution-fill { display:block; height:100%; min-width:0; border-radius:99px; background:#64748B; }
        .sd-distribution-konflik { background:#F87171; }
        .sd-distribution-tegang { background:#FBBF24; }
        .sd-distribution-netral { background:#94A3B8; }
        .sd-distribution-membaik { background:#38BDF8; }
        .sd-distribution-kolaboratif { background:#2DD4BF; }
        .sd-distribution-harmonis { background:#A3E635; }
        .sd-intelligence-insights { display:grid; gap:11px; margin:0; padding:0; list-style:none; }
        .sd-intelligence-insights li { position:relative; padding:11px 12px 11px 29px; border:1px solid rgba(148,163,184,.15); border-radius:9px; color:#C8D5E5; background:rgba(30,48,72,.55); font-size:.74rem; line-height:1.55; }
        .sd-intelligence-insights li:before { content:'•'; position:absolute; left:12px; top:8px; color:#5EEAD4; font-size:1.1rem; }
        .sd-intelligence-note { margin-top:14px; color:#8296B0; font-size:.67rem; line-height:1.6; }
        @media (max-width:760px) { .sd-intelligence-kpis { grid-template-columns:1fr; } .sd-intelligence-grid { grid-template-columns:1fr; } }



        /* Relationship Intelligence */
        .sd-ri-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin: 18px 0;
        }
        .sd-ri-metric {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 16px;
            border: 1px solid var(--sd-border);
            border-radius: 12px;
            background: var(--sd-surface);
        }
        .sd-ri-metric span { color: var(--sd-muted); font-size: .78rem; font-weight: 700; }
        .sd-ri-metric strong { color: var(--sd-text); font-size: 1.8rem; font-weight: 800; }
        .sd-ri-metric small { color: var(--sd-muted); font-size: .7rem; line-height: 1.5; }
        .sd-ri-improved { border-left: 4px solid #14B8A6; }
        .sd-ri-improved strong { color: #2DD4BF; }
        .sd-ri-deteriorated { border-left: 4px solid #EF4444; }
        .sd-ri-deteriorated strong { color: #F87171; }
        .sd-ri-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .sd-ri-explanation { color: var(--sd-muted); font-size: .8rem; line-height: 1.7; }
        .sd-ri-history { display: grid; gap: 11px; margin-top: 20px; }
        .sd-ri-history h3 { color: var(--sd-text); font-size: .95rem; font-weight: 800; }
        .sd-ri-history-item { padding: 15px; border: 1px solid var(--sd-border); border-radius: 12px; background: #0D1B30; }
        .sd-ri-history-main { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        .sd-ri-history-main strong { color: #F1F5F9; font-size: .82rem; }
        .sd-ri-history-main small, .sd-ri-byline { color: var(--sd-muted); font-size: .7rem; }
        .sd-ri-transition { display: flex; align-items: center; flex-wrap: wrap; gap: 9px; margin-top: 12px; color: #CBD5E1; font-size: .78rem; }
        .sd-ri-transition strong { color: #F8FAFC; }
        .sd-ri-direction { padding: 4px 8px; border-radius: 20px; font-size: .68rem; font-weight: 800; }
        .sd-ri-direction-membaik { color: #5EEAD4; background: rgba(20,184,166,.14); }
        .sd-ri-direction-memburuk { color: #FCA5A5; background: rgba(239,68,68,.14); }
        .sd-ri-direction-tetap { color: #CBD5E1; background: rgba(148,163,184,.14); }
        .sd-ri-history-item p { margin-top: 10px; color: var(--sd-muted); font-size: .75rem; line-height: 1.6; }
        .sd-ri-byline { display: block; margin-top: 8px; }
        @media (max-width: 760px) {
            .sd-ri-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .sd-ri-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 420px) { .sd-ri-summary { grid-template-columns: 1fr; } }


        /* Social Network Intelligence */
        .sd-sni-summary { margin-top: 18px; }
        .sd-sni-actor-row { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px solid var(--sd-border); }
        .sd-sni-actor-row:last-child { border-bottom:0; }
        .sd-sni-actor-info { display:flex; flex-direction:column; gap:5px; min-width:0; }
        .sd-sni-actor-info strong { color:var(--sd-text); font-size:.84rem; }
        .sd-sni-actor-info small { color:var(--sd-muted); font-size:.72rem; }
        .sd-sni-degree { flex-shrink:0; padding:6px 10px; border-radius:20px; background:rgba(20,184,166,.12); color:#5EEAD4; font-size:.72rem; font-weight:800; }
        @media(max-width:640px) { .sd-sni-actor-row { align-items:flex-start; flex-direction:column; } }


        /* Temporal Intelligence */
        .sd-ti-summary { margin-top:18px; }
        .sd-ti-chart-panel { margin-top:15px; padding:18px; }
        .sd-ti-chart-heading { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:14px; margin-bottom:18px; }
        .sd-ti-chart-heading h3, .sd-ti-findings h3 { color:var(--sd-text); font-size:.95rem; font-weight:800; }
        .sd-ti-chart-heading p { color:var(--sd-muted); font-size:.72rem; margin-top:5px; }
        .sd-ti-legend { display:flex; flex-wrap:wrap; gap:12px; color:var(--sd-muted); font-size:.68rem; }
        .sd-ti-legend span { display:flex; align-items:center; gap:6px; }
        .sd-ti-dot { width:8px; height:8px; display:inline-block; border-radius:50%; }
        .sd-ti-new { background:#2DD4BF; }
        .sd-ti-ended { background:#F87171; }
        .sd-ti-changes { background:#60A5FA; }
        .sd-ti-month-list { display:grid; gap:13px; }
        .sd-ti-month-row { display:grid; grid-template-columns:82px minmax(0,1fr) 28px; align-items:center; gap:12px; }
        .sd-ti-month-label { color:var(--sd-muted); font-size:.72rem; }
        .sd-ti-bars { display:flex; flex-direction:column; gap:3px; min-height:19px; }
        .sd-ti-bar { height:5px; min-width:0; border-radius:8px; transition:width .25s ease; }
        .sd-ti-month-total { color:var(--sd-text); text-align:right; font-size:.75rem; }
        .sd-ti-chart-footnote { margin-top:16px; color:var(--sd-muted); font-size:.68rem; line-height:1.6; }
        .sd-ti-findings { margin-top:14px; padding:18px; }
        .sd-ti-findings h3 { margin-bottom:12px; }
        @media(max-width:520px) { .sd-ti-month-row { grid-template-columns:65px minmax(0,1fr) 22px; gap:8px; } .sd-ti-legend { gap:8px; } }


        /* Premium visual analysis: conflict trend and community map */
        .sd-premium-analysis { overflow:hidden; }
        .sd-analysis-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin:18px 0; }
        .sd-analysis-kpi { min-width:0; padding:17px; border:1px solid var(--sd-border); border-radius:13px; background:linear-gradient(145deg,rgba(20,38,62,.96),rgba(12,27,46,.96)); display:flex; flex-direction:column; gap:7px; }
        .sd-analysis-kpi span { color:var(--sd-muted); font-size:.73rem; font-weight:750; }
        .sd-analysis-kpi strong { color:#F8FAFC; font-size:1.9rem; line-height:1.1; font-weight:850; }
        .sd-analysis-kpi small { color:#91A4BD; font-size:.67rem; line-height:1.45; }
        .sd-analysis-kpi.is-alert { border-left:3px solid #F87171; }
        .sd-analysis-kpi.is-alert strong { color:#F87171; }
        .sd-analysis-kpi.is-positive { border-left:3px solid #2DD4BF; }
        .sd-analysis-kpi.is-positive strong { color:#2DD4BF; }
        .sd-analysis-panel { min-width:0; padding:18px; border:1px solid var(--sd-border); border-radius:13px; background:rgba(9,24,42,.72); }
        .sd-analysis-panel-heading { display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:12px; }
        .sd-analysis-panel-heading h3,.sd-community-members-panel h3 { color:var(--sd-text); font-size:.94rem; font-weight:800; }
        .sd-analysis-panel-heading p { margin-top:5px; color:var(--sd-muted); font-size:.7rem; }
        .sd-analysis-legend { display:flex; flex-wrap:wrap; gap:13px; color:var(--sd-muted); font-size:.68rem; }
        .sd-analysis-legend span { display:flex; align-items:center; gap:7px; }
        .sd-analysis-legend i { display:inline-block; width:17px; height:3px; border-radius:9px; }
        .sd-legend-risk { background:#F87171; }.sd-legend-escalation { background:#FBBF24; }
        .sd-trend-chart-wrap { width:100%; overflow-x:auto; }
        .sd-trend-chart { display:block; width:100%; min-width:560px; height:auto; overflow:visible; }
        .sd-chart-gridline { stroke:rgba(148,163,184,.16); stroke-width:1; stroke-dasharray:4 6; }
        .sd-chart-line { fill:none; stroke-width:3.5; stroke-linecap:round; stroke-linejoin:round; }
        .sd-chart-line-risk { stroke:#F87171; }.sd-chart-line-escalation { stroke:#FBBF24; stroke-dasharray:7 5; }
        .sd-chart-point-risk { fill:#F87171; stroke:#351C2A; stroke-width:3; }.sd-chart-point-escalation { fill:#FBBF24; stroke:#3B2D17; stroke-width:2; }
        .sd-chart-month-label { fill:#91A4BD; font-size:12px; }
        .sd-trend-data-table { margin-top:12px; border:1px solid rgba(148,163,184,.14); border-radius:10px; overflow:hidden; }
        .sd-trend-data-head,.sd-trend-data-row { display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; padding:9px 12px; font-size:.7rem; }
        .sd-trend-data-head { color:#91A4BD; background:rgba(30,48,72,.65); font-weight:750; }
        .sd-trend-data-row { color:#C8D5E5; border-top:1px solid rgba(148,163,184,.1); }
        .sd-trend-data-row strong { color:#F8FAFC; font-variant-numeric:tabular-nums; }
        .sd-analysis-footnote { margin-top:13px; color:#8296B0; font-size:.67rem; line-height:1.6; }
        .sd-community-layout { display:grid; grid-template-columns:minmax(0,1.6fr) minmax(250px,.8fr); gap:14px; }
        .sd-community-map-block + .sd-community-map-block { margin-top:15px; padding-top:15px; border-top:1px solid rgba(148,163,184,.14); }
        .sd-community-map-title { display:flex; align-items:center; flex-wrap:wrap; gap:8px; color:#E2E8F0; font-size:.75rem; }
        .sd-community-map-title small { margin-left:auto; color:#91A4BD; font-size:.66rem; }
        .sd-community-color-dot { width:9px; height:9px; border-radius:50%; background:#2DD4BF; box-shadow:0 0 12px rgba(45,212,191,.5); }
        .sd-community-svg { display:block; width:100%; height:auto; min-height:190px; margin-top:4px; }
        .sd-community-edge { stroke:rgba(96,165,250,.62); stroke-width:2.5; }
        .sd-community-node { fill:#123C50; stroke:#2DD4BF; stroke-width:3; filter:drop-shadow(0 0 7px rgba(45,212,191,.25)); }
        .sd-community-node-label { fill:#D8E5F2; font-size:12px; font-weight:650; }
        .sd-community-member-group + .sd-community-member-group { margin-top:16px; padding-top:14px; border-top:1px solid rgba(148,163,184,.14); }
        .sd-community-member-heading { display:flex; justify-content:space-between; gap:8px; margin-bottom:10px; color:#E2E8F0; font-size:.75rem; }
        .sd-community-member-heading span { color:#5EEAD4; font-size:.67rem; }
        .sd-community-member { display:flex; align-items:center; gap:10px; padding:9px 0; border-bottom:1px solid rgba(148,163,184,.1); }
        .sd-community-member:last-child { border-bottom:0; }
        .sd-community-avatar { display:grid; place-items:center; width:31px; height:31px; flex:0 0 31px; border-radius:10px; color:#5EEAD4; background:rgba(20,184,166,.14); font-size:.8rem; font-weight:850; }
        .sd-community-member div { display:flex; flex-direction:column; gap:3px; min-width:0; }
        .sd-community-member strong { color:#E2E8F0; font-size:.73rem; overflow-wrap:anywhere; }
        .sd-community-member small,.sd-analysis-muted { color:#91A4BD; font-size:.66rem; }
        .sd-community-isolated-note { margin-top:14px; padding:12px; border:1px dashed rgba(251,191,36,.35); border-radius:10px; display:flex; flex-direction:column; gap:5px; }
        .sd-community-isolated-note strong { color:#FBBF24; font-size:.72rem; }.sd-community-isolated-note small { color:#91A4BD; font-size:.66rem; }
        .sd-community-empty { display:grid; place-items:center; min-height:190px; text-align:center; color:#CBD5E1; font-size:.8rem; }
        .sd-community-empty p { margin-top:6px; color:#91A4BD; font-size:.68rem; }
        @media(max-width:900px) { .sd-analysis-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }.sd-community-layout { grid-template-columns:1fr; } }
        @media(max-width:520px) { .sd-analysis-kpis { grid-template-columns:1fr 1fr; gap:8px; }.sd-analysis-kpi { padding:12px; }.sd-analysis-kpi strong { font-size:1.55rem; }.sd-analysis-panel { padding:12px; }.sd-trend-data-head,.sd-trend-data-row { padding:8px; font-size:.65rem; } }


        .sd-data-quality-card { margin-bottom:18px; }
        .sd-quality-status { margin-left:auto; padding:6px 10px; border-radius:999px; font-size:.67rem; font-weight:800; white-space:nowrap; }
        .sd-quality-status.is-clean { color:#5EEAD4; background:rgba(20,184,166,.13); border:1px solid rgba(45,212,191,.25); }
        .sd-quality-status.has-issues { color:#FBBF24; background:rgba(245,158,11,.12); border:1px solid rgba(251,191,36,.25); }
        .sd-quality-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:10px; }
        .sd-quality-metric { min-width:0; padding:13px; border:1px solid var(--sd-border); border-radius:11px; background:rgba(9,24,42,.68); display:flex; flex-direction:column; gap:6px; }
        .sd-quality-metric span { color:var(--sd-muted); font-size:.68rem; }
        .sd-quality-metric strong { color:var(--sd-text); font-size:1.55rem; line-height:1.1; font-variant-numeric:tabular-nums; }
        .sd-quality-metric small { color:var(--sd-muted); font-size:.62rem; line-height:1.5; }
        .sd-quality-findings { margin-top:12px; padding:12px 14px; border:1px solid rgba(148,163,184,.14); border-radius:10px; background:rgba(30,48,72,.35); color:#CBD5E1; font-size:.72rem; }
        .sd-quality-findings strong { color:#E2E8F0; }
        .sd-quality-findings ul { margin:7px 0 0 18px; list-style:disc; display:grid; gap:5px; }
        .sd-quality-clean-note { color:#5EEAD4; }
        @media(max-width:900px) { .sd-quality-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:520px) { .sd-quality-grid { grid-template-columns:1fr 1fr; gap:7px; }.sd-quality-metric { padding:10px; }.sd-quality-metric strong { font-size:1.3rem; } }

</style>

</x-app-layout>