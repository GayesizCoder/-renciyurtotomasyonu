<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Öğrenci Paneli</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f9f9f9; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .btn-cikis { background: #dc3545; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; }
        
        /* Form Stilleri */
        form { background: #e9ecef; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 15px; background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        
        /* Tablo Stilleri */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #343a40; color: white; }
        
        /* Durum Renkleri */
        .bekliyor { color: orange; font-weight: bold; }
        .onaylandi { color: green; font-weight: bold; }
        .reddedildi { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Hoşgeldin, <?php echo $this->session->userdata('ad'); ?></h2>
        <a href="<?php echo site_url('otomasyon/cikis'); ?>" class="btn-cikis">Güvenli Çıkış</a>
    </div>

    <h3>Yeni İzin İste</h3>
    <form action="<?php echo site_url('otomasyon/izin_kaydet'); ?>" method="post">
        <label>Başlangıç Tarihi:</label>
        <input type="date" name="baslangic" required>

        <label>Bitiş Tarihi:</label>
        <input type="date" name="bitis" required>

        <label>Gideceğin Adres:</label>
        <textarea name="adres" rows="2" required></textarea>

        <label>Açıklama (Opsiyonel):</label>
        <input type="text" name="aciklama" placeholder="Örn: Aile ziyareti">

        <button type="submit">İzin Talebini Gönder</button>
    </form>

    <hr style="margin: 30px 0;">

    <h3>Geçmiş İzinlerin</h3>
    <?php if (empty($izin_gecmisi)) { ?>
        <p>Henüz hiç izin talebin yok.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Tarih Aralığı</th>
                    <th>Adres</th>
                    <th>Açıklama</th>
                    <th>Durum</th>
                    <th>İşlem</th> 
                </tr>
            </thead>
            <tbody>
                <?php foreach ($izin_gecmisi as $izin) { ?>
                <tr>
                    <td><?php echo $izin->baslangic_tarihi; ?> / <?php echo $izin->bitis_tarihi; ?></td>
                    <td><?php echo $izin->adres; ?></td>
                    <td><?php echo $izin->aciklama; ?></td>
                    <td>
                        <span class="<?php echo $izin->durum; ?>">
                            <?php echo strtoupper($izin->durum); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($izin->durum == 'bekliyor') { ?>
                            
                            <a href="<?php echo site_url('otomasyon/izin_duzenle/'.$izin->id); ?>" 
                               style="color: blue; text-decoration: none; font-weight: bold; margin-right: 10px;">
                               [Düzenle]
                            </a>

                            <a href="<?php echo site_url('otomasyon/izin_sil/'.$izin->id); ?>" 
                               onclick="return confirm('Bu izni silmek istediğine emin misin?');"
                               style="color: red; text-decoration: none; font-weight: bold;">
                               [X] Sil
                            </a>

                        <?php } else { ?>
                            <span style="color: #999; font-size: 12px;">İşlem Yok</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>

</body>
</html>