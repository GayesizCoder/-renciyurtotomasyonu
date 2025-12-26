<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İzin Düzenle</title>
    <style>
        body { font-family: sans-serif; background-color: #f9f9f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .kutu { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; margin-top: 0; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 15px; background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #0056b3; }
        .iptal { display: block; text-align: center; margin-top: 10px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="kutu">
    <h2>İzni Düzenle</h2>
    
    <form action="<?php echo site_url('otomasyon/izin_guncelle'); ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $izin->id; ?>">

        <label>Başlangıç Tarihi:</label>
        <input type="date" name="baslangic" value="<?php echo $izin->baslangic_tarihi; ?>" required>

        <label>Bitiş Tarihi:</label>
        <input type="date" name="bitis" value="<?php echo $izin->bitis_tarihi; ?>" required>

        <label>Adres:</label>
        <textarea name="adres" rows="3" required><?php echo $izin->adres; ?></textarea>

        <label>Açıklama:</label>
        <input type="text" name="aciklama" value="<?php echo $izin->aciklama; ?>">

        <button type="submit">Değişiklikleri Kaydet</button>
        <a href="<?php echo site_url('otomasyon/ogrenci_paneli'); ?>" class="iptal">Vazgeç</a>
    </form>
</div>

</body>
</html>