<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Reportdata_model::class, function (Faker\Generator $faker) {

    // Public Apple Silicon catalog (EveryMac.com). No personal/org identifiers.
    // Tuple: order-code suffix, machine_name, model id, machine_desc, cpu, cores, memory GB
    $machines = [
        ['MQKP', 'MacBook Air', 'Mac14,15', 'MacBook Air (15-inch, M2, 2023)', 'Apple M2', 8, 8],
        ['MWV1', 'iMac', 'Mac16,3', 'iMac (24-inch, 2024)', 'Apple M4', 10, 24],
        ['MLY3', 'MacBook Air', 'Mac14,2', 'MacBook Air (M2, 2022)', 'Apple M2', 8, 16],
        ['MKGR', 'MacBook Pro', 'MacBookPro18,3', 'MacBook Pro (14-inch, 2021)', 'Apple M1 Pro', 8, 16],
        ['MW2W', 'MacBook Pro', 'Mac16,1', 'MacBook Pro (14-inch, M4, 2024)', 'Apple M4', 10, 24],
        ['MRX3', 'MacBook Pro', 'Mac15,6', 'MacBook Pro (14-inch, M3 Pro or M3 Max, Nov 2023)', 'Apple M3 Pro', 11, 18],
        ['MRXW', 'MacBook Air', 'Mac15,12', 'MacBook Air (13-inch, M3, 2024)', 'Apple M3', 8, 16],
        ['MMFJ', 'Mac mini', 'Mac14,3', 'Mac mini (2023)', 'Apple M2', 8, 16],
        ['MQH7', 'Mac Studio', 'Mac14,13', 'Mac Studio (2023)', 'Apple M2 Max', 12, 32],
        ['MPHE', 'MacBook Pro', 'Mac14,9', 'MacBook Pro (14-inch, 2023)', 'Apple M2 Pro', 10, 16],
        ['MU9D', 'Mac mini', 'Mac16,10', 'Mac mini (2024)', 'Apple M4', 10, 16],
        // Exact Mactracker key from public/data/mactracker.yml (not "16-inch, 2024").
        ['MX2T', 'MacBook Pro', 'Mac16,7', 'MacBook Pro (16-inch, Nov 2024)', 'Apple M4 Pro', 14, 24],
    ];

    FakerDataStore::add('machine', $faker->randomElement($machines));
    list($modelcode, $machine_name, $machine_model, $machine_desc, $cpu, $cores, $memory) =
        FakerDataStore::get('reportdata_factory', 'machine');

    $user = $faker->randomElement(['alex', 'jordan', 'sam', 'taylor', 'admin', 'demo']);

    return [
        'serial_number' => $faker->unique()->regexify('[A-Z0-9]{3}[CDFGHJKLMNPQRSTVWXYZ][123456789CDFGHJKLMNPQRTVWXY][A-Z0-9]{3}') . $modelcode,
        'console_user' => $user,
        'long_username' => ucfirst($user) . ' User',
        'uid' => $faker->numberBetween(501, 550),
        'remote_ip' => $faker->localIpv4,
        'uptime' => $faker->numberBetween(3600, 1209600),
        'reg_timestamp' => $faker->dateTimeBetween('-2 years')->format('U'),
        'machine_group' => 0,
        'archive_status' => 0,
        'timestamp' => $faker->dateTimeBetween('-7 days')->format('U'),
    ];
});
