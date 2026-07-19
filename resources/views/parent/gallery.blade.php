<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foto Kegiatan - Aisyah Putri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-waves {
            background-color: #eff6ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23dbeafe' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,213.3C960,203,1056,181,1152,176C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3Cpath fill='%23bfdbfe' fill-opacity='0.6' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,154.7C672,128,768,96,864,117.3C960,139,1056,213,1152,229.3C1248,245,1344,203,1392,181.3L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
        }
    </style>
</head>
<body class="flex bg-[#f8fafc] dark:bg-slate-900 transition-colors duration-300">

    @include('parent.sidebar')

    <main class="flex-1 ml-64 p-8 bg-waves min-h-screen">
        <header class="flex justify-between items-center mb-6 border-b pb-4 border-gray-100 dark:border-slate-700">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-slate-100 mb-2">Foto Kegiatan Harian</h2>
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
                <img src="https://ui-avatars.com/api/?name=Orang+Tua&background=4f46e5&color=fff" class="w-10 h-10 rounded-full border-2 border-indigo-100">
            </div>
        </header>

        @if(!$activeStudent)
            <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl text-center shadow-sm border border-gray-100 dark:border-slate-700">
                <i class="fa-solid fa-user-slash text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 dark:text-slate-400 font-bold">Belum ada siswa yang terhubung dengan akun Anda.</p>
            </div>
        @else
            <!-- Folder View -->
            <div id="folderView" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] shadow-sm border border-gray-100 dark:border-slate-700 cursor-pointer hover:shadow-xl hover:-translate-y-1 transition duration-300 text-center group" onclick="openFolder('Membaca')">
                    <div class="w-24 h-24 mx-auto bg-blue-50 dark:bg-slate-700 rounded-3xl flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <i class="fa-solid fa-folder-open text-5xl text-blue-500 drop-shadow-sm"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 text-xl mb-1">Membaca</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 font-medium" id="count-Membaca">{{ $activities->where('category', 'Membaca')->count() }} Foto Kegiatan</p>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] shadow-sm border border-gray-100 dark:border-slate-700 cursor-pointer hover:shadow-xl hover:-translate-y-1 transition duration-300 text-center group" onclick="openFolder('Menulis')">
                    <div class="w-24 h-24 mx-auto bg-emerald-50 dark:bg-slate-700 rounded-3xl flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <i class="fa-solid fa-folder-open text-5xl text-emerald-500 drop-shadow-sm"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 text-xl mb-1">Menulis</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 font-medium" id="count-Menulis">{{ $activities->where('category', 'Menulis')->count() }} Foto Kegiatan</p>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] shadow-sm border border-gray-100 dark:border-slate-700 cursor-pointer hover:shadow-xl hover:-translate-y-1 transition duration-300 text-center group" onclick="openFolder('Berhitung')">
                    <div class="w-24 h-24 mx-auto bg-amber-50 dark:bg-slate-700 rounded-3xl flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <i class="fa-solid fa-folder-open text-5xl text-amber-500 drop-shadow-sm"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 text-xl mb-1">Berhitung</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 font-medium" id="count-Berhitung">{{ $activities->where('category', 'Berhitung')->count() }} Foto Kegiatan</p>
                </div>
            </div>
        @endif

        <!-- Photo View (Hidden by default) -->
        <div id="photoView" class="hidden">
            <div class="flex items-center gap-4 mb-6">
                <button onclick="closeFolder()" class="w-10 h-10 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-full flex items-center justify-center text-gray-600 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <h2 id="currentCategoryTitle" class="text-2xl font-bold text-gray-800 dark:text-slate-100">Kategori</h2>
            </div>

            <div id="photoGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Photos will be rendered here by JS -->
            </div>
        </div>
    </main>

    <script>
        const galleryData = {
            'Membaca': [
                @if($activeStudent)
                    @foreach($activities->where('category', 'Membaca') as $act)
                    {
                        img: '{{ $act->image_path ? (Str::startsWith($act->image_path, 'http') ? $act->image_path : asset($act->image_path)) : "https://ui-avatars.com/api/?name=Membaca&background=3b82f6&color=fff" }}',
                        date: '{{ \Carbon\Carbon::parse($act->activity_date)->translatedFormat("d M Y") }}',
                        title: '{{ addslashes($act->title) }}',
                        desc: '{{ addslashes($act->description) }}'
                    },
                    @endforeach
                @endif
            ],
            'Menulis': [
                @if($activeStudent)
                    @foreach($activities->where('category', 'Menulis') as $act)
                    {
                        img: '{{ $act->image_path ? (Str::startsWith($act->image_path, 'http') ? $act->image_path : asset($act->image_path)) : "https://ui-avatars.com/api/?name=Menulis&background=10b981&color=fff" }}',
                        date: '{{ \Carbon\Carbon::parse($act->activity_date)->translatedFormat("d M Y") }}',
                        title: '{{ addslashes($act->title) }}',
                        desc: '{{ addslashes($act->description) }}'
                    },
                    @endforeach
                @endif
            ],
            'Berhitung': [
                @if($activeStudent)
                    @foreach($activities->where('category', 'Berhitung') as $act)
                    {
                        img: '{{ $act->image_path ? (Str::startsWith($act->image_path, 'http') ? $act->image_path : asset($act->image_path)) : "https://ui-avatars.com/api/?name=Berhitung&background=f59e0b&color=fff" }}',
                        date: '{{ \Carbon\Carbon::parse($act->activity_date)->translatedFormat("d M Y") }}',
                        title: '{{ addslashes($act->title) }}',
                        desc: '{{ addslashes($act->description) }}'
                    },
                    @endforeach
                @endif
            ]
        };

        function openFolder(category) {
            document.getElementById('folderView').classList.add('hidden');
            document.getElementById('photoView').classList.remove('hidden');
            document.getElementById('currentCategoryTitle').textContent = 'Kategori: ' + category;
            
            const grid = document.getElementById('photoGrid');
            grid.innerHTML = '';
            
            const photos = galleryData[category] || [];
            photos.forEach(photo => {
                grid.innerHTML += `
                    <div class="bg-white dark:bg-slate-800 p-3 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 group cursor-pointer hover:shadow-md transition">
                        <div class="relative overflow-hidden rounded-2xl aspect-[4/3] mb-3">
                            <img src="${photo.img}" alt="Kegiatan" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-4">
                                <p class="text-white font-bold text-sm">${photo.title}</p>
                            </div>
                        </div>
                        <div class="px-1">
                            <p class="text-[10px] text-indigo-600 font-bold mb-1"><i class="fa-regular fa-calendar mr-1"></i> ${photo.date}</p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-slate-200">${photo.desc}</p>
                        </div>
                    </div>
                `;
            });
        }

        function closeFolder() {
            document.getElementById('photoView').classList.add('hidden');
            document.getElementById('folderView').classList.remove('hidden');
        }

        // Merge localStorage activities on load
        window.addEventListener('DOMContentLoaded', () => {
            const localActivities = JSON.parse(localStorage.getItem('calistung_activities') || '[]');
            localActivities.forEach(act => {
                if (act.student_id == "{{ $activeStudent ? $activeStudent->id : '' }}") {
                    const category = act.category;
                    if (galleryData[category]) {
                        // Prevent duplicate activities with same title and date
                        const exists = galleryData[category].some(photo => photo.title === act.title && photo.date === act.date);
                        if (exists) return;

                        galleryData[category].unshift({
                            img: act.image,
                            date: act.date,
                            title: act.title,
                            desc: act.desc
                        });
                    }
                }
            });

            // Update folder counts
            updateFolderCounts();
        });

        function updateFolderCounts() {
            ['Membaca', 'Menulis', 'Berhitung'].forEach(cat => {
                const el = document.getElementById(`count-${cat}`);
                if (el) {
                    const count = galleryData[cat] ? galleryData[cat].length : 0;
                    el.textContent = `${count} Foto Kegiatan`;
                }
            });
        }

        // Theme toggle
        const themeToggleBtn = document.getElementById('themeToggle');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function() {
                document.documentElement.classList.toggle('dark');
                if (document.documentElement.classList.contains('dark')) {
                    localStorage.theme = 'dark';
                } else {
                    localStorage.theme = 'light';
                }
            });
        }
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</body>
</html>
