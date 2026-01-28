<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // kosongkan dulu tabel
        Schedule::truncate();

        $data = [];

        // Helper bikin slot
        $add = function (
            int $day,
            string $slotLabel,
            string $type,
            string $start,
            string $end,
            ?string $subject,
            ?string $teacher
        ) use (&$data) {
            $data[] = [
                'day'          => $day,
                'slot_label'   => $slotLabel,
                'type'         => $type,          // lesson | break
                'start_time'   => $start,
                'end_time'     => $end,
                'subject'      => $subject,
                'teacher_name' => $teacher,
                'photo_path'   => null,
            ];
        };

        /*
         * JAM STANDAR
         * 07:15 – 07:55 → Jam ke-1
         * 07:55 – 08:35 → Jam ke-2
         * 08:35 – 09:15 → Jam ke-3
         * 09:15 – 09:30 → ISHT 1
         * 09:30 – 10:10 → Jam ke-4
         * 10:10 – 10:50 → Jam ke-5
         * 10:50 – 11:30 → Jam ke-6
         * 11:30 – 12:10 → Jam ke-7
         * 12:10 – 13:00 → ISHT 2
         * 13:00 – 13:40 → Jam ke-8
         * 13:40 – 14:20 → Jam ke-9
         * 14:20 – 15:00 → Jam ke-10
         */

        /*
         * =====================
         *       SENIN (1)
         * =====================
         * PST – Bu Nurhanan Afifah, S.Pd.
         * B. Inggris – Mrs. Zian Muzakkiyah Kosman, S.Pd., M.Pd.
         * PWB – Pak Ahmad Jumadi, S.Kom.
         */

        // Jam ke-1 & 2 : PST
        $add(1,'Jam ke-1','lesson','07:15','07:55','PST (Psikotes)','Bu Nurhanan Afifah, S.Pd.');
        $add(1,'Jam ke-2','lesson','07:55','08:35','PST (Psikotes)','Bu Nurhanan Afifah, S.Pd.');

        // Jam ke-3 : B. Inggris
        $add(1,'Jam ke-3','lesson','08:35','09:15','Bahasa Inggris','Mrs. Zian Muzakkiyah Kosman, S.Pd., M.Pd.');

        // ISHT 1
        $add(1,'ISHT 1','break','09:15','09:30',null,null);

        // Jam ke-4 : B. Inggris
        $add(1,'Jam ke-4','lesson','09:30','10:10','Bahasa Inggris','Mrs. Zian Muzakkiyah Kosman, S.Pd., M.Pd.');

        // Jam ke-5–10 : PWB
        $add(1,'Jam ke-5','lesson','10:10','10:50','PWB','Pak Ahmad Jumadi, S.Kom.');
        $add(1,'Jam ke-6','lesson','10:50','11:30','PWB','Pak Ahmad Jumadi, S.Kom.');
        $add(1,'Jam ke-7','lesson','11:30','12:10','PWB','Pak Ahmad Jumadi, S.Kom.');

        // ISHT 2
        $add(1,'ISHT 2','break','12:10','13:00',null,null);

        $add(1,'Jam ke-8','lesson','13:00','13:40','PWB','Pak Ahmad Jumadi, S.Kom.');
        $add(1,'Jam ke-9','lesson','13:40','14:20','PWB','Pak Ahmad Jumadi, S.Kom.');
        $add(1,'Jam ke-10','lesson','14:20','15:00','PWB','Pak Ahmad Jumadi, S.Kom.');

        /*
         * =====================
         *       SELASA (2)
         * =====================
         * PBT – Bu Dhian Nur Rahayu, S.T., M.Kom.
         * PAI – Bu Hani Siti Nuraeni, S.Pd.
         * B. Indonesia – Pak Drs. Deden Hamdani, M.M.
         */

        // PBT Jam 1–6
        $add(2,'Jam ke-1','lesson','07:15','07:55','PBT','Bu Dhian Nur Rahayu, S.T., M.Kom.');
        $add(2,'Jam ke-2','lesson','07:55','08:35','PBT','Bu Dhian Nur Rahayu, S.T., M.Kom.');
        $add(2,'Jam ke-3','lesson','08:35','09:15','PBT','Bu Dhian Nur Rahayu, S.T., M.Kom.');

        $add(2,'ISHT 1','break','09:15','09:30',null,null);

        $add(2,'Jam ke-4','lesson','09:30','10:10','PBT','Bu Dhian Nur Rahayu, S.T., M.Kom.');
        $add(2,'Jam ke-5','lesson','10:10','10:50','PBT','Bu Dhian Nur Rahayu, S.T., M.Kom.');
        $add(2,'Jam ke-6','lesson','10:50','11:30','PBT','Bu Dhian Nur Rahayu, S.T., M.Kom.');

        // Jam ke-7 : PAI
        $add(2,'Jam ke-7','lesson','11:30','12:10','PAI','Bu Hani Siti Nuraeni, S.Pd.');

        // ISHT 2
        $add(2,'ISHT 2','break','12:10','13:00',null,null);

        // Jam ke-8–10 : Bahasa Indonesia
        $add(2,'Jam ke-8','lesson','13:00','13:40','Bahasa Indonesia','Pak Drs. Deden Hamdani, M.M.');
        $add(2,'Jam ke-9','lesson','13:40','14:20','Bahasa Indonesia','Pak Drs. Deden Hamdani, M.M.');
        $add(2,'Jam ke-10','lesson','14:20','15:00','Bahasa Indonesia','Pak Drs. Deden Hamdani, M.M.');

        /*
         * =====================
         *       RABU (3)
         * =====================
         * PKK – Pak Gunawan Busyaeri, S.Pd.
         * PPB – Pak Yusuf Effendy, S.T.
         */

        // PKK Jam 1–5
        $add(3,'Jam ke-1','lesson','07:15','07:55','PKK','Pak Gunawan Busyaeri, S.Pd.');
        $add(3,'Jam ke-2','lesson','07:55','08:35','PKK','Pak Gunawan Busyaeri, S.Pd.');
        $add(3,'Jam ke-3','lesson','08:35','09:15','PKK','Pak Gunawan Busyaeri, S.Pd.');

        $add(3,'ISHT 1','break','09:15','09:30',null,null);

        $add(3,'Jam ke-4','lesson','09:30','10:10','PKK','Pak Gunawan Busyaeri, S.Pd.');
        $add(3,'Jam ke-5','lesson','10:10','10:50','PKK','Pak Gunawan Busyaeri, S.Pd.');

        // PPB Jam 6–10
        $add(3,'Jam ke-6','lesson','10:50','11:30','PPB','Pak Yusuf Effendy, S.T.');
        $add(3,'Jam ke-7','lesson','11:30','12:10','PPB','Pak Yusuf Effendy, S.T.');

        $add(3,'ISHT 2','break','12:10','13:00',null,null);

        $add(3,'Jam ke-8','lesson','13:00','13:40','PPB','Pak Yusuf Effendy, S.T.');
        $add(3,'Jam ke-9','lesson','13:40','14:20','PPB','Pak Yusuf Effendy, S.T.');
        $add(3,'Jam ke-10','lesson','14:20','15:00','PPB','Pak Yusuf Effendy, S.T.');

        /*
         * =====================
         *       KAMIS (4)
         * =====================
         * PST – Bu Nurhanan Afifah, S.Pd.
         * B. Inggris – Mrs. Zian ...
         * PPS – Bu Dewi Lestari Nengsih, S.IP.
         * PAI – Bu Hani Siti Nuraeni, S.Pd.
         * PFS – Pak Darwis Prasetyo, S.Pd.
         */

        $add(4,'Jam ke-1','lesson','07:15','07:55','PST (Psikotes)','Bu Nurhanan Afifah, S.Pd.');
        $add(4,'Jam ke-2','lesson','07:55','08:35','PST (Psikotes)','Bu Nurhanan Afifah, S.Pd.');
        $add(4,'Jam ke-3','lesson','08:35','09:15','Bahasa Inggris','Mrs. Zian Muzakkiyah Kosman, S.Pd., M.Pd.');

        $add(4,'ISHT 1','break','09:15','09:30',null,null);

        $add(4,'Jam ke-4','lesson','09:30','10:10','Bahasa Inggris','Mrs. Zian Muzakkiyah Kosman, S.Pd., M.Pd.');
        $add(4,'Jam ke-5','lesson','10:10','10:50','PPS','Bu Dewi Lestari Nengsih, S.IP.');
        $add(4,'Jam ke-6','lesson','10:50','11:30','PPS','Bu Dewi Lestari Nengsih, S.IP.');
        $add(4,'Jam ke-7','lesson','11:30','12:10','PAI','Bu Hani Siti Nuraeni, S.Pd.');

        $add(4,'ISHT 2','break','12:10','13:00',null,null);

        $add(4,'Jam ke-8','lesson','13:00','13:40','PAI','Bu Hani Siti Nuraeni, S.Pd.');
        $add(4,'Jam ke-9','lesson','13:40','14:20','PFS','Pak Darwis Prasetyo, S.Pd.');
        $add(4,'Jam ke-10','lesson','14:20','15:00','PFS','Pak Darwis Prasetyo, S.Pd.');

        /*
         * =====================
         *       JUMAT (5)
         * =====================
         * BSD – Bu Indria Listiani Ningrum, S.T.
         * MTK – Pak Acun, S.Pd.
         * (di data kamu: sampai Jam ke-9 saja)
         */

        $add(5,'Jam ke-1','lesson','07:15','07:55','BSD','Bu Indria Listiani Ningrum, S.T.');
        $add(5,'Jam ke-2','lesson','07:55','08:35','BSD','Bu Indria Listiani Ningrum, S.T.');
        $add(5,'Jam ke-3','lesson','08:35','09:15','BSD','Bu Indria Listiani Ningrum, S.T.');

        $add(5,'ISHT 1','break','09:15','09:30',null,null);

        $add(5,'Jam ke-4','lesson','09:30','10:10','BSD','Bu Indria Listiani Ningrum, S.T.');
        $add(5,'Jam ke-5','lesson','10:10','10:50','BSD','Bu Indria Listiani Ningrum, S.T.');
        $add(5,'Jam ke-6','lesson','10:50','11:30','MTK','Pak Acun, S.Pd.');
        $add(5,'Jam ke-7','lesson','11:30','12:10','MTK','Pak Acun, S.Pd.');

        $add(5,'ISHT 2','break','12:10','13:00',null,null);

        $add(5,'Jam ke-8','lesson','13:00','13:40','MTK','Pak Acun, S.Pd.');
        $add(5,'Jam ke-9','lesson','13:40','14:20','MTK','Pak Acun, S.Pd.');
        // kalau mau sampai jam ke-10:
        // $add(5,'Jam ke-10','lesson','14:20','15:00','MTK','Pak Acun, S.Pd.');

        // Simpan semua data
        Schedule::insert($data);
    }
}
