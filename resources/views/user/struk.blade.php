<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pengembalian — {{ $peminjaman->buku->judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        @media print {
            body { background: white !important; }
            .no-print { display: none !important; }
            .struk-card { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
            @page { margin: 1cm; size: A5; }
        }

        .dashed-border {
            border-top: 2px dashed #cbd5e1;
        }
        .dot-pattern {
            background-image: radial-gradient(circle, #e2e8f0 1px, transparent 1px);
            background-size: 16px 16px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.5s ease forwards; }
    </style>
</head>
<body class="min-h-screen dot-pattern flex flex-col items-center justify-center p-6"
      style="background-color: #f1f5f9">

    <!-- ACTION BUTTONS -->
    <div class="no-print flex items-center gap-3 mb-6 fade-in">
        <a href="{{ route('user.peminjaman') }}"
           class="flex items-center gap-2 bg-white text-slate-600 px-4 py-2.5 rounded-2xl text-sm font-semibold hover:bg-slate-50 transition shadow-sm border border-slate-200">
            <i class="fas fa-arrow-left text-xs"></i> Kembali
        </a>
        <button onclick="window.print()"
                class="flex items-center gap-2 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg shadow-md"
                style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
            <i class="fas fa-print text-xs"></i> Cetak Struk
        </button>
        <button onclick="downloadPDF()"
                class="flex items-center gap-2 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg shadow-md"
                style="background: linear-gradient(135deg, #10b981, #059669)">
            <i class="fas fa-download text-xs"></i> Simpan PDF
        </button>
    </div>

    <!-- STRUK CARD -->
    <div class="struk-card bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden fade-in" id="struk">

        <!-- HEADER -->
        <div class="relative px-7 pt-8 pb-6 text-center overflow-hidden"
             style="background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 50%, #4f46e5 100%)">
            <!-- Decorative circles -->
            <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full opacity-10"
                 style="background: radial-gradient(circle, #fff, transparent)"></div>
            <div class="absolute -bottom-6 -left-6 w-24 h-24 rounded-full opacity-10"
                 style="background: radial-gradient(circle, #a78bfa, transparent)"></div>

            <div class="relative">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg"
                     style="background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3)">
                    <i class="fas fa-book-open text-white text-2xl"></i>
                </div>
                <h1 class="text-white font-extrabold text-xl tracking-tight">PerpusApp</h1>
                <p class="text-indigo-200 text-xs mt-0.5 tracking-widest uppercase font-medium">Perpustakaan Digital</p>
            </div>
        </div>

        <!-- STRUK TITLE -->
        <div class="flex items-center justify-center gap-3 py-4 px-7"
             style="background: linear-gradient(135deg, #ecfdf5, #d1fae5)">
            <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center shadow-sm">
                <i class="fas fa-check text-white text-sm"></i>
            </div>
            <div>
                <p class="font-extrabold text-emerald-800 text-sm">BUKTI PENGEMBALIAN BUKU</p>
                <p class="text-emerald-600 text-xs font-medium">Pengembalian berhasil dicatat</p>
            </div>
        </div>

        <!-- NO STRUK -->
        <div class="px-7 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-400 font-semibold uppercase tracking-wide">No. Struk</span>
            <span class="text-xs font-black text-slate-700 font-mono">
                STR-{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}-{{ $peminjaman->tanggal_kembali?->format('Ymd') ?? now()->format('Ymd') }}
            </span>
        </div>

        <!-- DETAIL BUKU -->
        <div class="px-7 py-5">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Detail Buku</p>

            <div class="flex items-start gap-4 mb-4">
                <!-- Cover -->
                <div class="w-14 h-20 rounded-xl overflow-hidden flex-shrink-0 shadow-md relative bg-slate-100">
                    <img src="{{ $peminjaman->buku->cover_image }}"
                         alt="{{ $peminjaman->buku->judul }}"
                         class="w-full h-full object-cover absolute inset-0"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <div class="absolute inset-0 bg-gradient-to-br {{ $peminjaman->buku->cover_gradient }} items-center justify-center" style="display:none">
                        <i class="fas fa-book text-white/60 text-lg"></i>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-extrabold text-slate-800 text-sm leading-tight">{{ $peminjaman->buku->judul }}</p>
                    <p class="text-slate-500 text-xs mt-1 font-medium">{{ $peminjaman->buku->penulis }}</p>
                    @if($peminjaman->buku->penerbit)
                        <p class="text-slate-400 text-xs mt-0.5">{{ $peminjaman->buku->penerbit }}</p>
                    @endif
                    @if($peminjaman->buku->kategori)
                        <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-lg">
                            {{ $peminjaman->buku->kategori }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Dashed separator -->
            <div class="dashed-border my-4"></div>

            <!-- DETAIL TRANSAKSI -->
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Detail Transaksi</p>

            <div class="space-y-2.5">
                @foreach([
                    ['label' => 'Nama Peminjam',    'value' => $peminjaman->user->name],
                    ['label' => 'No. Anggota',       'value' => $peminjaman->user->no_anggota ?? '-'],
                    ['label' => 'Tanggal Pinjam',    'value' => $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('d M Y') : '-'],
                    ['label' => 'Tanggal Kembali',   'value' => $peminjaman->tanggal_kembali->format('d M Y')],
                    ['label' => 'Durasi Pinjam',     'value' => $peminjaman->tanggal_pinjam
                        ? $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) . ' hari'
                        : '-'],
                ] as $row)
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-medium">{{ $row['label'] }}</span>
                    <span class="text-xs font-bold text-slate-700 text-right max-w-40">{{ $row['value'] }}</span>
                </div>
                @endforeach
            </div>

            <!-- Dashed separator -->
            <div class="dashed-border my-4"></div>

            <!-- STATUS -->
            <div class="flex items-center justify-between bg-emerald-50 rounded-2xl px-4 py-3 border border-emerald-200">
                <span class="text-xs font-bold text-emerald-700">Status</span>
                <span class="flex items-center gap-1.5 text-xs font-black text-emerald-700">
                    <i class="fas fa-check-circle text-emerald-500"></i>
                    SUDAH DIKEMBALIKAN
                </span>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="dashed-border mx-7"></div>
        <div class="px-7 py-5 text-center">
            <!-- Barcode visual -->
            <div class="flex items-end justify-center gap-px mb-3 h-8">
                @for($i = 0; $i < 40; $i++)
                    <div class="bg-slate-800 rounded-sm"
                         style="width: {{ rand(1,3) }}px; height: {{ rand(40,100) }}%"></div>
                @endfor
            </div>
            <p class="text-[10px] font-mono text-slate-400 tracking-widest mb-3">
                {{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}{{ $peminjaman->tanggal_kembali->format('Ymd') }}{{ $peminjaman->user->id }}
            </p>
            <p class="text-[10px] text-slate-400 leading-relaxed">
                Struk ini merupakan bukti sah pengembalian buku.<br>
                Dicetak pada {{ now()->format('d M Y, H:i') }} WIB
            </p>
            <div class="mt-3 flex items-center justify-center gap-1.5">
                <div class="w-1.5 h-1.5 rounded-full bg-indigo-400"></div>
                <p class="text-[10px] font-bold text-indigo-500">PerpusApp — Perpustakaan Digital</p>
                <div class="w-1.5 h-1.5 rounded-full bg-indigo-400"></div>
            </div>
        </div>

        <!-- BOTTOM TEAR -->
        <div class="h-4 relative overflow-hidden">
            <div class="absolute inset-0 flex">
                @for($i = 0; $i < 20; $i++)
                    <div class="flex-1 bg-slate-100" style="clip-path: polygon(0 0, 100% 0, 50% 100%)"></div>
                @endfor
            </div>
        </div>
    </div>

    <p class="no-print text-xs text-slate-400 mt-4 text-center">
        Tekan <kbd class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-600 font-mono">Ctrl+P</kbd> untuk mencetak
    </p>

</body>
<script>
function downloadPDF() {
    window.print();
}
</script>
</html>
