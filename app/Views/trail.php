<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Trail</title>
    <link href="<?= base_url('css/output.css') ?>" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans p-6">
    <div class="max-w-6xl mx-auto">
        <?= $this->include('components/navbar') ?>

        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="px-6 py-3 font-medium">API Name</th>
                            <th class="px-6 py-3 font-medium">Activity</th>
                            <th class="px-6 py-3 font-medium">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($trails as $trail): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= $trail['api_name'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $trail['activity'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?= $trail['timestamp'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>