<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Status Pembayaran - Panel Admin</title>
    @include('partials.pwa-head')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }

        .bg-waves {
            background-color: #eff6ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23dbeafe' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,176C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3Cpath fill='%23bfdbfe' fill-opacity='0.6' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,154.7C672,128,768,96,864,117.3C960,139,1056,213,1152,229.3C1248,245,1344,203,1392,181.3L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
        }

        .scrollbar-thin::-webkit-scrollbar { height: 6px; width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 9999px; }
        .dark .scrollbar-thin::-webkit-scrollbar-thumb { background-color: #475569; }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .25rem;
            min-width: 96px;
            text-align: center;
            line-height: 1.15;
        }

        .card-row {
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .card-row:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.12);
        }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">

        {{-- ===================== HEADER ===================== --}}
        <header class="flex flex-wrap justify-between items-center gap-4 mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Status Pembayaran SPP</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-1">
                    Beranda <i class="fa-solid fa-chevron-right text-[10px]"></i> Status Pembayaran
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        {{-- ===================== STAT CARDS ===================== --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-between card-row">
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Sisa Tagihan</p>
                    <h4 class="text-2xl font-extrabold text-red-500 mt-1.5">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h4>
                    <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-0.5">Belum Lunas</p>
                </div>
                <div class="w-12 h-12 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-4 card-row">
                <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-check-double"></i>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Lunas</p>
                    <h4 class="text-xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5">{{ $lunasCount }} <span class="text-[10px] font-normal text-slate-400">Anak</span></h4>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-4 card-row">
                <div class="w-12 h-12 bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-lg shrink-0">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Menunggu Verifikasi</p>
                    <h4 class="text-xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5">{{ $waitingVerifCount }} <span class="text-[10px] font-normal text-slate-400">Anak</span></h4>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-4 card-row">
                <div class="w-12 h-12 bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-400 rounded-xl flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <p class="text-[11px] text-gray-400 dark:text-slate-500 font-semibold uppercase tracking-wide">Belum Bayar</p>
                    <h4 class="text-xl font-extrabold text-gray-800 dark:text-slate-100 mt-0.5">{{ $belumBayarCount }} <span class="text-[10px] font-normal text-slate-400">Anak</span></h4>
                </div>
            </div>
        </section>

        {{-- ===================== FILTER BAR ===================== --}}
        <form method="GET" action="{{ route('admin.payments') }}" class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm rounded-2xl p-4 mb-7">
            <div class="flex flex-wrap items-end gap-3">
                <div class="flex flex-col">
                    <label class="text-[10px] font-semibold text-gray-500 dark:text-slate-400 mb-1 ml-1 uppercase tracking-wide">Bulan</label>
                    <select name="bulan" onchange="this.form.submit()" class="text-xs border border-gray-200 dark:border-slate-600 rounded-xl px-4 py-2.5 text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-900 outline-none focus:border-indigo-400 w-36 cursor-pointer">
                        @foreach($months as $m)
                            <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col">
                    <label class="text-[10px] font-semibold text-gray-500 dark:text-slate-400 mb-1 ml-1 uppercase tracking-wide">Tahun</label>
                    <select name="tahun" onchange="this.form.submit()" class="text-xs border border-gray-200 dark:border-slate-600 rounded-xl px-4 py-2.5 text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-900 outline-none focus:border-indigo-400 w-28 cursor-pointer">
                        @foreach(\App\Helpers\YearHelper::getYearRange($selectedYear ?? null, is_array($years) ? $years : (is_object($years) && method_exists($years, 'toArray') ? $years->toArray() : [])) as $y)
                            <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col">
                    <label class="text-[10px] font-semibold text-gray-500 dark:text-slate-400 mb-1 ml-1 uppercase tracking-wide">Status</label>
                    <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-200 dark:border-slate-600 rounded-xl px-4 py-2.5 text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-900 outline-none focus:border-indigo-400 w-44 cursor-pointer">
                        <option value="Semua Status" {{ $status == 'Semua Status' ? 'selected' : '' }}>Semua Status</option>
                        <option value="Lunas" {{ $status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="Belum Bayar" {{ $status == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    </select>
                </div>

                <div class="flex flex-col flex-1 min-w-[240px]">
                    <label class="text-[10px] font-semibold text-gray-500 dark:text-slate-400 mb-1 ml-1 uppercase tracking-wide">Pencarian</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama anak..." class="w-full pl-10 pr-4 py-2.5 text-xs border border-gray-200 dark:border-slate-600 rounded-xl focus:outline-none focus:border-indigo-400 bg-white dark:bg-slate-900 dark:text-slate-200 dark:placeholder:text-slate-500">
                    </div>
                </div>

                <button type="submit" class="bg-gradient-to-r from-indigo-500 to-indigo-600 shadow-md shadow-indigo-900/20 hover:from-indigo-600 hover:to-indigo-700 text-white px-6 py-2.5 rounded-xl text-xs font-semibold transition flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>
            </div>
        </form>

        {{-- ===================== ALERTS ===================== --}}
        @if(session('success'))
            <div class="bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-400 p-4 rounded-2xl mb-6 flex items-center gap-3 text-sm">
                <i class="fa-solid fa-circle-check text-lg shrink-0"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50 text-red-800 dark:text-red-400 p-4 rounded-2xl mb-6 flex items-center gap-3 text-sm">
                <i class="fa-solid fa-triangle-exclamation text-lg shrink-0"></i>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        @endif

        {{-- ===================== PAYMENT LIST ===================== --}}
        <div class="space-y-3 mb-8">
            @forelse($paymentsList as $payment)
                @php
                    $avatarName = rawurlencode($payment->student->name);
                    $parent = $payment->student->parent;
                    $parentName = $parent ? ($parent->father_name ?: $parent->mother_name) : '-';
                    $proofPath = $payment->proof_image; // Only use proof_image — payment_proof column does not exist
                @endphp

                @if($payment->status === 'Lunas')
                    <div class="card-row bg-white dark:bg-slate-800 p-4 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-3 min-w-[230px] flex-1">
                            <img src="https://ui-avatars.com/api/?name={{ $avatarName }}&background=f472b6&color=fff" class="w-10 h-10 rounded-full border border-gray-200 dark:border-slate-600 shrink-0">
                            <div class="min-w-0">
                                <h4 class="font-bold text-gray-800 dark:text-slate-100 text-sm truncate">{{ $payment->student->name }}</h4>
                                <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate">{{ $payment->student->class_group }} &bull; Wali: {{ $parentName }}</p>
                            </div>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">SPP {{ $payment->billing_period }}</p>
                            <p class="font-bold text-emerald-600 dark:text-emerald-400 text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">Dibayar</p>
                            <p class="text-xs font-medium text-gray-700 dark:text-slate-200">
                                {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->translatedFormat('d M Y') : '-' }}
                            </p>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">Metode</p>
                            <p class="text-xs font-medium text-gray-700 dark:text-slate-200">{{ $payment->payment_method ?? '-' }}</p>
                        </div>
                        <span class="status-pill bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 px-3 py-1.5 rounded-lg text-[10px] font-bold border border-emerald-100 dark:border-emerald-900/30">
                            <i class="fa-solid fa-check"></i> LUNAS
                        </span>
                        <div class="ml-auto">
                            @if($proofPath)
                                <button type="button" onclick="viewProof('{{ asset($proofPath) }}')" class="text-xs font-semibold text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-950/30 hover:bg-indigo-100 dark:hover:bg-indigo-950/50 px-4 py-2 rounded-xl border border-indigo-100 dark:border-indigo-900/40 transition flex items-center gap-2 whitespace-nowrap">
                                    <i class="fa-regular fa-image"></i> Lihat Bukti
                                </button>
                            @else
                                <span class="text-xs text-gray-400 dark:text-slate-500 italic whitespace-nowrap">Tanpa Bukti</span>
                            @endif
                        </div>
                    </div>

                @elseif($payment->status === 'Menunggu Verifikasi')
                    <div class="card-row bg-amber-50/40 dark:bg-amber-950/10 p-4 rounded-2xl border border-amber-100 dark:border-amber-900/30 shadow-sm flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-3 min-w-[230px] flex-1">
                            <img src="https://ui-avatars.com/api/?name={{ $avatarName }}&background=3b82f6&color=fff" class="w-10 h-10 rounded-full border border-gray-200 dark:border-slate-600 shrink-0">
                            <div class="min-w-0">
                                <h4 class="font-bold text-gray-800 dark:text-slate-100 text-sm truncate">{{ $payment->student->name }}</h4>
                                <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate">{{ $payment->student->class_group }} &bull; Wali: {{ $parentName }}</p>
                            </div>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">SPP {{ $payment->billing_period }}</p>
                            <p class="font-bold text-emerald-600 dark:text-emerald-400 text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">Dibayar</p>
                            <p class="text-xs font-medium text-gray-700 dark:text-slate-200">
                                {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->translatedFormat('d M Y') : '-' }}
                            </p>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">Metode</p>
                            <p class="text-xs font-medium text-gray-700 dark:text-slate-200">{{ $payment->payment_method ?? 'Transfer' }}</p>
                        </div>
                        <span class="status-pill bg-amber-50 text-amber-600 dark:bg-amber-950/30 dark:text-amber-400 px-3 py-1.5 rounded-lg text-[10px] font-bold border border-amber-100 dark:border-amber-900/30 leading-tight">
                            MENUNGGU VERIFIKASI
                        </span>
                        <div class="flex gap-2 items-center ml-auto flex-wrap">
                            @if($proofPath)
                                <button type="button" onclick="viewProof('{{ asset($proofPath) }}')" class="text-xs font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/30 hover:bg-amber-100 dark:hover:bg-amber-950/50 px-4 py-2 rounded-xl border border-amber-100 dark:border-amber-900/40 transition flex items-center gap-2 whitespace-nowrap">
                                    <i class="fa-regular fa-image"></i> Bukti
                                </button>
                            @endif

                            <form method="POST" action="{{ route('admin.payments.validate', $payment->id) }}" class="inline m-0">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-white bg-emerald-500 hover:bg-emerald-600 px-4 py-2 rounded-xl shadow-sm transition whitespace-nowrap">
                                    <i class="fa-solid fa-check"></i> Validasi
                                </button>
                            </form>

                            <button type="button"
                                onclick="openRejectModal({{ $payment->id }})"
                                class="text-xs font-semibold text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-xl shadow-sm transition whitespace-nowrap">
                                <i class="fa-solid fa-xmark"></i> Tolak
                            </button>
                        </div>
                    </div>

                @else
                    @php
                        $phoneNum = $parent ? preg_replace('/[^0-9]/', '', $parent->phone) : '';
                        if ($phoneNum && strpos($phoneNum, '0') === 0) {
                            $phoneNum = '62' . substr($phoneNum, 1);
                        }
                    @endphp
                    <div class="card-row bg-red-50/40 dark:bg-red-950/10 p-4 rounded-2xl border border-red-100 dark:border-red-900/30 shadow-sm flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-3 min-w-[230px] flex-1">
                            <img src="https://ui-avatars.com/api/?name={{ $avatarName }}&background=ec4899&color=fff" class="w-10 h-10 rounded-full border border-gray-200 dark:border-slate-600 shrink-0">
                            <div class="min-w-0">
                                <h4 class="font-bold text-gray-800 dark:text-slate-100 text-sm truncate">{{ $payment->student->name }}</h4>
                                <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate">{{ $payment->student->class_group }} &bull; Wali: {{ $parentName }}</p>
                            </div>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">SPP {{ $payment->billing_period }}</p>
                            <p class="font-bold text-red-600 dark:text-red-400 text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-red-400 dark:text-red-400/70 font-medium">Jatuh Tempo</p>
                            <p class="text-xs font-bold text-red-600 dark:text-red-400">
                                {{ $payment->student->entry_date ? \Carbon\Carbon::parse($payment->student->entry_date)->day : 25 }} {{ $payment->billing_period }}
                            </p>
                        </div>
                        <div class="min-w-[140px]">
                            <p class="text-[10px] text-gray-400 dark:text-slate-500">Metode</p>
                            <p class="text-xs font-medium text-gray-400 dark:text-slate-500">-</p>
                        </div>
                        <span class="status-pill bg-red-50 text-red-600 dark:bg-red-950/30 dark:text-red-400 px-3 py-1.5 rounded-lg text-[10px] font-bold border border-red-100 dark:border-red-900/30">
                            <i class="fa-solid fa-triangle-exclamation"></i> BELUM BAYAR
                        </span>
                        <div class="ml-auto">
                            @if($phoneNum)
                                <a href="https://wa.me/{{ $phoneNum }}?text=Halo%20Bapak%2FIbu%20Wali%20dari%20{{ rawurlencode($payment->student->name) }},%20mengingatkan%20pembayaran%20SPP%20bulan%20{{ rawurlencode($payment->billing_period) }}%20sebesar%20Rp%20{{ number_format($payment->amount, 0, ',', '.') }}%20belum%20terbayar.%20Terima%20kasih." target="_blank" class="text-xs font-semibold text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-950/30 hover:bg-red-100 dark:hover:bg-red-950/50 px-4 py-2 rounded-xl border border-red-100 dark:border-red-900/40 transition flex items-center gap-2 whitespace-nowrap">
                                    <i class="fa-brands fa-whatsapp"></i> Ingatkan
                                </a>
                            @else
                                <button disabled class="text-xs font-semibold text-gray-400 dark:text-slate-500 bg-gray-100 dark:bg-slate-800 px-4 py-2 rounded-xl border border-gray-200 dark:border-slate-700 transition flex items-center gap-2 cursor-not-allowed whitespace-nowrap">
                                    <i class="fa-brands fa-whatsapp"></i> No Telp -
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            @empty
                <div class="p-10 text-center text-gray-400 dark:text-slate-500 bg-white dark:bg-slate-800 rounded-2xl border border-dashed border-gray-200 dark:border-slate-700">
                    <i class="fa-regular fa-folder-open text-3xl mb-3 block"></i>
                    Tidak ada data pembayaran yang sesuai dengan kriteria filter.
                </div>
            @endforelse
        </div>

    </main>

    {{-- ===================== PROOF MODAL ===================== --}}
    <div id="proofModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white dark:bg-slate-800 rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 dark:border-slate-700">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-slate-100">Bukti Pembayaran</h3>
                <button onclick="closeProofModal()" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-slate-700 flex items-center justify-center text-gray-500 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-600 transition">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <div class="flex justify-center bg-gray-50 dark:bg-slate-900 rounded-2xl p-4 border border-dashed border-gray-200 dark:border-slate-700">
                <img id="proofImage" src="" alt="Bukti Transfer" class="max-h-[400px] object-contain rounded-xl">
            </div>
        </div>
    </div>

    {{-- ===================== REJECT MODAL ===================== --}}
    <div id="rejectModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white dark:bg-slate-800 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 dark:border-slate-700">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-slate-100">Tolak Bukti Pembayaran</h3>
                <button onclick="closeRejectModal()" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-slate-700 flex items-center justify-center text-gray-500 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-600 transition">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <p class="text-xs text-gray-500 dark:text-slate-400 mb-4">Berikan alasan penolakan agar orang tua dapat memperbaiki bukti pembayarannya.</p>
            <form id="rejectForm" method="POST" action="" class="space-y-4">
                @csrf
                <textarea name="rejection_reason" rows="3"
                    placeholder="Contoh: Foto tidak jelas, nama penerima tidak sesuai, dst."
                    class="w-full text-xs border border-gray-200 dark:border-slate-600 rounded-xl p-3 bg-white dark:bg-slate-900 dark:text-slate-200 focus:outline-none focus:border-red-400 resize-none"></textarea>
                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 py-2.5 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 text-xs font-semibold text-white bg-red-500 hover:bg-red-600 py-2.5 rounded-xl transition shadow-sm">
                        <i class="fa-solid fa-xmark mr-1"></i> Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('themeToggle');
            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                });
            }
        });

        function viewProof(url) {
            document.getElementById('proofImage').src = url;
            document.getElementById('proofModal').classList.remove('hidden');
        }

        function closeProofModal() {
            document.getElementById('proofModal').classList.add('hidden');
            document.getElementById('proofImage').src = "";
        }

        function openRejectModal(paymentId) {
            const baseUrl = '{{ url("dashboard/admin/pembayaran/reject") }}';
            document.getElementById('rejectForm').action = baseUrl + '/' + paymentId;
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectForm').action = '';
            document.getElementById('rejectForm').querySelector('textarea').value = '';
        }

        // Close modals when clicking the backdrop
        document.getElementById('rejectModal').addEventListener('click', function (e) {
            if (e.target === this) closeRejectModal();
        });
        document.getElementById('proofModal').addEventListener('click', function (e) {
            if (e.target === this) closeProofModal();
        });
    </script>
</body>
</html>