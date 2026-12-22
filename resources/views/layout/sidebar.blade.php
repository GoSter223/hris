<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="logo" width="120" />
        </a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item {{ active_class(['/']) }}">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="link-icon" data-feather="box"></i>
                    <span class="link-title">Dashboard</span>
                </a>
            </li>

            {{-- Administrator-only menus --}}
            @if (Auth::check() && Auth::user()->role === 'administrator')
                <li class="nav-item nav-category">Web Apps</li>
                <li class="nav-item {{ active_class(['menu-access/*']) }}">
                    <a href="{{ url('/menu-access') }}" class="nav-link">
                        <i class="link-icon" data-feather="key"></i>
                        <span class="link-title">Manajemen Akses Menu</span>
                    </a>
                </li>
                <li class="nav-item {{ active_class(['unit_pelaksana/*', 'users/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#masterdata" role="button"
                        aria-expanded="{{ is_active_route(['unit_pelaksana/*', 'users/*']) }}"
                        aria-controls="masterdata">
                        <i class="link-icon" data-feather="mail"></i>
                        <span class="link-title">Master Data</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['unit_pelaksana/*', 'users/*']) }}" id="masterdata">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                <a href="{{ url('admin/master_data/unit_pelaksana') }}"
                                    class="nav-link {{ active_class(['unit_pelaksana/*']) }}">Unit Pelaksana</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/master_data/users') }}"
                                    class="nav-link {{ active_class(['users/*']) }}">Users</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::check() && (Auth::user()->role === 'sdm' || Auth::user()->role === 'administrator'))
                <li class="nav-item nav-category">HXMS</li>
                <li
                    class="nav-item {{ active_class(['personal-data', 'pengangkatan', 'pemberhentian', 'pos-management', 'data-master']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#hxmsKepegawaian" role="button"
                        aria-expanded="{{ is_active_route(['personal-data', 'pengangkatan', 'pemberhentian', 'pos-management', 'data-master']) }}"
                        aria-controls="hxmsKepegawaian">
                        <i class="link-icon" data-feather="users"></i>
                        <span class="link-title">Kepegawaian</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['personal-data', 'pengangkatan', 'pemberhentian', 'pos-management', 'data-master']) }}"
                        id="hxmsKepegawaian">
                        <ul class="nav sub-menu">
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('personal-data', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['personal-data*']) }}"><a
                                        href="{{ route('personal-data.index') }}" class="nav-link">Personal Data</a>
                                </li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('pengangkatan', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['pengangkatan']) }}"><a href="#"
                                        class="nav-link">Pengangkatan</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('pemberhentian', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['pemberhentian*']) }}"><a
                                        href="{{ route('pemberhentian.index') }}" class="nav-link">Pemberhentian</a>
                                </li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('pos-management', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['pos-management*']) }}"><a
                                        href="{{ route('pos-management.index') }}" class="nav-link">Pos.
                                        Management</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('data-master', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['data-master/*']) }}">
                                    <a class="nav-link" data-bs-toggle="collapse" href="#kepegawaianDataMaster"
                                        role="button" aria-expanded="{{ is_active_route(['data-master/*']) }}"
                                        aria-controls="kepegawaianDataMaster">
                                        Data Master
                                        <i class="link-arrow" data-feather="chevron-down"></i>
                                    </a>
                                    <div class="collapse {{ show_class(['data-master/*']) }}"
                                        id="kepegawaianDataMaster">
                                        <ul class="nav sub-menu">
                                            <li class="nav-item"><a href="{{ route('title.index') }}"
                                                    class="nav-link {{ active_class(['title*']) }}">Title</a></li>
                                            <li class="nav-item"><a href="{{ route('gelar-depan.index') }}"
                                                    class="nav-link {{ active_class(['gelar-depan*']) }}">Gelar
                                                    Depan</a></li>
                                            <li class="nav-item"><a href="{{ route('gelar-belakang.index') }}"
                                                    class="nav-link {{ active_class(['gelar-belakang*']) }}">Gelar
                                                    Belakang</a></li>
                                            <li class="nav-item"><a href="{{ route('negara.index') }}"
                                                    class="nav-link {{ active_class(['negara*']) }}">Negara</a></li>
                                            <li class="nav-item"><a href="{{ route('jenis-kelamin.index') }}"
                                                    class="nav-link {{ active_class(['jenis-kelamin*']) }}">Jenis
                                                    Kelamin</a></li>
                                            <li class="nav-item"><a href="{{ route('agama.index') }}"
                                                    class="nav-link {{ active_class(['agama*']) }}">Agama</a></li>
                                            <li class="nav-item"><a href="{{ route('status-nikah.index') }}"
                                                    class="nav-link {{ active_class(['status-nikah*']) }}">Status
                                                    Nikah</a></li>
                                            <li class="nav-item"><a
                                                    href="{{ route('status-kewarganegaraan.index') }}"
                                                    class="nav-link {{ active_class(['status-kewarganegaraan*']) }}">Kewarganegaraan</a>
                                            </li>
                                            <li class="nav-item"><a href="{{ route('gol-darah.index') }}"
                                                    class="nav-link {{ active_class(['gol-darah*']) }}">Golongan
                                                    Darah</a></li>
                                            <li class="nav-item"><a href="{{ route('jenis-dplk.index') }}"
                                                    class="nav-link {{ active_class(['jenis-dplk*']) }}">Jenis
                                                    DPLK</a></li>
                                            <li class="nav-item"><a href="{{ route('suku.index') }}"
                                                    class="nav-link {{ active_class(['suku*']) }}">Suku</a></li>
                                            <li class="nav-item"><a href="{{ route('jenis-alamat.index') }}"
                                                    class="nav-link {{ active_class(['jenis-alamat*']) }}">Jenis
                                                    Alamat</a></li>
                                            <li class="nav-item"><a href="{{ route('provinsi.index') }}"
                                                    class="nav-link {{ active_class(['provinsi*']) }}">Provinsi</a>
                                            </li>
                                            <li class="nav-item"><a href="{{ route('kabupaten.index') }}"
                                                    class="nav-link {{ active_class(['kabupaten*']) }}">Kabupaten/Kota</a>
                                            </li>
                                            <li class="nav-item"><a href="{{ route('jenis-keluarga.index') }}"
                                                    class="nav-link {{ active_class(['jenis-keluarga*']) }}">Jenis
                                                    Keluarga</a></li>
                                            <li class="nav-item"><a href="{{ route('pekerjaan.index') }}"
                                                    class="nav-link {{ active_class(['pekerjaan*']) }}">Pekerjaan</a>
                                            </li>
                                            <li class="nav-item"><a href="{{ route('pln-group.index') }}"
                                                    class="nav-link {{ active_class(['pln-group*']) }}">PLN Group</a>
                                            </li>
                                            <li class="nav-item"><a href="{{ route('keterangan-pendidikan.index') }}"
                                                    class="nav-link {{ active_class(['keterangan-pendidikan*']) }}">Keterangan
                                                    Pendidikan</a></li>
                                            <li class="nav-item"><a href="{{ route('jenis-pendidikan.index') }}"
                                                    class="nav-link {{ active_class(['jenis-pendidikan*']) }}">Jenis
                                                    Pendidikan</a></li>
                                            <li class="nav-item"><a href="{{ route('satuan.index') }}"
                                                    class="nav-link {{ active_class(['satuan*']) }}">Satuan
                                                    Pendidikan</a></li>
                                            <li class="nav-item"><a href="{{ route('grade.index') }}"
                                                    class="nav-link {{ active_class(['grade*']) }}">Grade</a></li>
                                            <li class="nav-item"><a href="{{ route('reason.index') }}"
                                                    class="nav-link {{ active_class(['reason*']) }}">Reason</a></li>
                                            <li class="nav-item"><a href="{{ route('ee-group.index') }}"
                                                    class="nav-link {{ active_class(['ee-group*']) }}">EE Group</a>
                                            </li>
                                            <li class="nav-item"><a href="{{ route('ee-subgroup.index') }}"
                                                    class="nav-link {{ active_class(['ee-subgroup*']) }}">EE Sub
                                                    Group</a></li>
                                            <li class="nav-item"><a href="{{ route('company-code.index') }}"
                                                    class="nav-link {{ active_class(['company-code*']) }}">Company
                                                    Code</a></li>
                                            <li class="nav-item"><a href="{{ route('business-area.index') }}"
                                                    class="nav-link {{ active_class(['business-area*']) }}">Business
                                                    Area</a></li>
                                            <li class="nav-item"><a href="{{ route('posisi-kunci.index') }}"
                                                    class="nav-link {{ active_class(['posisi-kunci*']) }}">Posisi
                                                    Kunci</a></li>
                                            <li class="nav-item"><a href="{{ route('jenis-asuransi.index') }}"
                                                    class="nav-link {{ active_class(['jenis-asuransi*']) }}">Jenis
                                                    Asuransi</a></li>
                                            <li class="nav-item"><a href="{{ route('keterangan-mutasi.index') }}"
                                                    class="nav-link {{ active_class(['keterangan-mutasi*']) }}">Keterangan
                                                    Mutasi</a></li>
                                            <li class="nav-item"><a href="{{ route('alasan-berhenti.index') }}"
                                                    class="nav-link {{ active_class(['alasan-berhenti*']) }}">Alasan
                                                    Berhenti</a></li>
                                            <li class="nav-item"><a href="{{ route('jenjang-jabatan.index') }}"
                                                    class="nav-link {{ active_class(['jenjang-jabatan*']) }}">Jenjang
                                                    Jabatan</a></li>
                                        </ul>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>

                <li class="nav-item {{ active_class(['rest-api', 'export-csv']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#hxmsApi" role="button"
                        aria-expanded="{{ is_active_route(['rest-api', 'export-csv']) }}" aria-controls="hxmsApi">
                        <i class="link-icon" data-feather="cloud"></i>
                        <span class="link-title">HXMS-API</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['rest-api', 'export-csv']) }}" id="hxmsApi">
                        <ul class="nav sub-menu">
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('rest-api', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['rest-api']) }}"><a href="#"
                                        class="nav-link">Rest API</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('export-csv', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['export-csv']) }}"><a href="#"
                                        class="nav-link">Export CSV</a></li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif

            {{-- Main Menu --}}

            @if (Auth::check() && (Auth::user()->role === 'sdm' || Auth::user()->role === 'administrator'))
                <li class="nav-item nav-category">MAIN MENU</li>
                <li
                    class="nav-item {{ active_class(['data-pegawai', 'pegawai-non-aktif', 'restore-pegawai', 'pengaturan-email-telepon', 'pegawai/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#simpegPegawai" role="button"
                        aria-expanded="{{ is_active_route(['data-pegawai', 'pegawai-non-aktif', 'restore-pegawai', 'pengaturan-email-telepon', 'pegawai/*']) }}"
                        aria-controls="simpegPegawai">
                        <i class="link-icon" data-feather="user"></i>
                        <span class="link-title">Pegawai</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['data-pegawai', 'pegawai-non-aktif', 'restore-pegawai', 'pengaturan-email-telepon', 'pegawai/*']) }}"
                        id="simpegPegawai">
                        <ul class="nav sub-menu">
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('data-pegawai', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['pegawai/*', 'data-pegawai']) }}"><a
                                        href="{{ url('pegawai/data-pegawai') }}" class="nav-link">Data Pegawai</a>
                                </li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('pegawai-non-aktif', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['pegawai-non-aktif']) }}"><a href="#"
                                        class="nav-link">Pegawai Non Aktif</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('restore-pegawai', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['restore-pegawai']) }}"><a href="#"
                                        class="nav-link">Restore Pegawai</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('pengaturan-email-telepon', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['pengaturan-email-telepon']) }}"><a
                                        href="#" class="nav-link">Pengaturan Email & Telepon</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::check() && (Auth::user()->role === 'sdm' || Auth::user()->role === 'administrator'))
                <li class="nav-item {{ active_class(['sppd/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuSppd" role="button"
                        aria-expanded="{{ is_active_route(['sppd/*']) }}" aria-controls="menuSppd">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">SPPD</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['sppd/*']) }}" id="menuSppd">
                        <ul class="nav sub-menu">
                            <li class="nav-item {{ active_class(['sppd/data*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#sppdData" role="button"
                                    aria-expanded="{{ is_active_route(['sppd/data*']) }}" aria-controls="sppdData">
                                    Data SPPD
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['sppd/data*']) }}" id="sppdData">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('rincian-sppd', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('rincianSppd') }}"
                                                    class="nav-link {{ active_class(['']) }}">Rincian
                                                    SPPD</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('validasi-sppd', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('indexSppd') }}"
                                                    class="nav-link {{ active_class(['sppd/data/validasi']) }}">Validasi
                                                    SPPD</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('sppd-siap-bayar', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('sppdSiapBayar') }}"
                                                    class="nav-link {{ active_class(['sppd/data/sppd-siap-bayar']) }}">SPPD
                                                    Siap Bayar</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('restitusi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ url('sppd/data/restitusi') }}"
                                                    class="nav-link {{ active_class(['sppd/data/restitusi']) }}">Restitusi</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('pembayaran-sppd', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('pembayaranSppd') }}"
                                                    class="nav-link {{ active_class(['sppd/data/pembayaran']) }}">Pembayaran
                                                    SPPD</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('pembayaran-restitusi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ url('sppd/data/pembayaran-restitusi') }}"
                                                    class="nav-link {{ active_class(['sppd/data/pembayaran-restitusi']) }}">Pembayaran
                                                    Restitusi</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('monitoring-approval', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['sppd/approval/monitoring']) }}">
                                    <a href="{{ url('sppd/approval/monitoring') }}" class="nav-link">Monitoring
                                        Approval</a>
                                </li>
                            @endif
                            <li class="nav-item {{ active_class(['sppd/master*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#sppdMaster" role="button"
                                    aria-expanded="{{ is_active_route(['sppd/master*']) }}"
                                    aria-controls="sppdMaster">
                                    Data Master
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['sppd/master*']) }}" id="sppdMaster">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('biaya-sppd', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('biayaSppd') }}"
                                                    class="nav-link {{ active_class(['sppd/biaya-sppd']) }}">Biaya
                                                    SPPD</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('bantuan-mutasi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('bantuanMutasi') }}"
                                                    class="nav-link {{ active_class(['/bantuan-mutasi']) }}">Bantuan
                                                    Mutasi</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('master-kota', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item">
                                                <a href="{{ route('masterKota') }}"
                                                    class="nav-link {{ active_class(['/master-kota']) }}">Master
                                                    Kota</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::check() && (Auth::user()->role === 'sdm' || Auth::user()->role === 'administrator'))
                <li class="nav-item {{ active_class(['absensi/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuAbsensi" role="button"
                        aria-expanded="{{ is_active_route(['absensi/*']) }}" aria-controls="menuAbsensi">
                        <i class="link-icon" data-feather="clock"></i>
                        <span class="link-title">Absensi</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['absensi/*']) }}" id="menuAbsensi">
                        <ul class="nav sub-menu">
                            <li class="nav-item {{ active_class(['absensi/monitoring*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#absensiMonitoring"
                                    role="button" aria-expanded="{{ is_active_route(['absensi/monitoring*']) }}"
                                    aria-controls="absensiMonitoring">
                                    Monitoring
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['absensi/monitoring*']) }}"
                                    id="absensiMonitoring">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('absensi-harian', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/monitoring/harian') }}"
                                                    class="nav-link {{ active_class(['absensi/monitoring/harian']) }}">Absensi
                                                    Harian</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('rekap-absensi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/monitoring/rekap') }}"
                                                    class="nav-link {{ active_class(['absensi/monitoring/rekap']) }}">Rekap
                                                    Absensi</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('monitoring-sppd', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/monitoring/sppd') }}"
                                                    class="nav-link {{ active_class(['absensi/monitoring/sppd']) }}">Monitoring
                                                    SPPD</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('monitoring-cuti', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/monitoring/cuti') }}"
                                                    class="nav-link {{ active_class(['absensi/monitoring/cuti']) }}">Monitoring
                                                    Cuti</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('monitoring-izin', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/monitoring/izin') }}"
                                                    class="nav-link {{ active_class(['absensi/monitoring/izin']) }}">Monitoring
                                                    Izin</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item {{ active_class(['absensi/setting*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#absensiSetting" role="button"
                                    aria-expanded="{{ is_active_route(['absensi/setting*']) }}"
                                    aria-controls="absensiSetting">
                                    Setting
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['absensi/setting*']) }}" id="absensiSetting">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('pengaturan-absensi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/setting/pengaturan') }}"
                                                    class="nav-link {{ active_class(['absensi/setting/pengaturan']) }}">Pengaturan
                                                    Absensi</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('libur-nasional', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('absensi/setting/libur') }}"
                                                    class="nav-link {{ active_class(['absensi/setting/libur']) }}">Libur
                                                    Nasional</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::check() && (Auth::user()->role === 'sdm' || Auth::user()->role === 'administrator'))
                <li class="nav-item {{ active_class(['cuti*', 'izin*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuCutiIzin" role="button"
                        aria-expanded="{{ is_active_route(['cuti*', 'izin*']) }}" aria-controls="menuCutiIzin">
                        <i class="link-icon" data-feather="calendar"></i>
                        <span class="link-title">Cuti / Izin</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['cuti*', 'izin*']) }}" id="menuCutiIzin">
                        <ul class="nav sub-menu">
                            <li class="nav-item {{ active_class(['cuti*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#cutiData" role="button"
                                    aria-expanded="{{ is_active_route(['cuti*']) }}" aria-controls="cutiData">
                                    Manajemen Cuti
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['cuti*']) }}" id="cutiData">
                                    <ul class="nav sub-menu">
                                        <li class="nav-item">
                                            <a href="{{ route('cuti.index') }}"
                                                class="nav-link {{ active_class(['cuti.index']) }}">
                                                Data Cuti
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('cuti.create') }}"
                                                class="nav-link {{ active_class(['cuti.create']) }}">
                                                Buat Cuti Baru
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item {{ active_class(['izin*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#izinData" role="button"
                                    aria-expanded="{{ is_active_route(['izin*']) }}" aria-controls="izinData">
                                    Manajemen Izin
                                    <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['izin*']) }}" id="izinData">
                                    <ul class="nav sub-menu">
                                        <li class="nav-item">
                                            <a href="{{ route('izin.index') }}"
                                                class="nav-link {{ active_class(['izin.index']) }}">
                                                Data Izin
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('izin.create') }}"
                                                class="nav-link {{ active_class(['izin.create']) }}">
                                                Buat Izin Baru
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item {{ active_class(['konsumsi/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#konsumsi" role="button"
                        aria-expanded="{{ is_active_route(['konsumsi/*']) }}" aria-controls="konsumsi">
                        <i class="link-icon" data-feather="coffee"></i>
                        <span class="link-title">Konsumsi</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['konsumsi/*']) }}" id="konsumsi">
                        <ul class="nav sub-menu">
                            <li class="nav-item">
                                @if (Auth::check() && (Auth::user()->hasAccessToMenu('data-konsumsi', 'read') || Auth::user()->role === 'administrator'))
                                    <a href="{{ url('konsumsi') }}"
                                        class="nav-link {{ active_class(['konsumsi']) }}">Data Konsumsi</a>
                                @endif
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::check() && (Auth::user()->role === 'keuangan' || Auth::user()->role === 'administrator'))
                <li @if (auth()->user()->role === 'administrator') hidden @endif class="nav-item nav-category">MAIN MENU</li>
                <li class="nav-item {{ active_class(['payroll/*', 'non-rutin/*', 'penghasilan/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#payrollMenu" role="button"
                        aria-expanded="{{ is_active_route(['payroll/*', 'non-rutin/*', 'penghasilan/*']) }}"
                        aria-controls="payrollMenu">
                        <i class="link-icon" data-feather="dollar-sign"></i>
                        <span class="link-title">Payroll</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['payroll/*', 'non-rutin/*', 'penghasilan/*']) }}"
                        id="payrollMenu">
                        <ul class="nav sub-menu">
                            <li class="nav-item {{ active_class(['payroll/*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#payrollSub" role="button"
                                    aria-expanded="{{ is_active_route(['payroll/*']) }}" aria-controls="payrollSub">
                                    Payroll <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['payroll/*']) }}" id="payrollSub">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('master-gaji', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item"><a href="{{ url('/payroll/master-gaji') }}"
                                                    class="nav-link {{ active_class(['payroll/master-gaji']) }}">Master
                                                    Gaji</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('proses-payroll', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['proses-payroll']) }}"><a
                                                    href="{{ url('/payroll/proses-payroll') }}"
                                                    class="nav-link">Proses Payroll</a></li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('laporan-payroll', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['laporan-payroll']) }}"><a
                                                    href="{{ url('/payroll/laporan-payroll') }}"
                                                    class="nav-link">Laporan Payroll</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('lock-payroll', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['lock-payroll']) }}"><a
                                                    href="#" class="nav-link">Lock Payroll</a></li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item {{ active_class(['non-rutin/*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#nonRutinSub" role="button"
                                    aria-expanded="{{ is_active_route(['non-rutin/*']) }}"
                                    aria-controls="nonRutinSub">
                                    Non Rutin <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['non-rutin/*']) }}" id="nonRutinSub">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('pend-mutasi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['pend-mutasi']) }}"><a
                                                    href="{{ url('/payroll/pend-mutasi') }}" class="nav-link">Pend.
                                                    Mutasi</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('suplisi', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['suplisi']) }}"><a
                                                    href="{{ url('/payroll/suplisi') }}"
                                                    class="nav-link">Suplisi</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('thr', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['thr']) }}"><a
                                                    href="{{ url('/payroll/thr') }}" class="nav-link">THR</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('tunj-cuti', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['tunj-cuti']) }}"><a
                                                    href="{{ url('/payroll/tunjangan-cuti') }}"
                                                    class="nav-link">Tunj. Cuti</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('iks', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['iks']) }}"><a
                                                    href="{{ url('/payroll/iks') }}" class="nav-link">IKS</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('ikp', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['ikp']) }}"><a
                                                    href="{{ url('/payroll/ikp') }}" class="nav-link">IKP</a></li>
                                        @endif
                                        @if (Auth::check() &&
                                                (Auth::user()->hasAccessToMenu('tunjangan-winduan', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['tunj-winduan']) }}"><a
                                                    href="{{ url('/payroll/tunjangan-winduan') }}"
                                                    class="nav-link">Tunj. Winduan</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('natura', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['natura']) }}"><a
                                                    href="{{ url('/payroll/natura') }}" class="nav-link">Natura</a>
                                            </li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('pesangon', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['pesangon']) }}"><a
                                                    href="{{ url('/payroll/pesangon') }}"
                                                    class="nav-link">Pesangon</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('tantiem', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['tantiem']) }}"><a
                                                    href="{{ url('/payroll/tantiem') }}"
                                                    class="nav-link">Tantiem</a></li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item {{ active_class(['penghasilan/*']) }}">
                                <a class="nav-link" data-bs-toggle="collapse" href="#penghasilanSub" role="button"
                                    aria-expanded="{{ is_active_route(['penghasilan/*']) }}"
                                    aria-controls="penghasilanSub">
                                    Penghasilan <i class="link-arrow" data-feather="chevron-down"></i>
                                </a>
                                <div class="collapse {{ show_class(['penghasilan/*']) }}" id="penghasilanSub">
                                    <ul class="nav sub-menu">
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('kartu', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['penghasilan/kartu']) }}"><a
                                                    href="#" class="nav-link">Kartu</a></li>
                                        @endif
                                        @if (Auth::check() && (Auth::user()->hasAccessToMenu('rekap', 'read') || Auth::user()->role === 'administrator'))
                                            <li class="nav-item {{ active_class(['penghasilan/rekap']) }}"><a
                                                    href="#" class="nav-link">Rekap</a></li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item {{ active_class(['perpajakan/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#perpajakanMenu" role="button"
                        aria-expanded="{{ is_active_route(['perpajakan/*']) }}" aria-controls="perpajakanMenu">
                        <i class="link-icon" data-feather="file-text"></i>
                        <span class="link-title">Perpajakan</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['perpajakan/*']) }}" id="perpajakanMenu">
                        <ul class="nav sub-menu">
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('beban-pph', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/beban-pph']) }}"><a
                                        href="{{ route('bebanPph') }}" class="nav-link">Beban PPH</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('spt-masa', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/spt-masa']) }}"><a
                                        href="{{ route('sptMasa') }}" class="nav-link">SPT Masa</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('spt-tahunan', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/spt-tahunan-1']) }}"><a
                                        href="{{ route('sptTahunan') }}" class="nav-link">SPT Tahunan</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('spt-tahunan-manual', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/spt-tahunan-manual']) }}"><a
                                        href="{{ route('sptTahunanManual') }}" class="nav-link">SPT Tahunan
                                        Manual</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('kartu-penghasilan', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/kartu-penghasilan']) }}"><a
                                        href="#" class="nav-link">Kartu Penghasilan</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('pengaturan-kpp', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/pengaturan-kpp']) }}"><a
                                        href="{{ route('pengaturanKpp') }}" class="nav-link">Pengaturan KPP</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('master-mapping', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/master-mapping']) }}"><a
                                        href="{{ route('masterMapping') }}" class="nav-link">Master Mapping</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('mapping-pajak', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/mapping-pajak']) }}"><a
                                        href="#" class="nav-link">Mapping Pajak</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('list-pajak-tanpa-ptkp', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/list-pajak-tanpa-ptkp']) }}"><a
                                        href="{{ route('listPajak') }}" class="nav-link">List Pajak Tanpa PTKP</a>
                                </li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('netto-pph-mutasi-masuk', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/netto-pph-mutasi-masuk']) }}"><a
                                        href="{{ route('nettoPphMutasiMasuk') }}" class="nav-link">Netto & PPH
                                        Mutasi Masuk</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('netto-pph-mutasi-keluar', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['perpajakan/netto-pph-mutasi-keluar']) }}"><a
                                        href="{{ route('nettoPphMutasiKeluar') }}" class="nav-link">Netto & PPh
                                        Mutasi Keluar</a></li>
                            @endif
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ active_class(['sap-api/*']) }}">
                    <a class="nav-link" data-bs-toggle="collapse" href="#sapApiMenu" role="button"
                        aria-expanded="{{ is_active_route(['sap-api/*']) }}" aria-controls="sapApiMenu">
                        <i class="link-icon" data-feather="database"></i>
                        <span class="link-title">SAP-API</span>
                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>
                    <div class="collapse {{ show_class(['sap-api/*']) }}" id="sapApiMenu">
                        <ul class="nav sub-menu">
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('lumpsum-sppd', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['sap-api/lumpsum-sppd']) }}"><a href="#"
                                        class="nav-link">Lumpsum SPPD</a></li>
                            @endif
                            @if (Auth::check() &&
                                    (Auth::user()->hasAccessToMenu('restitusi-sppd', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['sap-api/restitusi-sppd']) }}"><a
                                        href="#" class="nav-link">Restitusi SPPD</a></li>
                            @endif
                            @if (Auth::check() && (Auth::user()->hasAccessToMenu('payroll', 'read') || Auth::user()->role === 'administrator'))
                                <li class="nav-item {{ active_class(['sap-api/payroll']) }}"><a href="#"
                                        class="nav-link">Payroll</a></li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif
        </ul>
    </div>
</nav>
