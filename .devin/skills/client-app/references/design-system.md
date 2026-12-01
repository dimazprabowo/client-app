# Design System & Responsive

> Bagian dari skill `client-app`. Baca file ini saat styling halaman — wajib sebelum finalisasi UI.

# Design System & Responsive (WAJIB, bukan opsional)

## Prinsip Desain
- KONSISTENSI adalah prioritas #1. Ikuti pola visual yang sudah ada di template.
- Gunakan sistem spacing Tailwind: `px-4 sm:px-6 lg:px-8` untuk content padding (sudah ada di layout).
- Card/panel: `bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700`.
- Page header: judul `text-2xl font-bold text-gray-900 dark:text-white` + subjudul `text-sm text-gray-500 dark:text-gray-400`.
- Section header di form: `text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4`.
- Table header: `bg-gray-50 dark:bg-gray-700/50 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider`.
- Table row: `hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors`.
- Badge status: pakai method `badgeClass()` dari Enum, JANGAN hardcode warna di Blade.

## Custom Scrollbar (WAJIB — sudah tersedia di `resources/css/app.css`)
- `.custom-scrollbar` WAJIB dipasang di SEMUA container scrollable (`overflow-x-auto`/`overflow-y-auto`): wrapper tabel, sidebar nav, panel chat, dropdown select, list di modal, dll. Sudah dark-mode aware via `.dark` variant — jangan tulis variant sendiri.
- Scrollbar halaman (elemen `html`) sudah distyle global di app.css — JANGAN override.
- `.navbar-scroll` = scrollbar disembunyikan total; HANYA untuk nav horizontal yang scroll-nya tidak perlu terlihat.
- DILARANG menulis CSS scrollbar baru (`::-webkit-scrollbar`, `scrollbar-width`, dll) di file lain atau inline style — extend/pakai `.custom-scrollbar` agar konsisten.

## Responsive WAJIB (cek di setiap halaman)
- Mobile-first: tulis class mobile dulu, lalu `sm:`, `md:`, `lg:` untuk breakpoint ke atas.
- Tabel: gunakan `overflow-x-auto` wrapper di luar `<table>` untuk horizontal scroll di mobile.
- Grid form: `grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4` (1 kolom mobile, 2 tablet, 3 desktop).
- Action bar: tombol `w-full sm:w-auto` (full-width mobile, auto desktop).
- Floating/sticky action bar (card berisi tombol aksi yang menempel di tepi viewport): JANGAN mepet tepi (`bottom-0`/`top-0`). Selalu beri offset `sticky bottom-3 sm:bottom-4` (atau `top-3`/`top-4` untuk bar atas) + `rounded-lg` + `shadow-lg` — terlihat mengambang, tidak tertutup browser chrome/toolbar mobile, dan tidak mengganjal konten saat scroll.
- Filter & search: stack vertical di mobile (`flex flex-col sm:flex-row gap-3`), horizontal di desktop.
- Modal: `max-w-2xl` default, content `px-4 py-4 sm:p-6` (padding lebih kecil di mobile).
- Sidebar: sudah auto-collapse di mobile via Alpine store (jangan override).
- Pagination: `hidden sm:flex` untuk prev/next text, cukup ikon di mobile.
- Empty state: centered, `py-12 text-center`, ikon `h-12 w-12 mx-auto text-gray-400`.
- Font size: `text-sm` untuk tabel/form (compact), `text-base` untuk page header, `text-xs` untuk meta/badge.
- Bar aksi/header dengan beberapa tombol (export, filter, tambah): WAJIB `flex-wrap` — banyak tombol wrap ke baris baru di mobile, bukan overflow horizontal.
- Header list (search + filter + action bar) dengan > 3 tombol aksi: baris horizontal mulai `lg:flex-row`, BUKAN `sm:flex-row` — di tablet/medium (sm–lg) tombol banyak masih melebihi lebar layar dan terdorong keluar ("offside"). Pola: `flex-col lg:flex-row lg:items-center gap-3`, baris tombol `flex flex-wrap items-center gap-2 w-full lg:w-auto lg:justify-end`. Header dengan <= 3 tombol tetap boleh `sm:flex-row`.
- Pola action bar > 3 tombol: pisah 2 grup.
  - GRUP UTAMA di baris atas, urutan WAJIB `Excel -> PDF -> Tambah`. Tombol "Tambah" pakai `flex-1 lg:flex-none` agar mengisi sisa baris di mobile.
  - GRUP SEKUNDER (import, folder, bulk action, dst) dibungkus div sendiri `flex flex-wrap items-center gap-2 w-full lg:w-auto lg:order-3` — di mobile turun ke baris baru, tiap tombolnya `flex-1 lg:flex-none` agar mengisi lebar secara rata (profesional, tidak ada celah kosong).
  - Di `lg:`, pertahankan urutan desktop dengan `lg:order-*`: Excel `lg:order-1`, PDF `lg:order-2`, grup sekunder `lg:order-3`, Tambah `lg:order-4` — Tambah tetap paling kanan (primary CTA). Di mobile tidak ada class order → mengikuti urutan DOM.
  - Guard container sekunder dengan `@if` gabungan permission agar div kosong tidak menghasilkan gap/baris kosong.
- Header card `justify-between` (judul + kontrol kanan seperti toggle/badge): WAJIB `flex-wrap` + `gap-y-*`, atau `flex-col sm:flex-row`. Jangan biarkan kontrol menekan judul di layar sempit.
- `flex-1` di dalam `flex items-center` yang berisi input/teks: WAJIB `min-w-0` — tanpa itu `min-width:auto` membuat anak tidak bisa menyusut di bawah intrinsic width → overflow di mobile.
- Teks panjang di breadcrumb/chip/badge bar (mis. nama kategori): parent `min-w-0`, ikon `shrink-0`, teks `truncate` + `title` attr untuk full text.

## Aksesibilitas Dasar
- Setiap input WAJIB punya `<x-input-label>` dengan `for` attribute.
- Tombol icon-only WAJIB punya `title` atau `aria-label`.
- Kontras warna: gunakan palet Tailwind (gray-900/white untuk teks utama, gray-500/400 untuk sekunder).
- Focus ring: `focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800`.
- `x-cloak` pada elemen Alpine yang ada `x-show` untuk mencegah flash sebelum init.

