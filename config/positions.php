<?php

/*
 | Pilihan jabatan per departemen untuk form karyawan (maksimal 5 per departemen).
 | Kunci harus sama dengan nama departemen di tabel departments.
 | Departemen yang tidak tercantum di sini tidak punya pilihan jabatan.
 */
return [
    'IT' => [
        'IT Support', 'IT Developer', 'Network Administrator', 'System Analyst', 'IT Manager',
    ],
    'HRD' => [
        'HR Staff', 'Recruitment Officer', 'Payroll Officer', 'HR Supervisor', 'HRD Manager',
    ],
    'Finance' => [
        'Finance Staff', 'Accounting Staff', 'Tax Officer', 'Finance Supervisor', 'Finance Manager',
    ],
    'Marketing' => [
        'Marketing Staff', 'Digital Marketing Specialist', 'Content Creator', 'Marketing Supervisor', 'Marketing Manager',
    ],
    'Operations' => [
        'Operations Staff', 'Warehouse Staff', 'Logistics Coordinator', 'Operations Supervisor', 'Operations Manager',
    ],
];
