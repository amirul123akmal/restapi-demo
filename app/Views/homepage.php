<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electric Tracker</title>
    <link href="<?= base_url('css/output.css') ?>" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-800 font-sans p-6">
    <div class="max-w-6xl mx-auto">
        <?= $this->include('components/navbar') ?>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-6 rounded-lg border border-gray-200">
                <p class="text-sm font-medium text-gray-500 mb-1">Current Usage</p>
                <p class="text-3xl font-bold text-gray-900"><?= number_format($currentUsage, 2) ?> <span class="text-lg text-gray-500 font-normal">kWh</span></p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-gray-200">
                <p class="text-sm font-medium text-gray-500 mb-1">Ongoing Price</p>
                <p class="text-3xl font-bold text-gray-900"><span class="text-lg text-gray-500 font-normal">RM</span> <?= number_format($ongoingPrice, 2) ?></p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-gray-200">
                <p class="text-sm font-medium text-gray-500 mb-1">Current Estimate</p>
                <p class="text-3xl font-bold text-gray-900"><span class="text-lg text-gray-500 font-normal">RM</span> <?= number_format($currentEstimate, 2) ?></p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-gray-200">
                <p class="text-sm font-medium text-gray-500 mb-1">Last Month</p>
                <p class="text-3xl font-bold text-gray-900"><span class="text-lg text-gray-500 font-normal">RM</span> <?= number_format($lastMonthPrice, 2) ?></p>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-800">Usage Records</h2>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    + Add Record
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 font-medium">Reading</th>
                            <th class="px-6 py-3 font-medium">Usage (kWh)</th>
                            <th class="px-6 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($records)): ?>
                            <tr class="hover:bg-gray-50">
                                <td colspan="4" class="px-6 py-4 text-sm text-center text-gray-500">No records found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($records as $record): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= esc($record['record_date']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= esc($record['reading_value']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= esc($record['usage_kwh']) ?></td>
                                    <td class="px-6 py-4 text-sm text-right">
                                        <button class="text-blue-600 hover:text-blue-800 font-medium text-sm">Edit</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>