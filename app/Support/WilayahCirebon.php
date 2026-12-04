<?php

namespace App\Support;

class WilayahCirebon
{
    /**
     * Master Data 40 Kecamatan dan seluruh Desa/Kelurahan di Kabupaten Cirebon
     * Sesuai data resmi Kementerian Dalam Negeri & Wikipedia Kabupaten Cirebon
     */
    public static function getAll(): array
    {
        return [
            'Arjawinangun' => [
                'Arjawinangun', 'Bulak', 'Geyongan', 'Jungjang', 'Jungjang Wetan',
                'Karangsambung', 'Kebonturi', 'Rawagatel', 'Sende', 'Tegalgubug', 'Tegalgubug Lor',
            ],
            'Astanajapura' => [
                'Astanajapura', 'Buntet', 'Japura Kidul', 'Japurabakti', 'Kanci',
                'Kanci Kulon', 'Kendal', 'Mertapada Kulon', 'Mertapada Wetan', 'Munjul', 'Sidamulya',
            ],
            'Babakan' => [
                'Babakan', 'Babakangebang', 'Bojonggebang', 'Cangkuang', 'Gembongan',
                'Gembonganmekar', 'Karangwangun', 'Kudukeras', 'Kudumulya', 'Pakusamben',
                'Serang Kulon', 'Serang Wetan', 'Sumber Kidul', 'Sumber Lor',
            ],
            'Beber' => [
                'Beber', 'Ciawigajah', 'Cikancas', 'Cipinang', 'Halimpu',
                'Kondangsari', 'Patapan', 'Sindanghayu', 'Sindangkasih', 'Wanayasa',
            ],
            'Ciledug' => [
                'Bojongnegara', 'Ciledug Kulon', 'Ciledug Lor', 'Ciledug Tengah', 'Ciledug Wetan',
                'Damarguna', 'Jatiseeng', 'Jatiseeng Kidul', 'Leuweunggajah', 'Tenjomaya',
            ],
            'Ciwaringin' => [
                'Babakan', 'Bringin', 'Budur', 'Ciwaringin', 'Galagamba',
                'Gintung Kidul', 'Gintung Tengah', 'Gintungranjeng',
            ],
            'Depok' => [
                'Cikeduk', 'Depok', 'Getasan', 'Karangwangi', 'Kasugengan Kidul',
                'Kasugengan Lor', 'Keduanan', 'Kejuden', 'Warugede', 'Warujaya',
                'Warukawung', 'Waruroyom',
            ],
            'Dukupuntang' => [
                'Balad', 'Bobos', 'Cangkoak', 'Cikalahang', 'Cipanas',
                'Cisaat', 'Dukupuntang', 'Girinata', 'Kedongdong Kidul', 'Kepunduan',
                'Mandala', 'Sindangjawa', 'Sindangmekar',
            ],
            'Gebang' => [
                'Dompyong Kulon', 'Dompyong Wetan', 'Gagasari', 'Gebang', 'Gebangilir',
                'Gebangkulon', 'Gebangmekar', 'Gebangudik', 'Kalimaro', 'Kalimekar',
                'Kalipasung', 'Melakasari', 'Pelayangan',
            ],
            'Gegesik' => [
                'Bayalangu Kidul', 'Bayalangu Lor', 'Gegesik Kidul', 'Gegesik Kulon',
                'Gegesik Lor', 'Gegesik Wetan', 'Jagapura Kidul', 'Jagapura Kulon',
                'Jagapura Lor', 'Jagapura Wetan', 'Kedungdalem', 'Panunggul', 'Sibubut', 'Slendra',
            ],
            'Gempol' => [
                'Cikeusal', 'Cupang', 'Gempol', 'Kedungbunder', 'Kempek',
                'Palimanan Barat', 'Walahar', 'Winong',
            ],
            'Greged' => [
                'Durajaya', 'Greged', 'Gumulunglebak', 'Gumulungtonggoh', 'Jatipancur',
                'Kamarang', 'Kamarang Lebak', 'Lebakmekar', 'Nanggela', 'Sindangkempeng',
            ],
            'Gunungjati' => [
                'Adidharma', 'Astana', 'Babadan', 'Buyut', 'Grogol',
                'Jadimulya', 'Jatimerta', 'Kalisapu', 'Klayan', 'Mayung',
                'Mertasinga', 'Pasindangan', 'Sambeng', 'Sirnabaya', 'Wanakaya',
            ],
            'Jamblang' => [
                'Bakung Kidul', 'Bakung Lor', 'Bojong Lor', 'Bojong Wetan',
                'Jamblang', 'Orimalang', 'Sitiwinangun', 'Wangunharja',
            ],
            'Kaliwedi' => [
                'Guwa Kidul', 'Guwa Lor', 'Kalideres', 'Kaliwedi Kidul',
                'Kaliwedi Lor', 'Prajawinangun Kulon', 'Prajawinangun Wetan', 'Ujungsemi', 'Wargabinangun',
            ],
            'Kapetakan' => [
                'Bungko', 'Bungko Lor', 'Dukuh', 'Grogol', 'Kapetakan',
                'Karangkendal', 'Kertasura', 'Pegagan Kidul', 'Pegagan Lor',
            ],
            'Karangsembung' => [
                'Kalimeang', 'Karangmalang', 'Karangmekar', 'Karangsembung',
                'Karangsuwung', 'Karangtengah', 'Kubangkarang', 'Tambelang',
            ],
            'Karangwareng' => [
                'Blender', 'Jatipiring', 'Karanganyar', 'Karangasem', 'Karangwangi',
                'Karangwareng', 'Kubangdeleg', 'Seuseupan', 'Sumurkondang',
            ],
            'Kedawung' => [
                'Kalikoa', 'Kedawung', 'Kedungdawa', 'Kedungjaya', 'Kertawinangun',
                'Pilangsari', 'Sutawinangun', 'Tuk',
            ],
            'Klangenan' => [
                'Bangodua', 'Danawinangun', 'Jemaras Kidul', 'Jemaras Lor',
                'Klangenan', 'Kreyo', 'Pekantingan', 'Serang', 'Slangit',
            ],
            'Lemahabang' => [
                'Asem', 'Belawa', 'Cipeujeuh Kulon', 'Cipeujeuh Wetan', 'Lemahabang',
                'Lemahabang Kulon', 'Leuwidingding', 'Picungpugur', 'Sarajaya', 'Sigong',
                'Sindanglaut', 'Tuk Karangsuwung', 'Wangkelang',
            ],
            'Losari' => [
                'Ambulu', 'Astanalanggar', 'Barisan', 'Kalirahayu', 'Kalisari',
                'Losari Kidul', 'Losari Lor', 'Mulyasari', 'Panggangsari', 'Tawangsari',
            ],
            'Mundu' => [
                'Bandengan', 'Banjarwangunan', 'Citemu', 'Luwung', 'Mundumesigit',
                'Mundupesisir', 'Pamengkang', 'Penpen', 'Setupatok', 'Sinarancang',
                'Suci', 'Waruduwur',
            ],
            'Pabedilan' => [
                'Babakan Losari', 'Babakan Losari Lor', 'Dukuhwidara', 'Kalibuntu',
                'Kalimukti', 'Pabedilan Kaler', 'Pabedilan Kidul', 'Pabedilan Kulon',
                'Pabedilan Wetan', 'Pasuruan', 'Sidaresmi', 'Silihasih', 'Tersana',
            ],
            'Pabuaran' => [
                'Hulubanteng', 'Hulubanteng Lor', 'Jatirenggang', 'Pabuaran Kidul',
                'Pabuaran Lor', 'Pabuaran Wetan', 'Sukadana',
            ],
            'Palimanan' => [
                'Balerante', 'Beberan', 'Cengkuang', 'Ciawi', 'Cilukrak',
                'Kepuh', 'Lungbenda', 'Palimanan Timur', 'Panongan', 'Pegagan',
                'Semplo', 'Tegalkarang',
            ],
            'Pangenan' => [
                'Astanamukti', 'Bendungan', 'Beringin', 'Ender', 'Getrakmoyan',
                'Japura Lor', 'Pangarengan', 'Pangenan', 'Rawaurip',
            ],
            'Panguragan' => [
                'Gujeg', 'Kalianyar', 'Karanganyar', 'Kroya', 'Lemahtamba',
                'Panguragan', 'Panguragan Kulon', 'Panguragan Lor', 'Panguragan Wetan',
            ],
            'Pasaleman' => [
                'Cigobang', 'Cigobangwangi', 'Cilengkrang', 'Cilengkranggirang',
                'Pasaleman', 'Tanjunganom', 'Tonjong',
            ],
            'Plered' => [
                'Cangkring', 'Gamel', 'Kaliwulu', 'Panembahan', 'Pangkalan',
                'Sarabau', 'Tegalsari', 'Trusmi Kulon', 'Trusmi Wetan', 'Wotgali',
            ],
            'Plumbon' => [
                'Bodelor', 'Bodesari', 'Cempaka', 'Danamulya', 'Gombang',
                'Karangasem', 'Karangmulya', 'Kebarepan', 'Kedungsana', 'Lurah',
                'Marikangen', 'Pamijahan', 'Pasanggrahan', 'Plumbon', 'Purbawinangun',
            ],
            'Sedong' => [
                'Karangwuni', 'Kertawangun', 'Panambangan', 'Panongan', 'Panongan Lor',
                'Putat', 'Sedong Kidul', 'Sedong Lor', 'Winduhaji', 'Windujaya',
            ],
            'Sumber' => [
                'Matangaji', 'Sidawangi', 'Babakan', 'Gegunung', 'Kaliwadas',
                'Kemantren', 'Kenanga', 'Pasalakan', 'Pejambon', 'Perbutulan',
                'Sendang', 'Sumber', 'Tukmudal', 'Watubelah',
            ],
            'Suranenggala' => [
                'Karangreja', 'Keraton', 'Muara', 'Purwawinangun', 'Surakarta',
                'Suranenggala', 'Suranenggala Kidul', 'Suranenggala Kulon', 'Suranenggala Lor',
            ],
            'Susukan' => [
                'Bojong Kulon', 'Bunder', 'Gintung Lor', 'Jatianom', 'Jatipura',
                'Kedongdong', 'Kejiwan', 'Luwungkencana', 'Susukan', 'Tangkil',
                'Ujunggebang', 'Wiyong',
            ],
            'Susukanlebak' => [
                'Ciawiasih', 'Ciawijapura', 'Curug', 'Curug Wetan', 'Kaligawe',
                'Kaligawe Wetan', 'Karangmanggu', 'Pasawahan', 'Sampih', 'Susukanagung',
                'Susukanlebak', 'Susukantonggoh', 'Wilulang',
            ],
            'Talun' => [
                'Cempaka', 'Ciperna', 'Cirebon Girang', 'Kecomberan', 'Kepongpongan',
                'Kerandon', 'Kubang', 'Sampiran', 'Sarwadadi', 'Wanasaba Kidul', 'Wanasaba Lor',
            ],
            'Tengahtani' => [
                'Astapada', 'Battembat', 'Dawuan', 'Gesik', 'Kalibaru',
                'Kalitengah', 'Kemlakagede', 'Palir',
            ],
            'Waled' => [
                'Ambit', 'Cibogo', 'Cikulak', 'Cikulak Kidul', 'Cisaat',
                'Ciuyah', 'Gunungsari', 'Karangsari', 'Mekarsari', 'Waledasem',
                'Waleddesa', 'Waledkota',
            ],
            'Weru' => [
                'Karangsari', 'Kertasari', 'Megu Cilik', 'Megu Gede', 'Setu Kulon',
                'Setu Wetan', 'Tegalwangi', 'Weru Kidul', 'Weru Lor',
            ],
        ];
    }

    /**
     * Dapatkan daftar 40 nama kecamatan
     */
    public static function getKecamatanList(): array
    {
        return array_keys(self::getAll());
    }

    /**
     * Dapatkan daftar desa berdasarkan kecamatan
     */
    public static function getDesaByKecamatan(string $kecamatan): array
    {
        $all = self::getAll();

        return $all[$kecamatan] ?? [];
    }
}
