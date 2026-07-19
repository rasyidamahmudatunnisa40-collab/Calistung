<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Riwayat Pembayaran - Panel Admin</title>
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
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('admin.partials.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">

        {{-- ===================== HEADER ===================== --}}
        <header class="flex flex-wrap justify-between items-center gap-4 mb-7">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 tracking-tight">Riwayat Pembayaran</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-1">
                    Beranda <i class="fa-solid fa-chevron-right text-[10px]"></i> Status Pembayaran <i class="fa-solid fa-chevron-right text-[10px]"></i> Riwayat Pembayaran
                </p>
            </div>
            @include('admin.partials.header-profile')
        </header>

        {{-- ===================== FILTER BAR ===================== --}}
        <form method="GET" action="{{ route('admin.payment_history') }}" class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm rounded-2xl p-4 mb-7">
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

        {{-- ===================== PAYMENT HISTORY TABLE ===================== --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden mb-8">
            <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-indigo-500"></i>
                <h3 class="font-bold text-sm text-gray-800 dark:text-slate-100">Riwayat Pembayaran</h3>
            </div>
            <div class="overflow-x-auto scrollbar-thin">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                            <th class="p-4 font-semibold">No</th>
                            <th class="p-4 font-semibold">Nama Anak</th>
                            <th class="p-4 font-semibold">Kelas</th>
                            <th class="p-4 font-semibold">Nama Orang Tua</th>
                            <th class="p-4 font-semibold">Bulan</th>
                            <th class="p-4 font-semibold">Tagihan</th>
                            <th class="p-4 font-semibold">Metode</th>
                            <th class="p-4 font-semibold">Tanggal Bayar</th>
                            <th class="p-4 font-semibold text-center">Status</th>
                            <th class="p-4 font-semibold text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 dark:text-slate-200 divide-y divide-gray-50 dark:divide-slate-700">
                        @forelse($paymentHistory as $index => $history)
                            @php
                                $parent = $history->student->parent;
                                $parentName = $parent ? ($parent->father_name ?: $parent->mother_name) : '-';
                                $historyProof = $history->proof_image; // Only use proof_image
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50 transition">
                                <td class="p-4 text-center text-gray-400 dark:text-slate-500">{{ $index + 1 }}</td>
                                <td class="p-4 font-bold text-gray-800 dark:text-slate-100">{{ $history->student->name }}</td>
                                <td class="p-4 text-gray-600 dark:text-slate-300">{{ $history->student->class_group }}</td>
                                <td class="p-4 text-gray-600 dark:text-slate-300 font-medium">{{ $parentName }}</td>
                                <td class="p-4">{{ $history->billing_period }}</td>
                                <td class="p-4 font-medium text-gray-800 dark:text-slate-100">Rp {{ number_format($history->amount, 0, ',', '.') }}</td>
                                <td class="p-4">{{ $history->payment_method ?? 'Transfer Bank' }}</td>
                                <td class="p-4 text-gray-500 dark:text-slate-400">
                                    {{ $history->payment_date ? \Carbon\Carbon::parse($history->payment_date)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="p-4 text-center">
                                    <span class="bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 px-2 py-1 rounded text-[10px] font-bold">Lunas</span>
                                </td>
                                <td class="p-4 text-center">
                                    @if($historyProof)
                                        <button type="button" onclick="viewProof('{{ asset($historyProof) }}')" class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    @else
                                        <span class="text-gray-300 dark:text-slate-600">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="p-10 text-center text-gray-400 dark:text-slate-500">
                                    <i class="fa-regular fa-folder-open text-3xl mb-3 block"></i>
                                    Tidak ada riwayat pembayaran lunas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-xs text-gray-500 dark:text-slate-400">
                <p>Menampilkan 1 - {{ $paymentHistory->count() }} dari {{ $paymentHistory->count() }} data</p>
            </div>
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

        document.getElementById('proofModal').addEventListener('click', function (e) {
            if (e.target === this) closeProofModal();
        });
    </script>
</body>
</html>
