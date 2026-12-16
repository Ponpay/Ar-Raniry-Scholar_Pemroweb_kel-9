// SIBEKU — deck presentasi UAS (10 slide, LAYOUT_WIDE)
const pptxgen = require('pptxgenjs');
const p = new pptxgen();
p.layout = 'LAYOUT_WIDE';
const W = 13.33;
const SS = 'C:/Users/Naufal/AppData/Local/hermes/cache/scratch/sibeku-ss/';
const C = { navy:'1E1B4B', indigo:'4F46E5', indigoDark:'3730A3', fuchsia:'D946EF',
  ink:'0F172A', soft:'475569', mute:'7C8BA1', tint:'EEF2FF', line:'E2E8F0' };
const font = 'Calibri';

function base(s, dark=false){ s.background = { color: dark ? C.navy : 'FFFFFF' }; }
function title(s, t, sub){
  s.addText(t, { x:0.7, y:0.45, w:W-1.4, h:0.7, fontSize:32, bold:true, color:C.ink, fontFace:font, margin:0 });
  if (sub) s.addText(sub, { x:0.7, y:1.18, w:W-1.4, h:0.4, fontSize:14, color:C.mute, fontFace:font, margin:0 });
}

// ===== 1. Cover =====
let s = p.addSlide(); base(s, true);
s.addShape(p.ShapeType.roundRect, { x:8.2, y:-1.2, w:7, h:7, rectRadius:3, fill:{ color:C.indigoDark, transparency:55 }, rotate:15 });
s.addShape(p.ShapeType.roundRect, { x:10.2, y:3.4, w:5, h:5, rectRadius:2.2, fill:{ color:C.fuchsia, transparency:72 }, rotate:-10 });
s.addText('SIBEKU.', { x:0.8, y:1.5, w:9, h:1.2, fontSize:60, bold:true, color:'FFFFFF', fontFace:font, margin:0 });
s.addText('Informasi Beasiswa UIN Ar-Raniry', { x:0.85, y:2.75, w:9, h:0.5, fontSize:22, color:'C7D2FE', fontFace:font, margin:0 });
s.addText('Semua beasiswa dalam satu tempat — difilter, dinilai kecocokannya, direkomendasikan untukmu.',
  { x:0.85, y:3.5, w:8.6, h:0.8, fontSize:15, italic:true, color:'A5B4FC', fontFace:font, margin:0 });
s.addText('UAS Praktikum Pemrograman Web — Kelompok: Naufal Alifaturrafif · Riyan · Imam · Ulwais · Muttaqin',
  { x:0.85, y:6.4, w:10, h:0.4, fontSize:13, color:'E0E7FF', fontFace:font, margin:0 });
s.addNotes('Perkenalkan kelompok dan produk: portal informasi beasiswa khusus UIN Ar-Raniry.');

// ===== 2. Masalah =====
s = p.addSlide(); base(s);
title(s, 'Info beasiswa itu tercecer', 'Mahasiswa sering melewatkan beasiswa yang sebenarnya cocok untuknya');
const probs = [
  ['Tersebar di banyak kanal', 'WA kelas, papan pengumuman, Instagram — tidak ada satu pintu.'],
  ['Sulit tahu mana yang relevan', '“Prodi saya kena tidak ya? IPK 3.2 cukup atau tidak?”'],
  ['Tenggat terlewat', 'Tanpa tenggat yang terlihat jelas, pendaftaran ditutup sebelum sempat mendaftar.'],
];
probs.forEach((pr, i) => {
  const x = 0.7 + i*4.1;
  s.addShape(p.ShapeType.roundRect, { x, y:2.0, w:3.7, h:3.6, rectRadius:0.14, fill:{ color:C.tint }, line:{ color:C.line, width:1 } });
  s.addShape(p.ShapeType.ellipse, { x:x+0.35, y:2.4, w:0.62, h:0.62, fill:{ color:C.indigo } });
  s.addText(String(i+1), { x:x+0.35, y:2.4, w:0.62, h:0.62, align:'center', valign:'middle', fontSize:22, bold:true, color:'FFFFFF', fontFace:font, margin:0 });
  s.addText(pr[0], { x:x+0.35, y:3.3, w:3.0, h:1.2, fontSize:15, bold:true, color:C.ink, fontFace:font, margin:0 });
  s.addText(pr[1], { x:x+0.35, y:4.6, w:3.0, h:0.9, fontSize:12.5, color:C.soft, fontFace:font, margin:0 });
});
s.addNotes('Bawakan dengan contoh nyata: pengumuman beasiswa yang beredar mendadak di WA.');

// ===== 3. Solusi =====
s = p.addSlide(); base(s);
title(s, 'SIBEKU: satu pintu informasi beasiswa');
const cols = [
  ['Admin', 'Menerbitkan beasiswa lengkap dengan syarat: semester, prodi relevan, IPK minimal, kuota, tenggat, tautan sumber.'],
  ['Mahasiswa', 'Mencari & memfilter: prodi, semester, jenis (internal/eksternal), pencarian nama.'],
  ['Skor Kecocokan', 'Sistem menghitung kecocokan dari profil akademik, lalu memberi rekomendasi berperingkat + alasan.'],
];
cols.forEach((c2, i) => {
  const x = 0.7 + i*4.1, hero = i===2;
  s.addShape(p.ShapeType.roundRect, { x, y:2.0, w:3.7, h:3.4, rectRadius:0.14,
    fill: hero ? { color:C.navy } : { color:'F8FAFC' }, line:{ color:hero?C.navy:C.line, width:1 } });
  s.addText(c2[0], { x:x+0.35, y:2.35, w:3.0, h:0.5, fontSize:18, bold:true, color:hero?'FFFFFF':C.ink, fontFace:font, margin:0 });
  s.addText(c2[1], { x:x+0.35, y:3.0, w:3.0, h:2.2, fontSize:13.5, color:hero?'C7D2FE':C.soft, fontFace:font, margin:0 });
});
s.addNotes('Tiga peran sederhana: admin menginformasikan, mahasiswa mencari, sistem menilai kecocokan.');

// ===== 4. Teknologi =====
s = p.addSlide(); base(s);
title(s, 'Teknologi', 'MVC penuh — Model, View, Controller terpisah rapi');
const tech = [
  ['Laravel', 'Routing, middleware role, Eloquent ORM, validasi, seeder'],
  ['Blade + Tailwind CSS v4', 'Komponen UI dapat dipakai ulang; Vite untuk build aset'],
  ['MySQL / SQLite', '3 tabel berelasi: users, profiles, beasiswas (FK + UNIQUE)'],
  ['PHPUnit', '28 feature test: auth, akses role, CRUD, filter, scoring, profil'],
];
tech.forEach((t, i) => {
  const x = i%2===0 ? 0.7 : 6.85, y = 1.95 + Math.floor(i/2)*1.95;
  s.addShape(p.ShapeType.roundRect, { x, y, w:5.8, h:1.65, rectRadius:0.12, fill:{ color:'F8FAFC' }, line:{ color:C.line, width:1 } });
  s.addShape(p.ShapeType.ellipse, { x:x+0.3, y:y+0.5, w:0.55, h:0.55, fill:{ color:C.indigo } });
  s.addText('✓', { x:x+0.3, y:y+0.5, w:0.55, h:0.55, align:'center', valign:'middle', fontSize:18, bold:true, color:'FFFFFF', fontFace:font, margin:0 });
  s.addText(t[0], { x:x+1.05, y:y+0.22, w:4.5, h:0.45, fontSize:16, bold:true, color:C.ink, fontFace:font, margin:0 });
  s.addText(t[1], { x:x+1.05, y:y+0.7, w:4.55, h:0.85, fontSize:12, color:C.soft, fontFace:font, margin:0 });
});
s.addNotes('Tunjukkan ketentuan UAS terpenuhi: Laravel, MVC, auth, CRUD, database berelasi.');

// ===== 5. Formula skoring =====
s = p.addSlide(); base(s);
title(s, 'Formula skor kecocokan (0–100)', 'Transparan — setiap komponen punya alasan yang terlihat mahasiswa');
const komponen = [
  ['Prodi', '40', 'Terbuka semua prodi = penuh. Prodi mahasiswa ada di daftar relevan = penuh.'],
  ['Semester', '30', 'Terbuka semua semester = penuh. Semester mahasiswa dalam rentang min–maks = penuh.'],
  ['IPK', '30', 'Tanpa syarat IPK = penuh. IPK ≥ minimal = penuh.'],
];
komponen.forEach((k, i) => {
  const x = 0.7 + i*4.1;
  s.addShape(p.ShapeType.roundRect, { x, y:2.0, w:3.7, h:2.6, rectRadius:0.14, fill:{ color:'F8FAFC' }, line:{ color:C.line, width:1 } });
  s.addText(k[1], { x:x+0.35, y:2.25, w:2, h:0.9, fontSize:44, bold:true, color:C.indigo, fontFace:font, margin:0 });
  s.addText(k[0], { x:x+0.35, y:3.15, w:3.0, h:0.4, fontSize:16, bold:true, color:C.ink, fontFace:font, margin:0 });
  s.addText(k[2], { x:x+0.35, y:3.6, w:3.05, h:0.9, fontSize:11.5, color:C.soft, fontFace:font, margin:0 });
});
s.addShape(p.ShapeType.roundRect, { x:0.7, y:5.0, w:11.9, h:1.35, rectRadius:0.12, fill:{ color:C.navy } });
s.addText('≥ 80  Sangat Direkomendasikan      ≥ 60  Direkomendasikan      < 60  Pertimbangkan',
  { x:1.05, y:5.0, w:11.2, h:1.35, fontSize:17, bold:true, color:'FFFFFF', fontFace:font, valign:'middle', margin:0 });
s.addNotes('Tekankan kejujuran formula: mahasiswa melihat alasan kenapa skornya begitu, bukan angka hitam box.');

// ===== 6. Screenshot beranda =====
s = p.addSlide(); base(s);
title(s, 'Beranda mahasiswa', 'Diurutkan dari skor tertinggi — lengkap dengan filter prodi, semester, jenis, dan pencarian');
s.addImage({ path: SS+'mhs-beranda.png', x:0.7, y:1.8, w:11.9, h:5.35, sizing:{ type:'contain', w:11.9, h:5.35 } });
s.addNotes('Tunjukkan badge rekomendasi di tiap kartu dan urutannya.');

// ===== 7. Screenshot detail =====
s = p.addSlide(); base(s);
title(s, 'Detail beasiswa + panel “Kecocokanmu”', 'Skor 0–100, label rekomendasi, dan alasan ✓/✕ per syarat');
s.addImage({ path: SS+'mhs-detail.png', x:0.7, y:1.8, w:11.9, h:5.35, sizing:{ type:'contain', w:11.9, h:5.35 } });
s.addNotes('Tunjukkan panel kanan: angka besar, label, progress bar, daftar alasan.');

// ===== 8. Screenshot admin =====
s = p.addSlide(); base(s);
title(s, 'Admin: kelola beasiswa', 'CRUD + toggle draf/terbit — draf tidak terlihat mahasiswa');
s.addImage({ path: SS+'admin-beasiswa.png', x:0.7, y:1.8, w:11.9, h:5.35, sizing:{ type:'contain', w:11.9, h:5.35 } });
s.addNotes('Demo: tambah beasiswa baru, isi syarat, simpan, terbitkan.');

// ===== 9. Keamanan & kualitas =====
s = p.addSlide(); base(s);
title(s, 'Keamanan & kualitas');
const qa = [
  ['Middleware role', 'Halaman admin hanya admin; halaman mahasiswa hanya mahasiswa — diuji 403.'],
  ['Registrasi terjaga', 'Hanya email @student.ar-raniry.ac.id; role selalu mahasiswa dari server.'],
  ['Validasi ketat', 'semester_min ≤ semester_max; NIM unik; prodi dari daftar tetap; tenggat & status wajib.'],
  ['28 feature test', 'Semua hijau: auth, akses role, CRUD, filter, scoring, profil.'],
];
qa.forEach((t, i) => {
  const x = i%2===0 ? 0.7 : 6.85, y = 1.95 + Math.floor(i/2)*1.95;
  s.addShape(p.ShapeType.roundRect, { x, y, w:5.8, h:1.65, rectRadius:0.12, fill:{ color: i===3?C.tint:'F8FAFC' }, line:{ color:C.line, width:1 } });
  s.addText(t[0], { x:x+0.35, y:y+0.2, w:5.1, h:0.45, fontSize:15.5, bold:true, color:C.ink, fontFace:font, margin:0 });
  s.addText(t[1], { x:x+0.35, y:y+0.7, w:5.15, h:0.85, fontSize:12, color:C.soft, fontFace:font, margin:0 });
});
s.addNotes('Bila ditanya dosen soal keamanan, tunjuk baris ini.');

// ===== 10. Penutup =====
s = p.addSlide(); base(s, true);
s.addShape(p.ShapeType.roundRect, { x:-2, y:4.5, w:8, h:6, rectRadius:2.5, fill:{ color:C.indigoDark, transparency:55 }, rotate:12 });
s.addText('Satu pintu beasiswa UIN Ar-Raniry', { x:0.85, y:1.1, w:11.5, h:0.9, fontSize:38, bold:true, color:'FFFFFF', fontFace:font, margin:0 });
s.addText('Informasi rapi · filter relevan · rekomendasi yang bisa dijelaskan.',
  { x:0.85, y:2.15, w:10.5, h:0.6, fontSize:16, color:'C7D2FE', fontFace:font, margin:0 });
const st = [['10', 'beasiswa demo'], ['28', 'feature test hijau'], ['3', 'tabel berelasi'], ['2', 'role + middleware']];
st.forEach((q, i) => {
  const x = 0.85 + i*3.0;
  s.addText(q[0], { x, y:3.3, w:2.7, h:1.0, fontSize:54, bold:true, color:'FFFFFF', fontFace:font, margin:0 });
  s.addText(q[1], { x, y:4.35, w:2.7, h:0.6, fontSize:13, color:'A5B4FC', fontFace:font, margin:0 });
});
s.addText('Terima kasih — siap untuk demo langsung.', { x:0.85, y:6.3, w:10, h:0.5, fontSize:16, italic:true, color:'E0E7FF', fontFace:font, margin:0 });
s.addNotes('Tutup dengan angka kepatuhan dan buka sesi demo.');

p.writeFile({ fileName: 'C:/laragon/www/siprak/docs/Presentasi-SIBEKU.pptx' }).then(f => console.log('WROTE', f));
