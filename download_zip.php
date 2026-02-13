<?php
include "config/koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // Ambil data berita
    $query = mysqli_query($koneksi, "SELECT * FROM tb_berita WHERE id_berita='$id'");
    $d = mysqli_fetch_array($query);
    
    if($d){
        // Bersihkan judul buat nama file biar gak error
        $judul_file = preg_replace('/[^a-zA-Z0-9]/', '_', $d['judul']); 
        $nama_zip = "Berita_" . $judul_file . ".zip";
        
        // Lokasi gambar
        $gambar = $d['gambar'];
        $path_gambar = "assets/uploads/" . $gambar;
        
        // Buat Object Zip
        $zip = new ZipArchive();
        
        // Buat file temporary di folder temp sistem
        $temp_file = tempnam(sys_get_temp_dir(), 'zip');
        
        if ($zip->open($temp_file, ZipArchive::CREATE) === TRUE) {
            
            // A. MASUKKAN FILE TEKS (Artikel)
            $konten_txt = "JUDUL: " . strtoupper($d['judul']) . "\r\n";
            $konten_txt .= "TANGGAL: " . $d['tanggal'] . "\r\n";
            $konten_txt .= "--------------------------------------------------\r\n\r\n";
            // strip_tags buat ilangin kode HTML (<p>, <br>) biar rapi di Notepad
            $konten_txt .= strip_tags(str_replace('<br />', "\n", $d['isi'])); 
            
            $zip->addFromString('artikel.txt', $konten_txt);
            
            // B. MASUKKAN FILE GAMBAR (Jika ada)
            if(file_exists($path_gambar) && !empty($gambar)){
                $zip->addFile($path_gambar, $gambar);
            }
            
            $zip->close();
            
            // C. PROSES DOWNLOAD
            header('Content-Type: application/zip');
            header('Content-disposition: attachment; filename='.$nama_zip);
            header('Content-Length: ' . filesize($temp_file));
            readfile($temp_file);
            
            // Hapus file temporary setelah didownload
            unlink($temp_file);
        } else {
            echo "Gagal membuat file ZIP. Pastikan ekstensi php_zip aktif di XAMPP.";
        }
    } else {
        echo "Berita tidak ditemukan.";
    }
}
?>