<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Calistung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-waves {
            background-color: #eff6ff;
            background-image: radial-gradient(at 0% 0%, hsla(215,100%,94%,1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(210,100%,94%,1) 0, transparent 50%);
        }
        .dark .bg-waves {
            background-color: #0f172a;
            background-image: radial-gradient(at 0% 0%, hsla(215,50%,20%,1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(215,50%,15%,1) 0, transparent 50%);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased dark:bg-slate-900 dark:text-slate-200 transition-colors duration-300">

    @include('parent.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        <header class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mb-2">Pembayaran</h2>
                @if($students->isNotEmpty() && $activeStudent)
                <div class="flex items-center gap-2 text-sm text-indigo-700 font-medium">
                    <span>Memantau anak:</span>
                    <form action="" method="GET" class="inline" id="studentSelectForm">
                        <select name="student_id" onchange="this.form.submit()" class="bg-transparent border-none font-bold text-indigo-700 dark:text-indigo-400 cursor-pointer focus:ring-0 focus:outline-none">
                            @foreach($students as $std)
                                <option value="{{ $std->id }}" {{ $activeStudent->id == $std->id ? 'selected' : '' }}>{{ $std->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @else
                <p class="text-sm text-gray-500 dark:text-slate-400">Belum ada data anak terhubung.</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                <button id="themeToggle" class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center justify-center text-gray-500 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-moon dark:hidden"></i>
                    <i class="fa-solid fa-sun hidden dark:block text-amber-400"></i>
                </button>
                <div class="text-right ml-2">
                    <p class="font-bold text-gray-800 dark:text-slate-100 text-sm">Orang Tua</p>
                    <p class="text-gray-500 dark:text-slate-400 text-xs">Orang Tua 👋</p>
                </div>
                <div class="w-10 h-10 rounded-full border-2 border-indigo-100 bg-pink-400 flex items-center justify-center text-white font-bold">OT</div>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-semibold shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs font-semibold shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        @if(!$activeStudent)
        <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl text-center shadow-sm border border-gray-100 dark:border-slate-700 mb-6">
            <i class="fa-solid fa-user-slash text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-slate-400 font-bold">Belum ada siswa yang terhubung dengan akun Anda.</p>
        </div>
        @else

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Detail Pembayaran -->
            <div id="paymentDetailContainer" class="bg-white dark:bg-slate-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100 mb-4">Detail Pembayaran</h3>
                
                @if($currentBill)
                @php
                    $dueDateDay = $currentBill->student->entry_date ? \Carbon\Carbon::parse($currentBill->student->entry_date)->day : 25;
                    $billingPeriodParts = explode(' ', $currentBill->billing_period);
                    $monthName = $billingPeriodParts[0] ?? '';
                    $year = $billingPeriodParts[1] ?? now()->year;

                    $monthsMap = [
                        'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
                        'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
                        'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12,
                    ];
                    $monthNumber = $monthsMap[$monthName] ?? now()->month;
                    $dueDate = \Carbon\Carbon::createFromDate($year, $monthNumber, $dueDateDay)->startOfDay();
                    $isPastDue = now()->startOfDay()->gt($dueDate);
                @endphp
                <div class="bg-gray-50 dark:bg-slate-900/50 p-4 rounded-2xl flex justify-between items-center mb-6 border border-gray-100 dark:border-slate-700">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-950 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-300">
                            <i class="fa-solid fa-wallet text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 dark:text-slate-100">SPP Periode {{ $currentBill->billing_period }}</p>
                            <p class="text-indigo-600 dark:text-indigo-400 font-bold text-lg">Rp {{ number_format($currentBill->amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @if($currentBill->status == 'Lunas')
                        <span class="bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Lunas</span>
                    @elseif($currentBill->status == 'Menunggu Verifikasi')
                        <span class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Menunggu</span>
                    @elseif($currentBill->status == 'Ditolak')
                        <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Ditolak</span>
                    @elseif($currentBill->status == 'Jatuh Tempo' || ($currentBill->status == 'Belum Bayar' && $isPastDue))
                        <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Jatuh Tempo</span>
                    @else
                        <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Belum Bayar</span>
                    @endif
                </div>

                <div class="space-y-4 mb-6 text-sm">
                    <div class="flex">
                        <div class="w-8 flex justify-center text-gray-400"><i class="fa-solid fa-user"></i></div>
                        <div class="w-32 text-gray-500 font-medium">Nama Anak</div>
                        <div class="font-semibold text-gray-800 dark:text-slate-200">{{ $activeStudent->name }}</div>
                    </div>
                    <div class="flex">
                        <div class="w-8 flex justify-center text-gray-400"><i class="fa-solid fa-school"></i></div>
                        <div class="w-32 text-gray-500 font-medium">Kelas</div>
                        <div class="font-semibold text-gray-800 dark:text-slate-200">{{ $activeStudent->class_group }}</div>
                    </div>
                    <div class="flex">
                        <div class="w-8 flex justify-center text-gray-400"><i class="fa-regular fa-calendar"></i></div>
                        <div class="w-32 text-gray-500 font-medium">Bulan</div>
                        <div class="font-semibold text-gray-800 dark:text-slate-200">{{ $currentBill->billing_period }}</div>
                    </div>
                    <div class="flex">
                        <div class="w-8 flex justify-center text-gray-400"><i class="fa-regular fa-clock"></i></div>
                        <div class="w-32 text-gray-500 font-medium">Jatuh Tempo</div>
                        <div class="font-semibold {{ ($currentBill->status != 'Lunas' && $isPastDue) ? 'text-red-500 dark:text-red-400 font-bold' : 'text-gray-800 dark:text-slate-200' }}">
                            {{ $dueDateDay }} {{ $currentBill->billing_period }}
                        </div>
                    </div>
                    <div class="flex">
                        <div class="w-8 flex justify-center text-gray-400"><i class="fa-solid fa-file-invoice"></i></div>
                        <div class="w-32 text-gray-500 font-medium">Jenis Tagihan</div>
                        <div class="font-semibold text-gray-800 dark:text-slate-200">SPP Bulanan</div>
                    </div>
                    <div class="flex">
                        <div class="w-8 flex justify-center text-gray-400"><i class="fa-solid fa-circle-info"></i></div>
                        <div class="w-32 text-gray-500 font-medium">Deskripsi</div>
                        <div class="font-semibold text-gray-800 dark:text-slate-200">Pembayaran SPP untuk bulan {{ $currentBill->billing_period }}</div>
                    </div>
                </div>

                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700/50 rounded-2xl p-4 flex gap-3 text-amber-700 dark:text-amber-500 shadow-sm text-xs">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <p class="font-medium leading-relaxed">Mohon lakukan pembayaran tepat waktu agar proses administrasi belajar mengajar berjalan lancar.</p>
                </div>
                @else
                <p class="text-sm text-gray-500">Belum ada tagihan SPP untuk bulan ini.</p>
                @endif
            </div>

            <!-- Formulir / Status Unggah Bukti -->
            <div id="currentBillStatusContainer" class="bg-white dark:bg-slate-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100 mb-4">Metode & Unggah Bukti</h3>
                    
                    @if($currentBill)
                        @if($currentBill->status == 'Belum Bayar' || $currentBill->status == 'Jatuh Tempo')
                            <form action="{{ route('parent.payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <input type="hidden" name="payment_id" value="{{ $currentBill->id }}">
                                <div class="bg-gray-50 dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-700 space-y-4">
                                    <p class="text-xs text-gray-500 dark:text-slate-400 leading-relaxed">
                                        Silakan transfer sebesar <strong class="text-red-500 font-bold text-sm">Rp {{ number_format($currentBill->amount, 0, ',', '.') }}</strong> ke rekening berikut:<br>
                                        <span class="font-bold text-gray-800 dark:text-slate-200">Bank BCA: 123-456-7890 (a.n. Calistung Fatimah)</span>
                                    </p>
                                    
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-2">Unggah Foto Bukti Transfer (Format Gambar, Maks 3MB)</label>
                                        <input type="file" name="proof_image" accept="image/*" required class="w-full text-xs text-gray-700 bg-white dark:bg-slate-800 dark:text-slate-200 border border-gray-200 dark:border-slate-600 rounded-xl p-2.5 focus:outline-none">
                                    </div>
                                </div>
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Kirim Bukti Pembayaran
                                </button>
                            </form>
                        @elseif($currentBill->status == 'Menunggu Verifikasi')
                            <div class="bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900 rounded-2xl p-6 text-center shadow-sm">
                                <i class="fa-solid fa-clock text-4xl text-amber-500 mb-3"></i>
                                <h4 class="font-bold text-sm text-gray-800 dark:text-slate-100 mb-1">Bukti Transfer Sedang Diverifikasi</h4>
                                <p class="text-xs text-gray-500 dark:text-slate-400 leading-relaxed">Admin akan memvalidasi pembayaran Anda dalam waktu 1x24 jam.</p>
                            </div>
                        @elseif($currentBill->status == 'Ditolak')
                            {{-- Rejected: show reason and allow re-upload --}}
                            <div class="bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-900 rounded-2xl p-4 mb-4 shadow-sm">
                                <div class="flex items-center gap-2 mb-1">
                                    <i class="fa-solid fa-circle-xmark text-red-500"></i>
                                    <h4 class="font-bold text-sm text-red-700 dark:text-red-400">Bukti Pembayaran Ditolak</h4>
                                </div>
                                @if($currentBill->rejection_reason)
                                    <p class="text-xs text-red-600 dark:text-red-400 leading-relaxed">Alasan: {{ $currentBill->rejection_reason }}</p>
                                @endif
                                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Silakan unggah ulang bukti pembayaran yang valid.</p>
                            </div>
                            <form action="{{ route('parent.payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <input type="hidden" name="payment_id" value="{{ $currentBill->id }}">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-2">Unggah Ulang Bukti Transfer (Format Gambar, Maks 3MB)</label>
                                    <input type="file" name="proof_image" accept="image/*" required class="w-full text-xs text-gray-700 bg-white dark:bg-slate-800 dark:text-slate-200 border border-gray-200 dark:border-slate-600 rounded-xl p-2.5 focus:outline-none">
                                </div>
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-rotate-right"></i> Unggah Ulang Bukti
                                </button>
                            </form>
                        @elseif($currentBill->status == 'Lunas')
                            <div class="bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900 rounded-2xl p-6 text-center shadow-sm">
                                <i class="fa-solid fa-circle-check text-4xl text-emerald-500 mb-3"></i>
                                <h4 class="font-bold text-sm text-gray-800 dark:text-slate-100 mb-1">Tagihan Bulan Ini Sudah Lunas</h4>
                                <p class="text-xs text-gray-500 dark:text-slate-400 leading-relaxed">Terima kasih atas pembayaran Anda.</p>
                            </div>
                        @else
                            {{-- Fallback for any unknown status --}}
                            <p class="text-xs text-gray-500">Status: {{ $currentBill->status }}</p>
                        @endif
                    @else
                        <p class="text-xs text-gray-500">Tidak ada tagihan yang memerlukan tindakan.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Riwayat Pembayaran -->
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700">
            <h3 class="font-bold text-lg text-gray-800 dark:text-slate-100 mb-4">Riwayat Pembayaran</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm border border-gray-100 dark:border-slate-700 rounded-xl overflow-hidden">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-600 dark:text-slate-300 font-bold border-b border-gray-200 dark:border-slate-600 text-xs">
                            <th class="p-4 border-r border-gray-100 dark:border-slate-700">No. Invoice</th>
                            <th class="p-4 border-r border-gray-100 dark:border-slate-700">Bulan</th>
                            <th class="p-4 border-r border-gray-100 dark:border-slate-700">Tanggal Bayar</th>
                            <th class="p-4 border-r border-gray-100 dark:border-slate-700">Jumlah</th>
                            <th class="p-4 border-r border-gray-100 dark:border-slate-700">Metode</th>
                            <th class="p-4 border-r border-gray-100 dark:border-slate-700">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="paymentHistoryTableBody" class="text-gray-700 dark:text-slate-200 divide-y divide-gray-100">
                        @foreach($bills as $bill)
                        @php
                            $bDueDateDay = $bill->student->entry_date ? \Carbon\Carbon::parse($bill->student->entry_date)->day : 25;
                            $bBillingPeriodParts = explode(' ', $bill->billing_period);
                            $bMonthName = $bBillingPeriodParts[0] ?? '';
                            $bYear = $bBillingPeriodParts[1] ?? now()->year;

                            $bMonthsMap = [
                                'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
                                'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
                                'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12,
                            ];
                            $bMonthNumber = $bMonthsMap[$bMonthName] ?? now()->month;
                            $bDueDate = \Carbon\Carbon::createFromDate($bYear, $bMonthNumber, $bDueDateDay)->startOfDay();
                            $bIsPastDue = now()->startOfDay()->gt($bDueDate);
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50 transition">
                            <td class="p-4 border-r border-gray-100 dark:border-slate-700 font-medium">
                                INV/{{ str_replace(' ', '/', $bill->billing_period) }}/{{ str_pad($bill->id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="p-4 border-r border-gray-100 dark:border-slate-700">{{ $bill->billing_period }}</td>
                            <td class="p-4 border-r border-gray-100 dark:border-slate-700">
                                {{ $bill->payment_date ? \Carbon\Carbon::parse($bill->payment_date)->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="p-4 border-r border-gray-100 dark:border-slate-700 font-bold">
                                Rp {{ number_format($bill->amount, 0, ',', '.') }}
                            </td>
                            <td class="p-4 border-r border-gray-100 dark:border-slate-700">{{ $bill->payment_method ?? '-' }}</td>
                            <td class="p-4 border-r border-gray-100 dark:border-slate-700">
                                @if($bill->status == 'Lunas')
                                    <span class="bg-indigo-100 text-indigo-600 text-[10px] font-bold px-3 py-1 rounded-full border border-indigo-200">Lunas</span>
                                @elseif($bill->status == 'Menunggu Verifikasi')
                                    <span class="bg-amber-100 text-amber-600 text-[10px] font-bold px-3 py-1 rounded-full border border-amber-200">Menunggu</span>
                                @elseif($bill->status == 'Ditolak')
                                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-3 py-1 rounded-full border border-red-200">Ditolak</span>
                                @elseif($bill->status == 'Jatuh Tempo' || ($bill->status == 'Belum Bayar' && $bIsPastDue))
                                    <span class="bg-red-100 text-red-600 text-[10px] font-bold px-3 py-1 rounded-full border border-red-200">Jatuh Tempo</span>
                                @else
                                    <span class="bg-red-100 text-red-600 text-[10px] font-bold px-3 py-1 rounded-full border border-red-200">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($bill->proof_image)
                                    <a href="{{ Str::startsWith($bill->proof_image, 'http') ? $bill->proof_image : asset($bill->proof_image) }}" target="_blank" class="text-indigo-600 border border-indigo-500 hover:bg-indigo-50 px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1">
                                        <i class="fa-solid fa-eye"></i> Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400 font-medium text-xs">Belum Ada</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </main>

    <script>
        // ── Theme toggle ─────────────────────────────────────────────────────
        // Apply saved theme immediately to avoid flash of wrong theme
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleBtn = document.getElementById('themeToggle');
            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    document.documentElement.classList.toggle('dark');
                    localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                });
            }
        });

        // NOTE: The automatic polling/setInterval that previously existed here
        // has been REMOVED. It caused race conditions where the DOM was being
        // replaced mid-interaction, leading to status appearing to change on
        // its own. Payment status is now reliably read from the database on
        // every full page load — no client-side manipulation.
    </script>
</body>
</html>
