<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetici Paneli</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f0f2f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { color: #333; margin: 0; }
        .btn-cikis { background: #dc3545; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        /* Butonlar */
        .btn { padding: 5px 10px; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
        .btn-onay { background-color: #28a745; }
        .btn-red { background-color: #dc3545; }
        .btn:hover { opacity: 0.8; }

        /* Durum Etiketleri */
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; color: white; }
        .bg-bekliyor { background-color: #ffc107; color: black; }
        .bg-onaylandi { background-color: #28a745; }
        .bg-reddedildi { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Yurt Yönetim Paneli</h2>
        <div>
            <span style="margin-right: 15px;">Sn. <?php echo $this->session->userdata('ad'); ?></span>
            <a href="<?php echo site_url('otomasyon/cikis'); ?>" class="btn-cikis">Çıkış Yap</a>
        </div>
    </div>

    <h3>İzin Talepleri</h3>
    
    <?php if (empty($tum_izinler)) { ?>
        <p>Henüz hiç izin talebi yok.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Öğrenci Adı</th>
                    <th>Tarihler</th>
                    <th>Adres & Açıklama</th>
                    <th>Durum</th>
                    <th width="150">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tum_izinler as $izin) { ?>
                <tr>
                    <td><?php echo $izin->ad_soyad; ?></td>
                    <td>
                        <?php echo $izin->baslangic_tarihi; ?> <br>
                        <?php echo $izin->bitis_tarihi; ?>
                    </td>
                    <td>
                        <strong>Adres:</strong> <?php echo $izin->adres; ?><br>
                        <small>Not: <?php echo $izin->aciklama; ?></small>
                    </td>
                    <td>
                        <span class="badge bg-<?php echo $izin->durum; ?>">
                            <?php echo strtoupper($izin->durum); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($izin->durum == 'bekliyor') { ?>
                            <a href="<?php echo site_url('otomasyon/izin_durum/'.$izin->id.'/onaylandi'); ?>" class="btn btn-onay">Onayla</a>
                            <a href="<?php echo site_url('otomasyon/izin_durum/'.$izin->id.'/reddedildi'); ?>" class="btn btn-red">Reddet</a>
                        <?php } else { ?>
                            - İşlem Yapıldı -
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