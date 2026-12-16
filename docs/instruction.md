# 🎯 Prompt untuk AI App Builder (Gemini/Copilot/dll)
## Proyek: **Black March** - Full Stack Web Catalog Online Shop

---

```markdown
# 🖤 BLACK MARCH - APLIKASI KATALOG ONLINE SHOP

## 📋 OVERVIEW PROYEK
Buatkan aplikasi full-stack web-based untuk toko online **"Black March"** yang menjual:
1. **Barang Antik Keagamaan/Esoterik**: patung ritual, lukisan okultisme, artefak spiritual, hiolo, benda pusaka
2. **Music Records**: Vinyl, CD, Kaset/Tape dengan fokus genre Black Metal, Dark Ambient, Occult Rock

## 🎨 DESIGN & TEMA VISUAL
```

### 🎨 Color Palette & Atmosfer
```css
/* Primary Theme - Dark Esoteric */
--bg-primary: #0a0a0a;        /* Deep black background */
--bg-secondary: #141414;      /* Card/section background */
--bg-tertiary: #1a1a2e;       /* Accent sections */
--text-primary: #e0e0e0;      /* Main text */
--text-secondary: #a0a0a0;    /* Secondary text */
--accent-red: #8b0000;        /* Blood red - highlights, CTA */
--accent-gold: #c5a455;       /* Antique gold - premium items */
--border-color: #2a2a2a;      /* Subtle borders */
--glow-effect: rgba(139, 0, 0, 0.3); /* Subtle red glow for hover */
```

### 🎭 Style Guidelines
- **Typography**: Font serif gelap untuk judul (Cinzel, UnifrakturMaguntia) + monospace untuk detail teknis
- **Visual Effects**: Subtle particle animation, parallax scroll, hover glow merah tipis
- **Iconography**: Simbol okultisme minimalis, ikon vinyl/antique line-art
- **Imagery**: Produk dengan background gelap, efek vignette, frame vintage
- **Micro-interactions**: Hover effect dengan glow merah, transisi halus, sound effect opsional (toggle)

---

## ⚙️ STACK TEKNOLOGI
```
✅ Backend: Laravel 10+ (PHP 8.2+)
✅ Frontend: Blade + Tailwind CSS 3+ + Alpine.js
✅ Database: MySQL 8+
✅ Authentication: Laravel Breeze/Jetstream
✅ File Storage: Local + optional S3 compatibility
✅ Search: Laravel Scout + Meilisearch/Algolia (opsional)
✅ Cache: Redis/File cache
✅ WhatsApp Integration: Click-to-chat API + optional WA Business API
```

---

## 🗄️ STRUKTUR DATABASE (MySQL)

### Tabel Utama
```sql
-- users (admin/seller)
-- categories (id, name, slug, type: 'antique'|'record', parent_id, icon, description)
-- products (
    id, name, slug, description, 
    category_id, 
    price, stock, condition: 'new'|'used'|'vintage'|'antique',
    media: JSON [images, videos], 
    specs: JSON {artist, label, year, format, genre, origin, material, era, dimensions},
    tags: JSON, is_featured, is_sold, created_at, updated_at
)
-- product_media (id, product_id, url, type, is_primary, sort_order)
-- orders (id, customer_name, whatsapp, items: JSON, total, status, notes, created_at)
-- settings (site_name, whatsapp_number, seo_meta, social_links, theme_config: JSON)
```

---

## 🖥️ FITUR FRONTEND (Public Catalog)

### 🏠 Halaman Utama
- Hero section dengan slideshow produk unggulan + efek parallax gelap
- Filter cepat: `Antik` | `Records` | `Vinyl` | `CD` | `Tape` | `New Arrival`
- Grid produk dengan card gelap, hover glow merah, badge "Sold"/"Rare"
- Search bar dengan autocomplete + filter advanced (genre, tahun, label, harga)

### 📦 Detail Produk
```
✅ Gallery image dengan zoom + lightbox (support multiple angles)
✅ Info produk terstruktur:
   - Untuk Records: Artist, Album, Year, Label, Format, Genre, Condition, Tracklist
   - Untuk Antik: Era, Origin, Material, Dimensions, Spiritual Significance
✅ Harga + stok + badge kondisi (Mint/Very Good/Fair/Poor)
✅ Tombol CTA utama: 
   📱 "Pesan via WhatsApp" (pre-filled message: "Halo Black March, saya tertarik dengan [produk]...")
   💾 "Simpan ke Wishlist" (session-based)
✅ Related products dengan algoritma: same category + same tags
✅ SEO meta dinamis per produk (Open Graph, Twitter Card)
```

### 🔍 Fitur Pencarian & Filter
```
✅ Live search dengan debounce
✅ Filter sidebar collapsible:
   - Kategori (multi-select)
   - Harga (range slider)
   - Kondisi (checkbox)
   - Untuk Records: Genre, Format, Tahun, Label
   - Untuk Antik: Era, Asal Negara, Material
✅ Sort: Terbaru, Harga ↑↓, Nama A-Z, Most Viewed
✅ URL query params untuk shareable filters (?category=vinyl&genre=black-metal&year=1990-)
```

### 📱 WhatsApp Integration
```javascript
// Format pesan otomatis saat klik "Pesan via WhatsApp"
const waMessage = `
*Black March Inquiry* 🖤
──────────────
📦 Produk: ${productName}
💰 Harga: Rp ${price}
🔗 Link: ${productUrl}
──────────────
Halo Mas Windy, saya tertarik dengan produk di atas. 
Mohon info ketersediaan dan proses pemesanan. 🙏
`;
// Redirect: https://wa.me/6289628713789?text=${encodeURIComponent(waMessage)}
```

---

## ⚙️ FITUR BACKEND (Admin/Seller Dashboard)

### 🔐 Authentication & Roles
- Login dengan email/password + remember me
- Role: `admin` (full access) | `seller` (product management only)

### 📊 Dashboard Utama
- Stats cards: Total Produk, Terjual Bulan Ini, Stok Menipis, Pesan WhatsApp
- Chart: Penjualan 30 hari terakhir (Chart.js)
- Recent orders & low stock alerts

### 🛠️ Product Management (CRUD Lengkap)
```
✅ Create: Form multi-step dengan preview real-time
✅ Read: DataTables dengan search, sort, bulk actions
✅ Update: Inline edit untuk harga/stok, full edit untuk detail
✅ Delete: Soft delete + restore, confirmation modal
✅ Bulk Import: Upload Excel/CSV dengan template downloader
✅ Bulk Export: Export ke Excel/PDF dengan filter
✅ Media Manager: Drag-drop upload, crop, reorder, delete
✅ SEO Fields: Custom slug, meta title, meta description per produk
```

### 📦 Order Management
- List pesanan dengan status: `Inquiry` → `Confirmed` → `Sent` → `Completed`
- Detail order: customer info, items, total, catatan
- Update status + kirim notifikasi WhatsApp otomatis (opsional)
- Export order history ke Excel/PDF

### ⚙️ Settings Panel
- Profil toko: nama, deskripsi, logo, banner
- Kontak: WhatsApp number, email, social media links
- SEO global: default meta tags, sitemap.xml auto-generate
- Theme config: toggle efek animasi, warna aksen, font preference

---

## 🚀 FITUR TAMBAHAN (Prioritas)

### 🔍 SEO Optimization
```
✅ Dynamic meta tags per halaman/produk
✅ Semantic HTML5 + structured data (Schema.org/Product)
✅ Auto-generate sitemap.xml + robots.txt
✅ Clean URL: /produk/{category}/{slug}
✅ Lazy loading images + WebP conversion
✅ Open Graph & Twitter Card untuk share sosial media
```

### 📄 Export & Print
```
✅ Export produk ke Excel (dengan filter)
✅ Generate PDF katalog per kategori (untuk cetak/offline sharing)
✅ Print-friendly view untuk detail produk
```

### 🎁 Fitur Premium (Opsional Phase 2)
- Wishlist dengan session/localStorage
- "Notify when available" untuk produk sold out
- Analytics: produk paling dilihat, konversi WhatsApp click
- Multi-language support (ID/EN)

---

## 🧪 TESTING & DEPLOYMENT
```
✅ Unit tests untuk Product model & Order logic
✅ Feature tests untuk checkout flow & WhatsApp redirect
✅ .env.example dengan konfigurasi lengkap
✅ Dockerfile + docker-compose.yml untuk dev environment
✅ Deployment guide: shared hosting / VPS / Laravel Forge
```

---

## 📁 STRUKTUR FOLDER (Laravel)
```
app/
├── Http/Controllers/
│   ├── Frontend/ (HomeController, ProductController, SearchController)
│   └── Admin/ (DashboardController, ProductController, OrderController)
├── Models/ (Product, Category, Order, User)
├── Services/ (WhatsAppService, ExportService, SEOService)
resources/
├── views/
│   ├── frontend/ (layouts, home, product, search)
│   └── admin/ (layouts, dashboard, products, orders, settings)
├── css/ (tailwind input + custom dark theme)
├── js/ (alpine components, search, gallery)
database/
├── migrations/ (semua tabel sesuai schema di atas)
├── seeders/ (categories, sample products, admin user)
public/
├── uploads/ (produk images - auto generate thumbs)
└── .htaccess (pretty URLs + security headers)
```

---

## 🎯 DELIVERABLES YANG DIHARAPKAN
1. ✅ Source code Laravel lengkap dengan dokumentasi README.md
2. ✅ File database migration + seeders untuk demo data
3. ✅ Contoh produk dari katalog referensi (Tokopedia BlackMarch + Discogs)
4. ✅ Config WhatsApp number default: `6289628713789`
5. ✅ Theme dark mode default dengan toggle opsional ke light mode
6. ✅ Responsive design: mobile-first, tablet, desktop
7. ✅ Performance optimized: lazy load, cache config, minified assets

---

## 🔗 REFERENSI VISUAL & KATALOG
- Tokopedia: https://www.tokopedia.com/blackmarch/product
- Discogs Collection: https://www.discogs.com/user/oksigenhitam/collection
- Moodboard: Dark esoteric aesthetic, black metal album art, antique ritual objects

## 💬 CATATAN KHUSUS
- Nama toko: **Black March** (tampilkan di header/footer)
- Owner dipanggil: **diskonnekted** (untuk pesan WhatsApp otomatis)
- Prioritaskan performa & SEO karena target pasar niche tapi global
- Integrasi WhatsApp adalah konversi utama, pastikan UX-nya seamless
- Tema gelap harus tetap accessible: kontras teks minimal 4.5:1

> 🖤 *"Where antiquity meets darkness"* - Tagline opsional untuk hero section
```

