<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaRplSeeder extends Seeder
{
    /**
     * Data 211 akun siswa RPL SMKN 1 Bantul Tahun Pelajaran 2026/2027 (X, XI, XII RPL 1 & 2).
     * Seluruh akun baru dibuat dalam status nonaktif (menunggu aktivasi oleh Admin)
     * dengan profil kosongan & wajib ganti password setelah aktivasi.
     *
     * @var list<array{nisn: string, name: string, kelas: string}>
     */
    public const SISWA_LIST = [
        // X RPL 1
        ['nisn' => '18910', 'name' => 'Allif Mukhlis Setyawan', 'kelas' => 'X RPL 1'],
        ['nisn' => '18911', 'name' => 'Alub Massyafany Taba Prasaja', 'kelas' => 'X RPL 1'],
        ['nisn' => '18912', 'name' => 'Angger Raka Putra Sadewa', 'kelas' => 'X RPL 1'],
        ['nisn' => '18913', 'name' => 'Arka Maulana', 'kelas' => 'X RPL 1'],
        ['nisn' => '18914', 'name' => 'Arnawa Berliana Wicaksono', 'kelas' => 'X RPL 1'],
        ['nisn' => '18915', 'name' => 'Azka Kurnia Cakrawangsa', 'kelas' => 'X RPL 1'],
        ['nisn' => '18916', 'name' => 'Bagas Slamet Nuryanto', 'kelas' => 'X RPL 1'],
        ['nisn' => '18917', 'name' => 'Banu Zaki Arkana Said', 'kelas' => 'X RPL 1'],
        ['nisn' => '18918', 'name' => 'Biyanca Shalsabella', 'kelas' => 'X RPL 1'],
        ['nisn' => '18919', 'name' => 'Damar Bagus Prasetya', 'kelas' => 'X RPL 1'],
        ['nisn' => '18920', 'name' => 'Dary Daffa Mutawally', 'kelas' => 'X RPL 1'],
        ['nisn' => '18921', 'name' => 'Davin Surya Algusta', 'kelas' => 'X RPL 1'],
        ['nisn' => '18922', 'name' => 'Dayeeta Zahwa Asysyifa', 'kelas' => 'X RPL 1'],
        ['nisn' => '18923', 'name' => 'De Damaian Hati Anaku', 'kelas' => 'X RPL 1'],
        ['nisn' => '18924', 'name' => 'Erina Ghina Rasendria', 'kelas' => 'X RPL 1'],
        ['nisn' => '18925', 'name' => 'Fadhil Ramadhan', 'kelas' => 'X RPL 1'],
        ['nisn' => '18926', 'name' => 'Farkhan Rojulun Najah', 'kelas' => 'X RPL 1'],
        ['nisn' => '18927', 'name' => 'Fatimah Khoirunnisa\'', 'kelas' => 'X RPL 1'],
        ['nisn' => '18928', 'name' => 'Girasta Adis Maulana Sani', 'kelas' => 'X RPL 1'],
        ['nisn' => '18929', 'name' => 'Hafshah', 'kelas' => 'X RPL 1'],
        ['nisn' => '18930', 'name' => 'Hanafi Novian Budiana', 'kelas' => 'X RPL 1'],
        ['nisn' => '18931', 'name' => 'Lang Istiklal Romadhon Satritama', 'kelas' => 'X RPL 1'],
        ['nisn' => '18932', 'name' => 'Maulana Insan Arkananta', 'kelas' => 'X RPL 1'],
        ['nisn' => '18933', 'name' => 'Maylani Nur Olivia Putri', 'kelas' => 'X RPL 1'],
        ['nisn' => '18934', 'name' => 'Meisa Nur Hidayah', 'kelas' => 'X RPL 1'],
        ['nisn' => '18935', 'name' => 'Muhammad Saeful Risky', 'kelas' => 'X RPL 1'],
        ['nisn' => '18936', 'name' => 'Naila Alzena Lakeisha', 'kelas' => 'X RPL 1'],
        ['nisn' => '18937', 'name' => 'Naura Zakia Silvania', 'kelas' => 'X RPL 1'],
        ['nisn' => '18938', 'name' => 'Pandega Adil Prabaswara', 'kelas' => 'X RPL 1'],
        ['nisn' => '18939', 'name' => 'Raditya Jagad Pratama', 'kelas' => 'X RPL 1'],
        ['nisn' => '18940', 'name' => 'Raffa Cahya Maulana', 'kelas' => 'X RPL 1'],
        ['nisn' => '18941', 'name' => 'Rafif Hilmy', 'kelas' => 'X RPL 1'],
        ['nisn' => '18942', 'name' => 'Rezki Irfan Addnin', 'kelas' => 'X RPL 1'],
        ['nisn' => '18943', 'name' => 'Ridwan Khoiril Ihsan', 'kelas' => 'X RPL 1'],
        ['nisn' => '18944', 'name' => 'Salman Dwi Andhika', 'kelas' => 'X RPL 1'],
        ['nisn' => '18945', 'name' => 'Wahyu Agung Rizqi Pambudi', 'kelas' => 'X RPL 1'],

        // X RPL 2
        ['nisn' => '18946', 'name' => 'Aisha Kirana Putri', 'kelas' => 'X RPL 2'],
        ['nisn' => '18947', 'name' => 'Alisya Hasna Kayyisa', 'kelas' => 'X RPL 2'],
        ['nisn' => '18948', 'name' => 'Aloysius Difano Eka Putra', 'kelas' => 'X RPL 2'],
        ['nisn' => '18949', 'name' => 'Annisa Firdausi', 'kelas' => 'X RPL 2'],
        ['nisn' => '18950', 'name' => 'Aryana Khoirunnada', 'kelas' => 'X RPL 2'],
        ['nisn' => '18951', 'name' => 'Aslam Al Husaibi', 'kelas' => 'X RPL 2'],
        ['nisn' => '18952', 'name' => 'Atik Indah Puji Astuti', 'kelas' => 'X RPL 2'],
        ['nisn' => '18953', 'name' => 'Bima Samudra', 'kelas' => 'X RPL 2'],
        ['nisn' => '18954', 'name' => 'Darin Royya Fatiha', 'kelas' => 'X RPL 2'],
        ['nisn' => '18955', 'name' => 'Dewi Mahdum Nur Affandi', 'kelas' => 'X RPL 2'],
        ['nisn' => '18956', 'name' => 'Faaz Zakee Pradita', 'kelas' => 'X RPL 2'],
        ['nisn' => '18957', 'name' => 'Faiz Nur Musthofa', 'kelas' => 'X RPL 2'],
        ['nisn' => '18958', 'name' => 'Fawwaz Xavi Athallah', 'kelas' => 'X RPL 2'],
        ['nisn' => '18959', 'name' => 'Fayza Zulfa Felisha', 'kelas' => 'X RPL 2'],
        ['nisn' => '18960', 'name' => 'Fierouz Emireddin Affan', 'kelas' => 'X RPL 2'],
        ['nisn' => '18961', 'name' => 'Fizzy Andi Putra', 'kelas' => 'X RPL 2'],
        ['nisn' => '18962', 'name' => 'Khatta Fatkhu Mukhlisin', 'kelas' => 'X RPL 2'],
        ['nisn' => '18963', 'name' => 'Marquest Andriel Jamlean', 'kelas' => 'X RPL 2'],
        ['nisn' => '18964', 'name' => 'Muhammad Irfanuddin Ar-Rafif', 'kelas' => 'X RPL 2'],
        ['nisn' => '18965', 'name' => 'Muhammad Khoirul Azzam', 'kelas' => 'X RPL 2'],
        ['nisn' => '18966', 'name' => 'Muhammad Nur Cahyono', 'kelas' => 'X RPL 2'],
        ['nisn' => '18967', 'name' => 'Muhammad Zaki Ridho', 'kelas' => 'X RPL 2'],
        ['nisn' => '18968', 'name' => 'Najib Muhsin Raziqin', 'kelas' => 'X RPL 2'],
        ['nisn' => '18969', 'name' => 'Nandana Syafiq Romadhon', 'kelas' => 'X RPL 2'],
        ['nisn' => '18970', 'name' => 'Nararya Krishna Dhamma Teja Samaya', 'kelas' => 'X RPL 2'],
        ['nisn' => '18971', 'name' => 'Nazjla Pharez Deshara', 'kelas' => 'X RPL 2'],
        ['nisn' => '18972', 'name' => 'Noventa Rizky Putra', 'kelas' => 'X RPL 2'],
        ['nisn' => '18973', 'name' => 'Rafi Nashir Amrullah', 'kelas' => 'X RPL 2'],
        ['nisn' => '18974', 'name' => 'Rafif Aulia Ghifari', 'kelas' => 'X RPL 2'],
        ['nisn' => '18975', 'name' => 'Rafindra Zaidan Zidnafan', 'kelas' => 'X RPL 2'],
        ['nisn' => '18976', 'name' => 'Raihan Lutfiardi Habibie', 'kelas' => 'X RPL 2'],
        ['nisn' => '18977', 'name' => 'Rizaqi Surya Putra', 'kelas' => 'X RPL 2'],
        ['nisn' => '18978', 'name' => 'Ryco Aditya Herlambang', 'kelas' => 'X RPL 2'],
        ['nisn' => '18979', 'name' => 'Syifa Syahida Ramadhani', 'kelas' => 'X RPL 2'],
        ['nisn' => '18980', 'name' => 'Ulfa Umania Aghil', 'kelas' => 'X RPL 2'],
        ['nisn' => '18981', 'name' => 'Zharif Alfa Zhilal', 'kelas' => 'X RPL 2'],

        // XI RPL 1
        ['nisn' => '18332', 'name' => 'Alief Saktiawan Prananda', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18333', 'name' => 'Arya Saputra Nugraha', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18334', 'name' => 'Azka Chirza Saifani Chasan', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18335', 'name' => 'Dafa Fadhila Dzikri', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18336', 'name' => 'Dafa Muhammad Sulistyo', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18338', 'name' => 'Dini Nur Meilia', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18339', 'name' => 'Fahrezy Ramadinansya', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18340', 'name' => 'Fairuz Adam Rizqulah', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18341', 'name' => 'Faiz Ibnu Majid', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18342', 'name' => 'Fandy Miftakhul Zanuar', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18343', 'name' => 'Fassa Hutama Nurrofiqi', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18344', 'name' => 'Hasan Nur Adhi Wibowo', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18345', 'name' => 'Hilal Nabiil Mukhtar Prasetya', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18346', 'name' => 'Kalis Lintang Pradipta', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18347', 'name' => 'Khansa Maysun Zuhayr', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18348', 'name' => 'Kusumastuti Endah Retnadi', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18349', 'name' => 'Labib Arafat', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18350', 'name' => 'Laili Nur Azizah', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18351', 'name' => 'Maden Haryo Wicaksono', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18352', 'name' => 'Muhammad Aziz Nugroho', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18353', 'name' => 'Muhammad Fahmi Muqorrobin', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18354', 'name' => 'Muhammad Raditya Aqso Hikmawan', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18355', 'name' => 'Muhammad Tsaqif Abdulloh', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18356', 'name' => 'Nafiza Bilqis Syarifah', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18357', 'name' => 'Paty Helmy Tamami Lamadira', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18358', 'name' => 'Resty Budi Lestari', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18359', 'name' => 'Rifky Dhafa Putra Triwardhana', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18360', 'name' => 'Rifqi Nata Kalbu Shafwan', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18361', 'name' => 'Rindra Putra Agustin', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18362', 'name' => 'Rishafy Askha Septama', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18363', 'name' => 'Sabhinaya Aisha Saraswati', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18364', 'name' => 'Syakira Nawa Ayyasy', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18365', 'name' => 'Syandana Reska Josawa', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18366', 'name' => 'Winasis Prasojo', 'kelas' => 'XI RPL 1'],
        ['nisn' => '18367', 'name' => 'Zakian Akbar Maulana', 'kelas' => 'XI RPL 1'],

        // XI RPL 2
        ['nisn' => '18368', 'name' => 'Adam Musyaffa Tamam', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18369', 'name' => 'Ahmad Fi\'Il Muzaki', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18370', 'name' => 'Ahmad Muhaimin Efendi', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18371', 'name' => 'Aji Alifianto', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18372', 'name' => 'Alvin Rahmatulloh', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18373', 'name' => 'Alya Setya Purnama', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18374', 'name' => 'Arvin Zada Aditama', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18375', 'name' => 'Bagas Adrean Pratama', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18376', 'name' => 'Benadio Rifat Annur', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18377', 'name' => 'Beryl Hamizan Rabbani', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18378', 'name' => 'Bintang Zalfa Khaerunnisa', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18379', 'name' => 'Cahya Rizky Dhimas Pratama', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18380', 'name' => 'Chesha Octavivia Qhasyaah', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18381', 'name' => 'Daffa Vicry Widodo', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18382', 'name' => 'Deswinta Dwi Anggraeni', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18383', 'name' => 'Dimas Ahmad Darmawan', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18384', 'name' => 'Harits Akmal', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18385', 'name' => 'Hasan Yahya Imtihan', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18386', 'name' => 'Kenzie Khaalish Aryasatya', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18387', 'name' => 'Khairul Isnan Almahdi', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18388', 'name' => 'Muhammad \'Afifi \'Abdurrozaq', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18389', 'name' => 'Muhammad Azka Fairuzy', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18390', 'name' => 'Muhammad Rizky Adytia', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18391', 'name' => 'Muhhammad Thorif Setya Nugraha', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18392', 'name' => 'Ning Hatmisari Qodariah', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18393', 'name' => 'Nurhaliza Putri Utami', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18394', 'name' => 'Rafi Arrasyid', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18395', 'name' => 'Rakha Syarifu Khairulloh', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18396', 'name' => 'Rama Aditya Raihan', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18397', 'name' => 'Rangga Dwi Wasesa', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18398', 'name' => 'Reza Damasta', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18399', 'name' => 'Rezon Maulana Rajendra', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18400', 'name' => 'Septiana Amelia Maharani', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18401', 'name' => 'Yasuko Raysa Sanjaya', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18402', 'name' => 'Yazid Ilmany', 'kelas' => 'XI RPL 2'],
        ['nisn' => '18403', 'name' => 'Yohanes Alfaro Saputra', 'kelas' => 'XI RPL 2'],

        // XII RPL 1
        ['nisn' => '17756', 'name' => 'Abid Muhammad Rasyid', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17757', 'name' => 'Alfian Yofa Setya Budi', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17758', 'name' => 'Alifa Fatihaturrohmah', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17759', 'name' => 'Ammar Faturrahman', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17761', 'name' => 'Daffa Atha Musyaffa', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17762', 'name' => 'Deswinta Cayla Rahma', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17763', 'name' => 'Dewi Handayani Nur Halimah', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17764', 'name' => 'Fabian Irsyad Pratama', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17765', 'name' => 'Fahriza Ahmad', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17766', 'name' => 'Fikri Nur Cavan Rijal', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17767', 'name' => 'Ghulam Iqbal Arrauf', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17768', 'name' => 'Imam Budiyono', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17769', 'name' => 'Jericho Devon Putra Santoso', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17770', 'name' => 'Luhitha Septia Ramadhani', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17771', 'name' => 'Maudya Fathiya Azzahra', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17772', 'name' => 'Maulani Charlie Gustavi', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17773', 'name' => 'Miftahul Ramadhan', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17774', 'name' => 'Muhammad Adib Fathurrohman', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17775', 'name' => 'Muhammad Aditya Chandra', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17776', 'name' => 'Muhammad Akmal Farandi', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17777', 'name' => 'Muhammad Azzam Nur Rosyid Putra Laksono', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17778', 'name' => 'Muhammad Bramasena Prasetyo', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17779', 'name' => 'Muhammad Rafi Alhabib', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17780', 'name' => 'Muhammad Rafiuddin Akram', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17781', 'name' => 'Muhammad Wildan Faqih Syahputra', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17782', 'name' => 'Muhammad Zawaatul Afnaan', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17783', 'name' => 'Nadhif Zhava Alhavis', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17784', 'name' => 'Rafasha Fawwaz Hakim', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17785', 'name' => 'Raihan Ankaa Fadil Alfatih', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17786', 'name' => 'Reno Cahya Hutama', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17789', 'name' => 'Rizky Ardiansyah', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17790', 'name' => 'Satria Yudhatama', 'kelas' => 'XII RPL 1'],
        ['nisn' => '17791', 'name' => 'Syifa Evelyna Khansa', 'kelas' => 'XII RPL 1'],

        // XII RPL 2
        ['nisn' => '17792', 'name' => 'Aditya Prasetyo Wibowo', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17793', 'name' => 'Ahmad Priandoko', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17794', 'name' => 'Anggi Andika', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17795', 'name' => 'Anjas Marcelino Yudhistira', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17796', 'name' => 'Arrasyd Nanda Fairuz', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17797', 'name' => 'Arya Satria Wicaksono', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17798', 'name' => 'Azizan Hanif Yusron', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17799', 'name' => 'Bima Revan Saputra', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17800', 'name' => 'Christophorus Paschalis Tangguh Satria Nugraha', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17801', 'name' => 'Daffa Nur Dzakiy', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17802', 'name' => 'Dani Arsyad Razak', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17803', 'name' => 'Dirya Aska Ghani Wibowo', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17804', 'name' => 'Esa Nur\'Udzri Yunan Arifianto', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17805', 'name' => 'Fadhilah Marele Saputro', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17806', 'name' => 'Faiz Baraka Putra', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17807', 'name' => 'Fandy Marvellino', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17808', 'name' => 'Fernanda Denia Eka Saputra', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17809', 'name' => 'Ganggas Yogaswara', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17810', 'name' => 'Genta Nilam Prana', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17811', 'name' => 'Hanan Fairuuz Musyaffa', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17812', 'name' => 'Mahendy Farrel Al Farauq', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17813', 'name' => 'Mahirsya Bhanu Adyatma', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17814', 'name' => 'Muhammad Azfa Fikroniy', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17816', 'name' => 'Muhammad Nayaka Dafa Abyan', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17817', 'name' => 'Muhyiyuddin Afif Luthfiansyah', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17818', 'name' => 'N Rupaka Matahari', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17819', 'name' => 'Refand Gracias Natanael Lumban Tobing', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17820', 'name' => 'Reifan Putra Pratama', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17821', 'name' => 'Rezky Aditya', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17822', 'name' => 'Shaquille Hafids Amada', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17823', 'name' => 'Timothy Hugo Manihuruk', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17824', 'name' => 'Uzzi Kurniantoro', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17825', 'name' => 'Virdan Devananto', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17826', 'name' => 'Zaqi Alfiansyah', 'kelas' => 'XII RPL 2'],
        ['nisn' => '17827', 'name' => 'Zhafran Radita Dhiyaulhaq', 'kelas' => 'XII RPL 2'],
    ];

    public function run(): void
    {
        // Hapus akun dummy Siswa RPL (Uji Coba) jika masih ada di database
        User::withTrashed()
            ->where('nisn', '0061234567')
            ->orWhere('email', 'siswa@rpl.sch.id')
            ->forceDelete();

        // Sinkronkan password Admin & Guru dari .env jika dikonfigurasi
        if ($adminPassword = config('auth.seed.admin_password')) {
            User::where('email', config('auth.seed.admin_email', 'admin@rpl.sch.id'))->update([
                'password' => Hash::make($adminPassword),
            ]);
        }
        if ($guruPassword = config('auth.seed.guru_password')) {
            User::where('email', config('auth.seed.guru_email', 'guru@rpl.sch.id'))->update([
                'password' => Hash::make($guruPassword),
            ]);
        }

        $siswaPassword = config('auth.seed.siswa_password') ?: Str::password(16);
        $defaultPasswordHash = Hash::make($siswaPassword);

        foreach (self::SISWA_LIST as $item) {
            $nisn = $item['nisn'];
            $name = $item['name'];
            $kelas = $item['kelas'];
            $jurusan = User::extractJurusanFromKelas($kelas) ?? 'RPL';
            $defaultUsername = Str::slug($name) ?: 'siswa-'.$nisn;

            $existing = User::withTrashed()->where('nisn', $nisn)->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }

                $updates = [
                    'name' => $name,
                    'role' => 'siswa',
                    'kelas' => $kelas,
                    'jurusan' => $jurusan,
                    'username' => $existing->username ?: $defaultUsername,
                ];

                // Hapus email placeholder lama agar akun tetap kosongan
                if ($existing->email && str_ends_with(mb_strtolower($existing->email), '@siswa.rpl.sch.id')) {
                    $updates['email'] = null;
                }

                $existing->update($updates);
            } else {
                // Pastikan username unik
                $username = $defaultUsername;
                $counter = 1;
                while (User::withTrashed()->where('username', $username)->exists()) {
                    $username = $defaultUsername.'-'.$counter++;
                }

                User::create([
                    'name' => $name,
                    'nisn' => $nisn,
                    'kelas' => $kelas,
                    'jurusan' => $jurusan,
                    'username' => $username,
                    'email' => null,
                    'password' => $defaultPasswordHash,
                    'must_change_password' => true,
                    'role' => 'siswa',
                    'status' => 'inactive',
                    'email_verified_at' => null,
                ]);
            }
        }

        if ($this->command) {
            $this->command->info('Siswa RPL seeded ('.count(self::SISWA_LIST).' akun siswa, default nonaktif menunggu aktivasi)');
        }
    }
}
