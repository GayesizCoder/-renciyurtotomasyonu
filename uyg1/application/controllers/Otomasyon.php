<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Otomasyon extends CI_Controller {

    // 1. Site açılınca bu çalışır: Giriş ekranını gösterir
    public function index() {
        $this->load->view('giris_view');
    }

    // 2. Form gönderilince burası çalışır
    public function giris_kontrol() {
        // Formdan gelen verileri alalım
        $kadi = $this->input->post('kadi');
        $sifre = $this->input->post('sifre');

        // Veritabanında bu kullanıcı var mı?
        $sorgu = $this->db->get_where('kullanicilar', array(
            'kullanici_adi' => $kadi, 
            'sifre' => $sifre
        ));
        
        $kullanici = $sorgu->row(); // Sonucu satır olarak al

        if ($kullanici) {
            // Şifre doğru! Bilgileri oturuma (session) yazalım.
            $session_data = array(
                'id' => $kullanici->id,
                'ad' => $kullanici->ad_soyad,
                'rol' => $kullanici->rol,
                'giris_yapildi' => TRUE
            );
            $this->session->set_userdata($session_data);

            // Kim olduğuna göre sayfasına gönderelim
            if ($kullanici->rol == 'admin') {
                redirect('otomasyon/yonetici_paneli');
            } else {
                redirect('otomasyon/ogrenci_paneli');
            }
        } else {
            // Hatalı giriş
            echo "Hatalı Kullanıcı Adı veya Şifre! <a href='".base_url()."'>Geri Dön</a>";
        }
    }

    // --- ŞİMDİLİK BOŞ SAYFALAR (Hata vermesin diye) ---
    
    
        // 5. YÖNETİCİ PANELİ (GÜNCELLENMİŞ HALİ)
    public function yonetici_paneli() {
        // Sadece admin girebilir
        if (!$this->session->userdata('giris_yapildi') || $this->session->userdata('rol') != 'admin') {
            redirect('otomasyon');
        }

        // İzinleri çekerken, kimin istediğini görmek için kullanicilar tablosuyla birleştiriyoruz (JOIN)
        $this->db->select('izinler.*, kullanicilar.ad_soyad');
        $this->db->from('izinler');
        $this->db->join('kullanicilar', 'kullanicilar.id = izinler.ogrenci_id');
        $this->db->order_by('izinler.id', 'DESC'); // En yeniler en üstte
        $veriler['tum_izinler'] = $this->db->get()->result();

        $this->load->view('yonetici_view', $veriler);
    }

    // 6. ONAYLA / REDDET İŞLEMİ
    public function izin_durum($id, $durum) {
        // Güvenlik kontrolü
        if (!$this->session->userdata('giris_yapildi') || $this->session->userdata('rol') != 'admin') {
            redirect('otomasyon');
        }

        // Gelen durum verisi geçerli mi? (Güvenlik)
        if ($durum == 'onaylandi' || $durum == 'reddedildi') {
            $this->db->where('id', $id);
            $this->db->update('izinler', array('durum' => $durum));
        }

        // Panele geri dön
        redirect('otomasyon/yonetici_paneli');
    }
    

 
        // 3. ÖĞRENCİ PANELİ (GÜNCELLENMİŞ HALİ)
    public function ogrenci_paneli() {
        // Oturum açmamışsa veya yetkisi öğrenci değilse kovuyoruz (Güvenlik)
        if (!$this->session->userdata('giris_yapildi') || $this->session->userdata('rol') != 'ogrenci') {
            redirect('otomasyon');
        }
        
        // Giriş yapan öğrencinin ID'sini alalım
        $ogr_id = $this->session->userdata('id');

        // Bu öğrencinin veritabanındaki eski izinlerini çekelim
        // "izinler" tablosunda "ogrenci_id"si bizimkine eşit olanları getir
        $veriler['izin_gecmisi'] = $this->db
            ->where('ogrenci_id', $ogr_id)
            ->order_by('id', 'DESC') // En son aldığını en üstte göster
            ->get('izinler')
            ->result();
        
        // Sayfayı yükle ve verileri gönder
        $this->load->view('ogrenci_view', $veriler);
    }

    // 4. İZİN KAYDETME İŞLEMİ (YENİ)
    public function izin_kaydet() {
        // Güvenlik kontrolü
        if (!$this->session->userdata('giris_yapildi')) redirect('otomasyon');

        // Formdan gelen verileri paketleyelim
        $data = array(
            'ogrenci_id'       => $this->session->userdata('id'),
            'baslangic_tarihi' => $this->input->post('baslangic'),
            'bitis_tarihi'     => $this->input->post('bitis'),
            'adres'            => $this->input->post('adres'),
            'aciklama'         => $this->input->post('aciklama'),
            'durum'            => 'bekliyor' // Varsayılan olarak bekliyor olsun
        );

        // Veritabanına ekle
        $this->db->insert('izinler', $data);

        // Tekrar panele dön
        redirect('otomasyon/ogrenci_paneli');
    
    }
    
    public function cikis() {
        $this->session->sess_destroy();
        redirect('otomasyon');
    }
    // 7. İZİN SİLME (ÖĞRENCİ İÇİN)
    public function izin_sil($id) {
        // Güvenlik: Giriş yapmamışsa at
        if (!$this->session->userdata('giris_yapildi')) redirect('otomasyon');

        $ogr_id = $this->session->userdata('id');

        // GÜVENLİK KONTROLÜ (Çok Önemli!)
        // 1. Silinecek izin ID'si
        // 2. İzin gerçekten bu öğrenciye mi ait? (Başkası linki yazıp silemesin)
        // 3. Durumu sadece 'bekliyor' ise silinsin (Onaylanmışı silemesin)
        
        $this->db->where('id', $id);
        $this->db->where('ogrenci_id', $ogr_id);
        $this->db->where('durum', 'bekliyor');
        $this->db->delete('izinler');

        // Geri dön
        redirect('otomasyon/ogrenci_paneli');
    }
    // 8. DÜZENLEME SAYFASINI AÇ
    public function izin_duzenle($id) {
        // Güvenlik
        if (!$this->session->userdata('giris_yapildi')) redirect('otomasyon');

        $ogr_id = $this->session->userdata('id');

        // Sadece kendi ve 'bekliyor' olan izni çek
        $izin = $this->db->get_where('izinler', array(
            'id' => $id, 
            'ogrenci_id' => $ogr_id,
            'durum' => 'bekliyor'
        ))->row();

        // Eğer izin bulunamazsa (veya onaylanmışsa) geri at
        if (!$izin) {
            redirect('otomasyon/ogrenci_paneli');
        }

        $data['izin'] = $izin;
        $this->load->view('duzenle_view', $data);
    }

    // 9. GÜNCELLEME İŞLEMİNİ YAP
    public function izin_guncelle() {
        if (!$this->session->userdata('giris_yapildi')) redirect('otomasyon');

        $id = $this->input->post('id');
        $ogr_id = $this->session->userdata('id');

        // Güvenlik: Gerçekten 'bekliyor' durumunda mı diye tekrar kontrol et
        $kontrol = $this->db->get_where('izinler', array('id'=>$id, 'ogrenci_id'=>$ogr_id, 'durum'=>'bekliyor'))->row();

        if ($kontrol) {
            $data = array(
                'baslangic_tarihi' => $this->input->post('baslangic'),
                'bitis_tarihi'     => $this->input->post('bitis'),
                'adres'            => $this->input->post('adres'),
                'aciklama'         => $this->input->post('aciklama')
            );
            
            $this->db->where('id', $id);
            $this->db->update('izinler', $data);
        }

        redirect('otomasyon/ogrenci_paneli');
    }
}