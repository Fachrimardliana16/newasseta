<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
use App\Models\MasterSubDepartments;
use App\Support\MasterOptions;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create default department
        $hublangDepartment = MasterDepartments::where('name', 'Bagian Hubungan Langganan')->first();
        $umumDepartment = MasterDepartments::where('name', 'Bagian Umum')->first();
        $keuanganDepartment = MasterDepartments::where('name', 'Bagian Keuangan')->first();
        $teknikDepartment = MasterDepartments::where('name', 'Bagian Teknik')->first();
        $spiDepartment = MasterDepartments::where('name', 'Bagian SPI')->first();
        // cabang
        $jensoedDepartment = MasterDepartments::where('name', 'Cabang Jendral Soedirman')->first();
        $usmanJanatinDepartment = MasterDepartments::where('name', 'Cabang Usman Janatin')->first();
        $ardilawetDepartment = MasterDepartments::where('name', 'Cabang Ardi Lawet')->first();
        $goentoerDjarjonoDepartment = MasterDepartments::where('name', 'Cabang Goentoer Djarjono')->first();
        $kotaBanggaDepartment = MasterDepartments::where('name', 'Cabang Kota Bangga')->first();
        $amdkDepartment = MasterDepartments::where('name', 'Unit AMDK')->first();
        // unit
        $unitkemangkonDepartment = MasterDepartments::where('name', 'Unit IKK Kemangkon')->first();
        $unitbukatejaDepartment = MasterDepartments::where('name', 'Unit IKK Bukateja')->first();
        $unitkarangrejaDepartment = MasterDepartments::where('name', 'Unit IKK Karangreja')->first();
        $unitrembangDepartment = MasterDepartments::where('name', 'Unit IKK Rembang')->first();

        // Get or create default sub department
        // keuangan sub bagian
        $gudangSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Gudang')->first();
        $verifikasiPembukuanSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Verifikasi Pembukuan')->first();
        $anggaranPendapatanSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Anggaran dan Pendapatan')->first();

        // umum sub bagian
        $kepegawaianSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Kepegawaian')->first();
        $kerumahTanggaanSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Kerumah Tanggaan')->first();
        $itSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Informasi Teknologi')->first();
        $kesekretariatanArsipSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Kesekertariatan dan Arsip')->first();
        $hukumHumasSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Hukum dan Humas')->first();

        // teknik sub bagian
        $gisNrwSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian GIS dan NRW')->first();
        $perencanaanLitbangSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Perencanaan dan Litbang')->first();
        $transmisiDistribusiSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Transmisi dan Distribusi')->first();
        $produksiSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Produksi')->first();

        // hublang sub bagian
        $pemasaranSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Pemasaran')->first();
        $pelayananLanggananSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Pelayanan Langganan')->first();
        $bacaMeterSubDepartment = MasterSubDepartments::where('name', 'Sub Bagian Baca Meter')->first();

        // Get positions
        $staffPosition = MasterEmployeePosition::where('name', 'Staff')->first();
        $kasubagPosition = MasterEmployeePosition::where('name', 'Kepala Sub Bagian')->first();
        $kacabPosition = MasterEmployeePosition::where('name', 'Kepala Cabang')->first();
        $kanitPosition = MasterEmployeePosition::where('name', 'Kepala Unit')->first();
        $kabagPosition = MasterEmployeePosition::where('name', 'Kepala Bagian')->first();
        $direksiPosition = MasterEmployeePosition::where('name', 'Direksi')->first();

        $employees = [
            [
                'nippam' => 'EMP000',
                'name' => 'Sugeng, S.T',
                'departments_id' => null,
                'sub_department_id' => null,
                'employee_position_id' => $direksiPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1990-05-15',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'sugeng@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP001',
                'name' => 'Baryono, S.H',
                'departments_id' => null,
                'sub_department_id' => null,
                'employee_position_id' => $direksiPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1990-05-15',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'baryono@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP003',
                'name' => 'Endah Susilowati, S.H',
                'departments_id' => $umumDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kabagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1990-05-15',
                'gender' => 'female',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'endah@pdampurbalingga.co.id',
            ],
            [
                'nippam' => 'EMP004',
                'name' => 'Yuni Setyowati, S.E',
                'departments_id' => $keuanganDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kabagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1988-08-20',
                'gender' => 'female',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'yuni.setyowai@pdampurbalingga.co.id',
            ],
            [
                'nippam' => 'EMP005',
                'name' => 'Widiasmoko, S.T',
                'departments_id' => $teknikDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kabagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1985-03-10',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'widiasmoko@pdampurbalingga.co.id',
            ],
            [
                'nippam' => 'EMP006',
                'name' => 'Triyono',
                'departments_id' => $spiDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kabagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'triyono@pdampubalingga.co.id',
            ],

            [
                'nippam' => 'EMP007',
                'name' => 'Kusumo Satrio Utomo, S.T',
                'departments_id' => $umumDepartment?->id,
                'sub_department_id' => $kerumahTanggaanSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'kusumo@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP008',
                'name' => 'Susi Herawati',
                'departments_id' => $umumDepartment?->id,
                'sub_department_id' => $kesekretariatanArsipSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'female',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'susi@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP009',
                'name' => 'Yuni Nurhayah',
                'departments_id' => $umumDepartment?->id,
                'sub_department_id' => $kepegawaianSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'female',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'yuni@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP010',
                'name' => 'Anggrian Wedha, S.H',
                'departments_id' => $umumDepartment?->id,
                'sub_department_id' => $hukumHumasSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'anggrian@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP011',
                'name' => 'Iwan Infantri, S.E',
                'departments_id' => $keuanganDepartment?->id,
                'sub_department_id' => $anggaranPendapatanSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'iwan@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP012',
                'name' => 'Andjar Iswanto, S.Kom',
                'departments_id' => $keuanganDepartment?->id,
                'sub_department_id' => $verifikasiPembukuanSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'andjar@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP013',
                'name' => 'Destara Arnas',
                'departments_id' => $keuanganDepartment?->id,
                'sub_department_id' => $gudangSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'destara@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP014',
                'name' => 'Imam Toni',
                'departments_id' => $hublangDepartment?->id,
                'sub_department_id' => $pelayananLanggananSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'imamtoni@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP015',
                'name' => 'Agung Cahyadi',
                'departments_id' => $hublangDepartment?->id,
                'sub_department_id' => $bacaMeterSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'agung@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP016',
                'name' => 'Berliana Diah',
                'departments_id' => $hublangDepartment?->id,
                'sub_department_id' => $pemasaranSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'female',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'berliana@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP017',
                'name' => 'Santoso',
                'departments_id' => $teknikDepartment?->id,
                'sub_department_id' => $gisNrwSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'santoso@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP018',
                'name' => 'Sugeng, A.md',
                'departments_id' => $teknikDepartment?->id,
                'sub_department_id' => $perencanaanLitbangSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'sugengamd@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP019',
                'name' => 'Supandi, A.md',
                'departments_id' => $teknikDepartment?->id,
                'sub_department_id' => $produksiSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'supandi@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP020',
                'name' => 'sopandi',
                'departments_id' => $teknikDepartment?->id,
                'sub_department_id' => $transmisiDistribusiSubDepartment?->id,
                'employee_position_id' => $kasubagPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'sopandi@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP021',
                'name' => 'Maun Suseno',
                'departments_id' => $unitkemangkonDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kanitPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'maun@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP022',
                'name' => 'Suyitno',
                'departments_id' => $unitbukatejaDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kanitPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'suyitno@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP023',
                'name' => 'Margono',
                'departments_id' => $unitrembangDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kanitPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'margono@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP024',
                'name' => 'Riyadi',
                'departments_id' => $unitkarangrejaDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kanitPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'riyadi@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP025',
                'name' => 'Sutarman',
                'departments_id' => $jensoedDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kacabPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'sutarman@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP026',
                'name' => 'Teguh Kunjtoro',
                'departments_id' => $ardilawetDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kacabPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'teguh@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP027',
                'name' => 'Adik Purwo',
                'departments_id' => $goentoerDjarjonoDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kacabPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'adik@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP028',
                'name' => 'Rakhmanto, S.St',
                'departments_id' => $usmanJanatinDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kacabPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'rakhmanto@pdampurbalingga.co.id',
            ],

            [
                'nippam' => 'EMP029',
                'name' => 'Tur Tjahtojo',
                'departments_id' => $kotaBanggaDepartment?->id,
                'sub_department_id' => null,
                'employee_position_id' => $kacabPosition?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => '1975-12-01',
                'gender' => 'male',
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => '891706',
                'email' => 'tur@pdampurbalingga.co.id',
            ],
        ];

        $kasiPosition = MasterEmployeePosition::where('name', 'Kepala Seksi')->first();
        $manajerPosition = MasterEmployeePosition::where('name', 'Manajer')->first();

        // Daftar pegawai tambahan: [nama, kunci jabatan, kunci bagian].
        $additionalEmployees = [
            ['ADI SUSANA', 'staff', 'ardi_lawet'],
            ['AFIA WIDODO', 'staff', 'ardi_lawet'],
            ['AFIF FATKUROHMAN', 'staff', 'goentoer'],
            ['AFIF RIYADI', 'staff', 'jendral'],
            ['AJI PURWANTO', 'kasi', 'usman'],
            ['ANAS SUMARYO', 'kasi', 'goentoer'],
            ['ANDIKA ANJAS PRASETYO', 'staff', 'teknik'],
            ['ANDRI FADILAH RAHMAN', 'staff', 'unit_karangreja'],
            ['ANGGORO BAYU A', 'staff', 'umum'],
            ['ARDIN FERNANDA', 'staff', 'teknik'],
            ['ARINA HUDANA SANI', 'staff', 'umum'],
            ['AULIA ALFI MA\'RUF', 'staff', 'umum'],
            ['AYUDIA KANTHI L', 'kasi', 'teknik'],
            ['BAGUS WIJAYA DWIASMARA', 'kasi', 'jendral'],
            ['BAYU SAFARGI', 'staff', 'kota_bangga'],
            ['BOEDI HAPSARI', 'staff', 'ardi_lawet'],
            ['CANDRA RADITYA', 'staff', 'teknik'],
            ['DAMAMI', 'staff', 'umum'],
            ['DHEA OKTAFIANI RINTIARUM', 'staff', 'keuangan'],
            ['DIAN ISLAMI SEPTIANA PURBA', 'staff', 'umum'],
            ['DIMAS PANDU DEWANTO', 'staff', 'hublang'],
            ['EKA SETIAWAN', 'staff', 'umum'],
            ['EKO RUDI PRIYANTO', 'staff', 'kota_bangga'],
            ['EKO SUTIKNO', 'staff', 'kota_bangga'],
            ['EKO WIDIARTO', 'staff', 'teknik'],
            ['EKO WIGIANTORO', 'staff', 'ardi_lawet'],
            ['ELAN MUKTI ZAIN', 'staff', 'unit_kemangkon'],
            ['ENDRO PURWOKO', 'kasubag', 'teknik'],
            ['ERDIONO', 'staff', 'unit_rembang'],
            ['FACHRI MARDLIANA', 'staff', 'umum'],
            ['FAJAR HIDAYAT', 'staff', 'hublang'],
            ['FATHUN', 'staff', 'teknik'],
            ['FITRIA YULIANI', 'kasi', 'kota_bangga'],
            ['GALIH PRASETIA RISANDI', 'staff', 'jendral'],
            ['GESIT VEMPY SAISNA', 'staff', 'teknik'],
            ['HANI FAHYUDI', 'staff', 'kota_bangga'],
            ['HARI SIAM MULYANA', 'staff', 'kota_bangga'],
            ['HARYANTO', 'staff', 'ardi_lawet'],
            ['HENDRA PRAMONO', 'staff', 'unit_kemangkon'],
            ['HENDRO PUJATNO', 'none', 'none'],
            ['HENI MUNFAHIDAH R.', 'staff', 'jendral'],
            ['HERI PURNOMO', 'staff', 'kota_bangga'],
            ['HERMAN', 'staff', 'goentoer'],
            ['IHSAN CAHYO PURNOMO', 'staff', 'teknik'],
            ['IKSANTO', 'staff', 'kota_bangga'],
            ['IMAM RAKHMANTO', 'staff', 'teknik'],
            ['INDRA KUSUMA', 'staff', 'umum'],
            ['INDRA SETIAWAN', 'staff', 'hublang'],
            ['IVAN YULIAN', 'staff', 'usman'],
            ['JANITRA RIFKI FADILLAH', 'staff', 'kota_bangga'],
            ['JANUAR RESTU SAPUTRA', 'staff', 'jendral'],
            ['JODIE KURNIAWAN', 'staff', 'hublang'],
            ['KARSONO', 'staff', 'goentoer'],
            ['KIRMAN', 'staff', 'teknik'],
            ['KURNIA NIKEN', 'staff', 'teknik'],
            ['LULU KAMALINDA', 'none', 'none'],
            ['M.MANSYUR KHOLIQ', 'kasubag', 'umum'],
            ['MAR\'IS AMRULAH', 'kasi', 'ardi_lawet'],
            ['MEIRZA ARIEF KURNIAWAN', 'staff', 'teknik'],
            ['MOCHAMAD FAIZAL', 'staff', 'umum'],
            ['MUHAMMAD MAFTUH IQBAL', 'staff', 'jendral'],
            ['MUNGINSIDI', 'staff', 'teknik'],
            ['NAUFAL AULIA NUR FADILLA', 'staff', 'hublang'],
            ['NAUFAL HAKIM', 'staff', 'hublang'],
            ['NIKI NUR AFIANI', 'staff', 'umum'],
            ['NOVAN AGUS', 'staff', 'kota_bangga'],
            ['NUGRO SARTONO', 'staff', 'keuangan'],
            ['NURKHOLIS', 'staff', 'hublang'],
            ['PARYOTO', 'staff', 'unit_bukateja'],
            ['PONIDI', 'staff', 'goentoer'],
            ['PRATIKNO', 'staff', 'teknik'],
            ['PRIAGUNG WICAKSONO', 'staff', 'spi'],
            ['PRIYONO', 'staff', 'kota_bangga'],
            ['PUPUT FILANDO PRABANDARI', 'staff', 'kota_bangga'],
            ['PURWANTO', 'staff', 'usman'],
            ['RAKHMANTO(A)', 'kasi', 'ardi_lawet'],
            ['RAKUM', 'kasi', 'usman'],
            ['RAMIDIN', 'none', 'none'],
            ['RANDY MEIRISKA LEKSONO A', 'staff', 'keuangan'],
            ['RICA DWI UTAMI PUTRI', 'staff', 'kota_bangga'],
            ['RINO', 'staff', 'usman'],
            ['RIYADI(IKK Kutasari)', 'staff', 'ardi_lawet'],
            ['RIZALDI PRADANA KURNIAWAN', 'staff', 'teknik'],
            ['RIZQO FADILAH', 'staff', 'hublang'],
            ['ROFID ALWAN BUDIANTO', 'staff', 'umum'],
            ['SAJIMAN', 'staff', 'umum'],
            ['SANTOSA', 'kasubag', 'teknik'],
            ['SATOTO YOGANDONO,S.H.', 'staff', 'spi'],
            ['SATRIA ADI NUGROHO', 'staff', 'teknik'],
            ['SECHAN', 'kasi', 'kota_bangga'],
            ['SETIAWAN', 'staff', 'jendral'],
            ['SETIAWAN AJI P', 'staff', 'teknik'],
            ['SISWANTO', 'staff', 'teknik'],
            ['SLAMET (SUMBER-SL)', 'staff', 'teknik'],
            ['SLAMET AGIL SETIAWAN', 'staff', 'umum'],
            ['SLAMET PRIYONO', 'staff', 'jendral'],
            ['SLAMET SUBEKTI', 'staff', 'teknik'],
            ['SODIKIN', 'staff', 'keuangan'],
            ['SOLEH ALIFA', 'staff', 'usman'],
            ['SOPAN WINARDI', 'staff', 'ardi_lawet'],
            ['SUBARMAN', 'staff', 'kota_bangga'],
            ['SUGI ASTUTI', 'staff', 'umum'],
            ['SUGIMAN', 'staff', 'jendral'],
            ['SUHONO', 'staff', 'kota_bangga'],
            ['SUJATNO', 'staff', 'teknik'],
            ['SULISTIYONO', 'kasi', 'goentoer'],
            ['SURYADI', 'staff', 'umum'],
            ['SUTARYO', 'staff', 'kota_bangga'],
            ['SUTOYO', 'kasi', 'jendral'],
            ['SUWAHNAN', 'staff', 'unit_rembang'],
            ['SUYADI', 'staff', 'kota_bangga'],
            ['TRI SETIAWAN', 'staff', 'keuangan'],
            ['TRIANA NURLAELI', 'staff', 'umum'],
            ['TRIONO (B)(Teknik)', 'staff', 'kota_bangga'],
            ['USHIANA DEVI', 'staff', 'keuangan'],
            ['UTOMO RIZKY ADIPUTRA', 'staff', 'keuangan'],
            ['WAHYUNINGTYAS PRAWITASARI', 'staff', 'umum'],
            ['WEBY DWI ARYA KUSUMA', 'kasubag', 'keuangan'],
            ['WIDYAKA RAMADHANU', 'staff', 'hublang'],
            ['WILDAN NURUL', 'staff', 'keuangan'],
            ['WIRATMOKO', 'staff', 'unit_bukateja'],
            ['WISNU KRISMIANTO', 'staff', 'keuangan'],
            ['YULIANTO,SE', 'manajer', 'unit_amdk'],
        ];

        $positionLookup = [
            'staff' => $staffPosition,
            'kasubag' => $kasubagPosition,
            'kabag' => $kabagPosition,
            'kanit' => $kanitPosition,
            'kacab' => $kacabPosition,
            'direksi' => $direksiPosition,
            'kasi' => $kasiPosition,
            'manajer' => $manajerPosition,
            'none' => null,
        ];

        $departmentLookup = [
            'ardi_lawet' => $ardilawetDepartment,
            'hublang' => $hublangDepartment,
            'goentoer' => $goentoerDjarjonoDepartment,
            'jendral' => $jensoedDepartment,
            'usman' => $usmanJanatinDepartment,
            'teknik' => $teknikDepartment,
            'keuangan' => $keuanganDepartment,
            'unit_karangreja' => $unitkarangrejaDepartment,
            'umum' => $umumDepartment,
            'none' => null,
            'kota_bangga' => $kotaBanggaDepartment,
            'unit_kemangkon' => $unitkemangkonDepartment,
            'unit_rembang' => $unitrembangDepartment,
            'unit_bukateja' => $unitbukatejaDepartment,
            'spi' => $spiDepartment,
            'unit_amdk' => $amdkDepartment,
        ];

        $nextNippam = 30;

        foreach ($additionalEmployees as [$name, $positionKey, $departmentKey]) {
            $employees[] = [
                'nippam' => 'EMP'.str_pad((string) $nextNippam++, 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'departments_id' => $departmentLookup[$departmentKey]?->id,
                'sub_department_id' => null,
                'employee_position_id' => $positionLookup[$positionKey]?->id,
                'place_birth' => 'Purbalingga',
                'date_birth' => null,
                'gender' => null,
                'religion' => 'Islam',
                'address' => 'Purbalingga',
                'phone_number' => null,
                'email' => null,
            ];
        }

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['nippam' => $employee['nippam']],
                $employee
            );
        }

        MasterOptions::forget();
    }
}
