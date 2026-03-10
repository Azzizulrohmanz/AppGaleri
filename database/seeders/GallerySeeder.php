<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserCustom;
use App\Models\Album;
use App\Models\Foto;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use Illuminate\Support\Facades\Hash;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Users
        $user1 = UserCustom::create([
            'username' => 'john_photo',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'John Photographer',
            'alamat' => 'Jl. Merdeka No. 123, Bandung',
        ]);

        $user2 = UserCustom::create([
            'username' => 'sarah_lens',
            'email' => 'sarah@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Sarah Lensmaker',
            'alamat' => 'Jl. Gatot Subroto No. 45, Jakarta',
        ]);

        $user3 = UserCustom::create([
            'username' => 'mike_camera',
            'email' => 'mike@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Mike Cameraman',
            'alamat' => 'Jl. Ahmad Yani No. 78, Surabaya',
        ]);

        // Create Albums for User 1
        $album1 = Album::create([
            'nama_album' => 'Liburan ke Bali',
            'deskripsi' => 'Koleksi foto-foto indah selama liburan ke Pulau Bali. Menangkap keindahan alam, budaya, dan kehidupan masyarakat Bali.',
            'tanggal_dibuat' => '2026-01-15',
            'user_id' => $user1->user_id,
        ]);

        $album2 = Album::create([
            'nama_album' => 'Fotografi Alam',
            'deskripsi' => 'Koleksi fotografi landscape dan alam yang menakjubkan dari berbagai lokasi di Indonesia.',
            'tanggal_dibuat' => '2026-01-20',
            'user_id' => $user1->user_id,
        ]);

        // Create Albums for User 2
        $album3 = Album::create([
            'nama_album' => 'Portrait Studio',
            'deskripsi' => 'Koleksi potret profesional yang saya ambil di studio dengan lighting yang sempurna.',
            'tanggal_dibuat' => '2026-02-01',
            'user_id' => $user2->user_id,
        ]);

        $album4 = Album::create([
            'nama_album' => 'Street Photography',
            'deskripsi' => 'Dokumentasi kehidupan sehari-hari di jalanan kota dengan perspektif berbeda.',
            'tanggal_dibuat' => '2026-02-10',
            'user_id' => $user2->user_id,
        ]);

        // Create Fotos for Album 1
        $foto1 = Foto::create([
            'judul_foto' => 'Sunrise di Pantai Kuta',
            'deskripsi_foto' => 'Matahari terbit yang spektakuler di Pantai Kuta dengan refleksi cahaya di pasir.',
            'lokasi_file' => 'storage/fotos/sunrise_kuta.jpg',
            'tanggal_unggah' => '2026-01-15',
            'album_id' => $album1->album_id,
            'user_id' => $user1->user_id,
        ]);

        $foto2 = Foto::create([
            'judul_foto' => 'Pura Tanah Lot',
            'deskripsi_foto' => 'Tampilan indah Pura Tanah Lot yang ikonik saat sore hari dengan ombak yang indah.',
            'lokasi_file' => 'storage/fotos/pura_tanah_lot.jpg',
            'tanggal_unggah' => '2026-01-16',
            'album_id' => $album1->album_id,
            'user_id' => $user1->user_id,
        ]);

        $foto3 = Foto::create([
            'judul_foto' => 'Sawah Terasering',
            'deskripsi_foto' => 'Keindahan sawah terasering hijau di daerah pegunungan dengan sinar matahari pagi.',
            'lokasi_file' => 'storage/fotos/sawah_terasering.jpg',
            'tanggal_unggah' => '2026-01-20',
            'album_id' => $album2->album_id,
            'user_id' => $user1->user_id,
        ]);

        $foto4 = Foto::create([
            'judul_foto' => 'Gunung Berapi',
            'deskripsi_foto' => 'Pemandangan Gunung yang megah dengan puncak tertutup awan.',
            'lokasi_file' => 'storage/fotos/gunung_berapi.jpg',
            'tanggal_unggah' => '2026-01-22',
            'album_id' => $album2->album_id,
            'user_id' => $user1->user_id,
        ]);

        // Create Fotos for Album 3
        $foto5 = Foto::create([
            'judul_foto' => 'Potret Wanita Cantik',
            'deskripsi_foto' => 'Potret profesional seorang wanita dengan makeup natural dan pencahayaan soft.',
            'lokasi_file' => 'storage/fotos/potret_wanita.jpg',
            'tanggal_unggah' => '2026-02-01',
            'album_id' => $album3->album_id,
            'user_id' => $user2->user_id,
        ]);

        $foto6 = Foto::create([
            'judul_foto' => 'Potret Pria Casual',
            'deskripsi_foto' => 'Fotografer pria dengan gaya casual dan ekspresi natural di studio.',
            'lokasi_file' => 'storage/fotos/potret_pria.jpg',
            'tanggal_unggah' => '2026-02-02',
            'album_id' => $album3->album_id,
            'user_id' => $user2->user_id,
        ]);

        // Create Fotos for Album 4
        $foto7 = Foto::create([
            'judul_foto' => 'Keramaian Pasar Tradisional',
            'deskripsi_foto' => 'Aktivitas jual beli yang ramai di pasar tradisional pada pagi hari.',
            'lokasi_file' => 'storage/fotos/pasar_tradisional.jpg',
            'tanggal_unggah' => '2026-02-10',
            'album_id' => $album4->album_id,
            'user_id' => $user2->user_id,
        ]);

        $foto8 = Foto::create([
            'judul_foto' => 'Anak-Anak Bermain',
            'deskripsi_foto' => 'Dokumentasi anak-anak yang bermain dan tersenyum bahagia di jalanan.',
            'lokasi_file' => 'storage/fotos/anak_bermain.jpg',
            'tanggal_unggah' => '2026-02-12',
            'album_id' => $album4->album_id,
            'user_id' => $user2->user_id,
        ]);

        // Create Comments
        KomentarFoto::create([
            'isi_komentar' => 'Foto yang menakjubkan! Cahaya mataharinya sempurna.',
            'tanggal_komentar' => '2026-01-16',
            'foto_id' => $foto1->foto_id,
            'user_id' => $user2->user_id,
        ]);

        KomentarFoto::create([
            'isi_komentar' => 'Komposisi yang bagus! Kerja terbaik mu.',
            'tanggal_komentar' => '2026-01-17',
            'foto_id' => $foto1->foto_id,
            'user_id' => $user3->user_id,
        ]);

        KomentarFoto::create([
            'isi_komentar' => 'Suasana tradisional yang kental, dokumentasi yang bagus!',
            'tanggal_komentar' => '2026-02-11',
            'foto_id' => $foto7->foto_id,
            'user_id' => $user1->user_id,
        ]);

        // Create Likes
        LikeFoto::create([
            'foto_id' => $foto1->foto_id,
            'user_id' => $user2->user_id,
            'tanggal_like' => '2026-01-16',
        ]);

        LikeFoto::create([
            'foto_id' => $foto1->foto_id,
            'user_id' => $user3->user_id,
            'tanggal_like' => '2026-01-17',
        ]);

        LikeFoto::create([
            'foto_id' => $foto2->foto_id,
            'user_id' => $user2->user_id,
            'tanggal_like' => '2026-01-18',
        ]);

        LikeFoto::create([
            'foto_id' => $foto3->foto_id,
            'user_id' => $user2->user_id,
            'tanggal_like' => '2026-01-21',
        ]);

        LikeFoto::create([
            'foto_id' => $foto3->foto_id,
            'user_id' => $user3->user_id,
            'tanggal_like' => '2026-01-22',
        ]);

        LikeFoto::create([
            'foto_id' => $foto5->foto_id,
            'user_id' => $user1->user_id,
            'tanggal_like' => '2026-02-02',
        ]);

        LikeFoto::create([
            'foto_id' => $foto7->foto_id,
            'user_id' => $user1->user_id,
            'tanggal_like' => '2026-02-11',
        ]);

        LikeFoto::create([
            'foto_id' => $foto7->foto_id,
            'user_id' => $user3->user_id,
            'tanggal_like' => '2026-02-12',
        ]);

        $this->command->info('Gallery seeder berhasil dijalankan!');
    }
}
