<?php

use Illuminate\Support\Str;

if (!function_exists('check_user_permissions')) {

    function check_user_permissions($user, $path, $exclude = [], $request = null)
    {
        list($path) = explode('/read', $path);

        if ($user && $user?->activeRole?->hasPermission('sudo')) {
            return true;
        }

        if ($user && $user?->activeRole?->hasPermission($path)) {
            return true;
        }

        if (Str::startsWith($path, $exclude)) {
            return true;
        }

        return false;
    }
}

if (!function_exists('menu_list')) {
    function menu_list($user = null)
    {
        $menu = [
            // -----------------------------
            // MODUL ANGGOTA
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Keanggotaan", "url" => null],
            ["key" => "members", "icon" => "line-md:account", "title" => "Data Anggota", "url" => "members"],
            ["key" => "members/registration", "icon" => "line-md:edit", "title" => "Registrasi Anggota", "url" => "members/registration"],
            ["key" => "members/savings-history", "icon" => "line-md:list-3", "title" => "Riwayat Simpanan", "url" => "members/savings-history"],
            [
                "key" => "members/reports",
                "icon" => "line-md:text-box-multiple",
                "title" => "Laporan Anggota",
                "url" => null,
                "submenu" => [
                    ["key" => "members/reports/list", "icon" => "line-md:text-box", "title" => "Daftar Anggota", "url" => "members/reports/list"],
                    ["key" => "members/reports/activity", "icon" => "line-md:text-box", "title" => "Aktivitas Anggota", "url" => "members/reports/activity"],
                ],
            ],

            // -----------------------------
            // MODUL SIMPANAN
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Simpanan", "url" => null],
            ["key" => "savings/product", "icon" => "line-md:grid-3", "title" => "Jenis Produk Simpanan", "url" => "savings/product"],
            ["key" => "savings/deposit", "icon" => "line-md:downloading-loop", "title" => "Setor Simpanan", "url" => "savings/deposit"],
            ["key" => "savings/withdraw", "icon" => "line-md:uploading-loop", "title" => "Tarik Simpanan", "url" => "savings/withdraw"],
            [
                "key" => "savings/report",
                "icon" => "line-md:text-box-multiple",
                "title" => "Laporan Simpanan",
                "url" => null,
                "submenu" => [
                    ["key" => "savings/report/transactions", "icon" => "line-md:text-box", "title" => "Laporan Transaksi Simpanan", "url" => "savings/report/transactions"],
                    ["key" => "savings/report/balance", "icon" => "line-md:text-box", "title" => "Laporan Saldo Simpanan", "url" => "savings/report/balance"],
                ],
            ],

            // -----------------------------
            // MODUL PINJAMAN
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Pinjaman", "url" => null],
            ["key" => "loan/product", "icon" => "line-md:grid-3", "title" => "Jenis Produk Pinjaman", "url" => "loan/product"],
            ["key" => "loan/request", "icon" => "line-md:clipboard-plus", "title" => "Pengajuan Pinjaman", "url" => "loan/request"],
            ["key" => "loan/approval", "icon" => "line-md:confirm-circle", "title" => "Persetujuan Pinjaman", "url" => "loan/approval"],
            ["key" => "loan/disbursement", "icon" => "line-md:uploading-loop", "title" => "Pencairan Pinjaman", "url" => "loan/disbursement"],
            ["key" => "loan/installment", "icon" => "line-md:downloading-loop", "title" => "Pembayaran Angsuran", "url" => "loan/installment"],
            [
                "key" => "loan/report",
                "icon" => "line-md:text-box-multiple",
                "title" => "Laporan Pinjaman",
                "url" => null,
                "submenu" => [
                    ["key" => "loan/report/transactions", "icon" => "line-md:text-box", "title" => "Laporan Transaksi Pinjaman", "url" => "loan/report/transactions"],
                    ["key" => "loan/report/outstanding", "icon" => "line-md:text-box", "title" => "Laporan Pinjaman Berjalan", "url" => "loan/report/outstanding"],
                    ["key" => "loan/report/arrears", "icon" => "line-md:text-box", "title" => "Laporan Tertunggak", "url" => "loan/report/arrears"],
                ]
            ],

            // -----------------------------
            // MODUL AKUNTANSI
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Akuntansi", "url" => null],
            ["key" => "account/journal", "icon" => "mdi:book-open-variant", "title" => "Jurnal Umum", "url" => "account/journal"],
            ["key" => "account/ledger", "icon" => "mdi:table", "title" => "Buku Besar", "url" => "account/ledger"],
            ["key" => "account/chart", "icon" => "mdi:chart-box", "title" => "Chart of Account", "url" => "account/chart"],
            [
                "key" => "account/report",
                "icon" => "line-md:text-box-multiple",
                "title" => "Laporan Keuangan",
                "url" => null,
                "submenu" => [
                    ["key" => "account/report/balance-sheet", "icon" => "line-md:text-box", "title" => "Neraca", "url" => "account/report/balance-sheet"],
                    ["key" => "account/report/profit-loss", "icon" => "line-md:text-box", "title" => "Laba Rugi", "url" => "account/report/profit-loss"],
                    ["key" => "account/report/cashflow", "icon" => "line-md:text-box", "title" => "Arus Kas", "url" => "account/report/cashflow"],
                ],
            ],

            // -----------------------------
            // MODUL INVENTORY (OPSIONAL)
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Inventaris", "url" => null],
            ["key" => "asset/data", "icon" => "mdi:warehouse", "title" => "Daftar Inventaris", "url" => "asset/data"],
            ["key" => "asset/maintenance", "icon" => "mdi:tools", "title" => "Perawatan Inventaris", "url" => "asset/maintenance"],

            // -----------------------------
            // MASTER DATA
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Master Data", "url" => null],
            ["key" => "branches", "icon" => "icon-park-outline:branch-one", "title" => "Cabang", "url" => "branches"],

            // -----------------------------
            // ADMINISTRATOR
            // -----------------------------
            ["key" => null, "icon" => null, "title" => "Administrator", "url" => null],
            ["key" => "users", "icon" => "line-md:account", "title" => "Manajemen User", "url" => "users"],
            ["key" => "roles", "icon" => "line-md:file-document-cancel", "title" => "Manajemen Role", "url" => "roles"],
            ["key" => "permissions", "icon" => "line-md:watch", "title" => "Manajemen Permission", "url" => "permissions"],
            ["key" => "configurations", "icon" => "line-md:cog", "title" => "Konfigurasi Sistem", "url" => "configurations"],
            [
                "key" => "laporan",
                "icon" => "line-md:text-box-multiple",
                "title" => "Laporan",
                "url" => null,
                "submenu" => [
                    ["key" => "laporan/neraca", "icon" => "line-md:text-box", "title" => "Laporan Neraca", "url" => "laporan/neraca"],
                    ["key" => "laporan/kinerja", "icon" => "line-md:text-box", "title" => "Laporan Kinerja", "url" => "laporan/kinerja"],
                ],
            ],
        ];


        // filter menu berdasarkan permission user
        if ($user) {
            $menu = collect($menu)->map(function ($item) use ($user) {
                // SUBMENU
                if (isset($item['submenu'])) {
                    $item['submenu'] = collect($item['submenu'])->filter(fn($child) => check_user_permissions($user, $child['url']))->values()->all();
                    return count($item['submenu']) ? $item : null;
                }
                // MENU
                if (isset($item['url']) && $item['url']) {
                    return check_user_permissions($user, $item['url']) ? $item : null;
                }

                return $item;
            })->filter()->values();

            // hapus header yg tidak ada item
            $menu = $menu->filter(function ($item, $i) use ($menu) {
                if (is_null($item['key'])) {
                    // kalau setelahnya ga ada item non-header, buang
                    $next = $menu->slice($i + 1)->firstWhere('key', '!=', null);
                    return $next !== null;
                }
                return true;
            })->values()->all();
        }

        return $menu;
    }
}

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {

        if (isset($value)) {
            return $value;
        }

        if ($default)
            return $default;

        return config('setting.' . $key);
    }
}

if (!function_exists('stringToArray')) {
    function stringToArray($string)
    {
        // Remove whole spaces
        $string = str_replace(' ', '', $string);

        // Split string by comma (,)
        $array_by_comma = explode(',', $string);

        // Set $array as the return array
        $array = $array_by_comma;

        // Each elements in array $array
        foreach ($array as $key => $value) {

            // Check if contains minus (-)
            if (str_contains($value, '-')) {

                // Remove elements by $value from array $array
                $array = array_diff($array, [$value]);

                // Split string from $value by minus (-)
                $array_by_minus = explode('-', $value);

                // If first element greater than second element then return
                if ($array_by_minus[0] > $array_by_minus[1]) {
                    abort(403, "$value (Parameter kedua lebih kecil dari parameter pertama)");
                }

                // Create array with elements from $array_by_minus[0] to $array_by_minus[1]
                $range = range($array_by_minus[0], $array_by_minus[1]);

                // Merge array in $range to $array_by_comma
                $array = array_merge($array, $range);
            }
        }

        // Convert elements in $array from string to integer
        $array = array_map('intval', $array);

        // Return converted string to array
        return $array;
    }
}

if (!function_exists('checkDiff')) {
    function checkDiff($array_id, $response)
    {
        // Array add to collection
        $array_id = collect($array_id);

        // Keys of collection $response become value of ids
        $response_id = $response->keyBy('id')->keys();

        // Elements from $array_id those not inside $response_id
        $diff = $array_id->diff($response_id);

        // If elements from $array_id those not inside $response_id exist
        if ($diff->isNotEmpty()) {

            // Convert collection to array then to string
            $diff = implode(', ', $diff->toArray());
            abort(403, "$diff tidak terdaftar");
        } else {

            // Return $response if all ids exist
            return response()->json(response()->json($response));
        }
    }
}

if (!function_exists('idCurrency')) {
    function idCurrency($number)
    {
        if (!is_numeric($number))
            return $number;

        $number = str_replace('.', '#', $number);
        $number = preg_replace('/(\d)(?=(\d{3})+(?!\d))/', '$1.', $number);
        $number = str_replace('#', ',', $number);
        return $number;
    }
}

if (!function_exists('auto_nup_generator')) {
    function auto_nup_generator()
    {
        $last = \App\Models\Asset\AssetProfile::orderBy('asset_number', 'DESC')->first();

        if (!$last || !$last->asset_number) {
            return '0001';
        }

        // ambil angka dari asset_number
        $num = intval($last->asset_number) + 1;

        // selalu jadi 4 digit
        return str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
