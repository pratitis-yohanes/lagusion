<?php

namespace Database\Seeders;

use App\Models\Song;
use Illuminate\Database\Seeder;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        $songs = [
            [
                'number' => 1, 'title' => 'Di Hadapan Hadirat-Mu', 'category_id' => 1, 'verse_count' => 3, 'bible_reference' => 'Mazmur 95:6',
                'lyrics' => "Bait 1:\nDi hadapan hadirat-Mu\nKami umat-Mu menyembah\nDengan hati yang rendah\nMeninggikan nama-Mu\n\nBait 2:\nDi hadapan hadirat-Mu\nKami umat-Mu memuji\nDengan segenap hati\nMengagungkan nama-Mu\n\nBait 3:\nDi hadapan hadirat-Mu\nKami umat-Mu bersyukur\nDengan segala syukur\nMemuliakan nama-Mu"
            ],
            [
                'number' => 2, 'title' => 'Hai Segenap Ciptaan Tuhan', 'category_id' => 1, 'verse_count' => 4, 'bible_reference' => 'Mazmur 148:1-5',
                'lyrics' => "Bait 1:\nHai segenap ciptaan Tuhan\nPujilah Khalik surgawi\nHai matahari dan bulan\nPujilah Dia s'lalu\n\nKoor:\nPujilah! Pujilah!\nHai pujilah Dia!\n\nBait 2:\nHai angin dan awan-awan\nPujilah Khalik surgawi\nHai pagi dan petang hari\nPujilah Dia s'lalu\n\nBait 3:\nHai air yang mengalir jernih\nPujilah Khalik surgawi\nHai api yang menyala terang\nPujilah Dia s'lalu\n\nBait 4:\nHai segenap umat manusia\nPujilah Khalik surgawi\nHai Bapa, Putra, Roh Kudus\nPujilah Dia s'lalu"
            ],
            [
                'number' => 3, 'title' => 'Tuhan Allah Hadir', 'category_id' => 1, 'verse_count' => 3, 'bible_reference' => 'Habakuk 2:20',
                'lyrics' => "Bait 1:\nTuhan Allah hadir\nMarilah menyembah\nDengan takut dan hormat\nDi hadapan-Nya\nTuhan Allah hadir\nDiam dan tenang\nDi dalam hati yang suci\n\nBait 2:\nTuhan Allah hadir\nBiarlah di dalam kita\nSegalanya memuji Dia\nSeluruh hidup kita\nJadi persembahan yang hidup\nBagi Dia selalu\n\nBait 3:\nTuhan Allah hadir\nHari ini juga\nBiarlah kita menyembah\nDengan roh dan kebenaran\nTuhan Allah hadir\nPuji nama-Nya"
            ],
            [
                'number' => 4, 'title' => 'Puji Tuhan Allah', 'category_id' => 1, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nPuji Tuhan Allah\nYang Mahakuasa\nRaja kemuliaan\nPujilah nama-Nya\n\nBait 2:\nPuji Tuhan Allah\nYang penuh rahmat\nS'lalu melindungi\nUmat yang percaya\n\nBait 3:\nPuji Tuhan Allah\nSelama-lamanya\nSegala kemuliaan\nBagi nama-Nya"
            ],
            [
                'number' => 5, 'title' => 'Kasih Surga yang Terindah', 'category_id' => 1, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nKasih surga yang terindah\nTurun ke dunia ini\nMenyentuh hatiku yang rindu\nDengan kasih yang sejati\n\nKoor:\nKasih-Mu yang terindah\nMelebihi segalanya\nTiada yang menandingi\nKasih Tuhan surgawi\n\nBait 2:\nKasih surga yang terindah\nMembawa damai sentosa\nDi dalam kehidupanku\nSelama-lamanya\n\nBait 3:\nKasih surga yang terindah\nKunyanyikan selamanya\nDi dalam hidup dan mati\nKasih-Mu teguh s'lalu"
            ],
            [
                'number' => 6, 'title' => 'Tuhan Raja di Sion', 'category_id' => 1, 'verse_count' => 2,
                'lyrics' => "Bait 1:\nTuhan Raja di Sion\nBesar dan ditinggikan\nDi atas segala bangsa\nNama-Nya yang kudus\n\nBait 2:\nKuasa Raja yang adil\nMencintai kebenaran\nDia yang telah menegakkan\nKeadilan di Yakub"
            ],
            [
                'number' => 7, 'title' => 'Kita Berhimpun', 'category_id' => 1, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nKita berhimpun di rumah Tuhan\nDengan sukacita dan nyanyian\nMemuji nama-Nya yang besar\nDengan segenap hati\n\nBait 2:\nKita berhimpun bersama-sama\nDalam kasih persaudaraan\nBersatu dalam satu iman\nSatu pengharapan\n\nBait 3:\nKita berhimpun menyembah Dia\nYang layak menerima puji\nKemuliaan bagi-Nya s'lalu\nSelama-lamanya"
            ],
            [
                'number' => 8, 'title' => 'Sembahlah Tuhan', 'category_id' => 1, 'verse_count' => 2,
                'lyrics' => "Bait 1:\nSembahlah Tuhan\nDalam keindahan kekudusan\nSembahlah Tuhan\nDengan rasa hormat dan takut\n\nBait 2:\nSembahlah Tuhan\nDengan segenap hatimu\nSembahlah Tuhan\nSelama hidupmu"
            ],
            [
                'number' => 9, 'title' => 'Hai Kristen Nyanyilah', 'category_id' => 1, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nHai Kristen nyanyilah\nPuji akan Tuhan\nNyanyikan lagu baru\nBagi Dia selalu\n\nBait 2:\nHai Kristen nyanyilah\nDengan riang gembira\nKarna Tuhan yang besar\nMenyertai kita selalu\n\nBait 3:\nHai Kristen nyanyilah\nSampai akhir zaman\nSampai kita bertemu\nDi negeri yang mulia"
            ],
            [
                'number' => 10, 'title' => 'Betapa Teguhnya', 'category_id' => 1, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nBetapa teguhnya dasar yang diletakkan\nBagi iman orang kudus kepada Tuhan\nApa lagi yang hendak dikatakan\nDari yang sudah difirmankan\n\nBait 2:\nJanganlah takut hai kawan kecil\nYang menerima anugerah Tuhan\nKarna di Sion teguh dan kekal\nDasar keselamatan\n\nBait 3:\nPujilah Tuhan hai jiwa-jiwaku\nDan segala yang di dalamku\nPujilah nama-Nya yang kudus\nSelama-lamanya"
            ],
            [
                'number' => 13, 'title' => 'Suci, Suci, Suci', 'category_id' => 1, 'verse_count' => 4, 'bible_reference' => 'Yesaya 6:3',
                'lyrics' => "Bait 1:\nSuci, suci, suci\nTuhan yang Mahakuasa\nPagi-pagi kami memuji\nNama-Mu yang mulia\n\nBait 2:\nSuci, suci, suci\nSemua orang kudus\nMenyembah dan memuji\nTuhan yang Mahasuci\n\nBait 3:\nSuci, suci, suci\nWalau gelap menutupi\nWalau manusia berdosa\nTak melihat kemuliaan-Mu\n\nBait 4:\nSuci, suci, suci\nTuhan yang Mahakuasa\nSegala karya-Mu memuji\nNama-Mu yang mulia"
            ],
            [
                'number' => 55, 'title' => 'Hai Jiwaku Pujilah Tuhan', 'category_id' => 2, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nHai jiwaku pujilah Tuhan\nDan ingatlah akan segala kebaikan-Nya\nYang mengampuni segala dosamu\nYang menyembuhkan segala penyakitmu\n\nBait 2:\nTuhan itu penyayang dan pengasih\nPanjang sabar dan berlimpah kasih setia\nTidak selalu menuntut\nTidak untuk selama-lamanya Ia murka\n\nBait 3:\nSeperti bapa sayang anak-anaknya\nDemikian Tuhan sayang orang yang takut pada-Nya\nSebab Dia tahu apa yang dibuat kita\nDia ingat bahwa kita ini debu"
            ],
            [
                'number' => 80, 'title' => 'Yesus Kasih Sungguh Indah', 'category_id' => 3, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nYesus kasih sungguh indah\nIndah, sungguh indah\nYesus kasih sungguh indah\nO, sungguh indah!\n\nKoor:\nMakin lama makin indah\nMakin indah, sungguh indah\nMakin lama makin indah\nO, kasih-Nya!\n\nBait 2:\nYesus kasih tiada tara\nTiada tara, sungguh nyata\nYesus kasih tiada tara\nO, sungguh nyata!\n\nBait 3:\nYesus kasih takkan berubah\nTakkan berubah, tetap teguh\nYesus kasih takkan berubah\nO, tetap teguh!"
            ],
            [
                'number' => 100, 'title' => 'Hai Dengar Kabar Kesukaan', 'category_id' => 3, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nHai dengar kabar kesukaan\nYesus lahir di Betlehem\nDengan bintang yang cemerlang\nMenerangi jalan-Nya\n\nKoor:\nMulia, mulia bagi Tuhan\nDi tempat yang Mahatinggi\nDamai sejahtera di bumi\nBagi manusia\n\nBait 2:\nPara gembala di padang\nMendengar nyanyian malaikat\nMengabarkan keselamatan\nBagi seluruh dunia\n\nBait 3:\nMari kita pergi juga\nMenyembah Raja yang lahir\nMempersembahkan hati kita\nKepada Dia s'lalu"
            ],
            [
                'number' => 145, 'title' => 'Roh Kudus Turunlah', 'category_id' => 4, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nRoh Kudus turunlah\nDi dalam hatiku\nBersihkan dan sucikan\nSeluruh hidupku\n\nBait 2:\nRoh Kudus nyalakanlah\nApi cinta-Mu\nDi dalam hatiku\nYang rindu pada-Mu\n\nBait 3:\nRoh Kudus pimpinlah\nJalan hidupku\nAgar senantiasa\nKuikuti kehendak-Mu"
            ],
            [
                'number' => 165, 'title' => 'Firman-Mu Pelita', 'category_id' => 5, 'verse_count' => 3, 'bible_reference' => 'Mazmur 119:105',
                'lyrics' => "Bait 1:\nFirman-Mu pelita\nBagi kakiku\nDan terang bagi jalanku\nBiarlah aku berjalan\nDi dalam terang-Mu\n\nBait 2:\nFirman-Mu kebenaran\nYang teguh berdiri\nSelama-lamanya\nTidak akan berlalu\nWalau langit dan bumi berlalu\n\nBait 3:\nFirman-Mu makananku\nSetiap hari\nYang menguatkan jiwaku\nBiarlah hatiku selalu\nRindu pada Firman-Mu"
            ],
            [
                'number' => 200, 'title' => 'Berdiri Teguh Gereja', 'category_id' => 6, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nBerdiri teguh gereja\nDi atas dasar yang kukuh\nYesus Kristus Tuhannya\nDasar yang tak tergoyahkan\n\nBait 2:\nWalau dunia berubah\nGereja tetap berdiri\nPintu neraka tak mampu\nMenghancurkan umat-Nya\n\nBait 3:\nMari kita bersatu\nDalam kasih Kristus Tuhan\nSatu iman satu pengharapan\nSatu baptisan"
            ],
            [
                'number' => 230, 'title' => 'Kuletakkan Imanku', 'category_id' => 7, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nKuletakkan imanku\nPada Yesus Juruselamatku\nDia benteng pertahananku\nDi waktu senang dan susah\n\nKoor:\nIman, iman\nItulah kemenanganku\nIman, iman\nYang mengalahkan dunia\n\nBait 2:\nKuletakkan imanku\nPada janji-Nya yang teguh\nDia takkan pernah meninggalkan\nUmat yang percaya pada-Nya\n\nBait 3:\nKuletakkan imanku\nSampai akhir hidupku\nDi dalam hidup dan mati\nImanlah kemenanganku"
            ],
            [
                'number' => 280, 'title' => 'Tuhan Dengarkanlah Doaku', 'category_id' => 8, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nTuhan dengarkanlah doaku\nYang kupanjatkan pada-Mu\nDi dalam kesunyian malam\nKurindu hadirat-Mu\n\nBait 2:\nTuhan berikanlah kekuatan\nUntuk menghadapi hari esok\nDi dalam tangan-Mu yang kuat\nKuserahkan hidupku\n\nBait 3:\nTuhan pimpinlah langkahku\nDi jalan yang Kau kehendaki\nBiarlah kehendak-Mu jadi\nDi dalam hidupku s'lalu"
            ],
            [
                'number' => 320, 'title' => 'Kita Harus Memberitakan', 'category_id' => 9, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nKita harus memberitakan\nKabar baik keselamatan\nKepada semua bangsa\nDi seluruh dunia\n\nKoor:\nPergi, pergilah\nBeritakan Injil-Nya\nPergi, pergilah\nSampai ke ujung bumi\n\nBait 2:\nWaktu sudah hampir tiba\nTuaian sudah menguning\nTetapi pekerja sedikit\nMintalah pada Tuhan\n\nBait 3:\nJangan takut dan jangan gentar\nTuhan menyertai kita\nKuasa-Nya cukup bagi kita\nSampai akhir zaman"
            ],
            [
                'number' => 355, 'title' => 'Hari Sabat yang Kudus', 'category_id' => 10, 'verse_count' => 3, 'bible_reference' => 'Keluaran 20:8-11',
                'lyrics' => "Bait 1:\nHari Sabat yang kudus\nHari yang diberkati Tuhan\nPada hari yang ketujuh\nTuhan berhenti bekerja\n\nBait 2:\nHari Sabat yang kudus\nHari perhentian umat-Nya\nMeninggalkan segala pekerjaan\nBeribadah kepada Tuhan\n\nBait 3:\nHari Sabat yang kudus\nTanda perjanjian-Nya\nAntara Tuhan dan umat-Nya\nSelama-lamanya"
            ],
            [
                'number' => 385, 'title' => 'Kubaptis dalam Nama-Nya', 'category_id' => 11, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nKubaptis dalam nama-Nya\nBapa, Putra, dan Roh Kudus\nDikuburkan bersama Kristus\nDan bangkit dalam hidup baru\n\nBait 2:\nKini aku milik Tuhan\nHidup lama telah berlalu\nDalam Kristus segala baru\nKuikuti teladan-Nya\n\nBait 3:\nKubaptis dalam nama-Nya\nDengan tekad yang sungguh teguh\nMengikut Yesus s'panjang hidup\nSampai Dia datang kembali"
            ],
            [
                'number' => 405, 'title' => 'Rumah Tangga yang Bahagia', 'category_id' => 12, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nRumah tangga yang bahagia\nDibangun di atas kasih\nKasih Tuhan yang sejati\nMenjadi dasar yang kukuh\n\nBait 2:\nSuami istri bersatu\nDalam kasih dan kesetiaan\nSaling mengasihi s'lalu\nSeperti Kristus mengasihi\n\nBait 3:\nBiarlah rumah tangga kita\nMenjadi terang dunia\nTempat kasih bertumbuh subur\nDan Tuhan dipermuliakan"
            ],
            [
                'number' => 425, 'title' => 'Yesus Segera Datang', 'category_id' => 13, 'verse_count' => 3, 'bible_reference' => 'Wahyu 22:20',
                'lyrics' => "Bait 1:\nYesus segera datang\nDi awan-awan yang mulia\nDengan kuasa dan kemuliaan\nMenjemput umat-Nya\n\nKoor:\nDatanglah, datanglah\nTuhan Yesus datanglah\nKami rindu melihat-Mu\nDi awan yang mulia\n\nBait 2:\nSangkakala akan berbunyi\nOrang mati akan bangkit\nDan kita yang masih hidup\nDiubahkan dalam sekejap\n\nBait 3:\nMaka bersiaplah selalu\nBerjaga-jagalah s'lalu\nKarna tidak ada yang tahu\nHari dan saat kedatangan-Nya"
            ],
            [
                'number' => 465, 'title' => 'Di Negeri yang Indah', 'category_id' => 14, 'verse_count' => 3,
                'lyrics' => "Bait 1:\nDi negeri yang indah\nDi tanah yang baru\nKita akan tinggal bersama\nDengan Tuhan selalu\n\nKoor:\nIndah, sungguh indah\nNegeri surgawi\nTempat yang disediakan\nBagi umat yang setia\n\nBait 2:\nTidak ada lagi air mata\nTidak ada lagi dukacita\nSegala sesuatu dijadikan baru\nOleh Tuhan kita\n\nBait 3:\nDi negeri yang indah\nKita akan bernyanyi\nLagu kemenangan s'lalu\nBagi Anak Domba"
            ],
            [
                'number' => 500, 'title' => 'Tuhan Berkatilah', 'category_id' => 15, 'verse_count' => 2, 'bible_reference' => 'Bilangan 6:24-26',
                'lyrics' => "Bait 1:\nTuhan berkatilah kami\nDan peliharalah kami\nTuhan sinarilah kami\nDan berilah kami damai\n\nBait 2:\nTuhan tunjukkanlah kasih-Mu\nKepada kami umat-Mu\nBiarlah berkat-Mu menyertai\nKami sekarang dan s'lalu"
            ],
            [
                'number' => 525, 'title' => 'Amin', 'category_id' => 15, 'verse_count' => 1,
                'lyrics' => "Amin, Amin, Amin\nAmin, Amin, Amin\nAmin"
            ],
        ];

        foreach ($songs as $song) {
            Song::create($song);
        }
    }
}
