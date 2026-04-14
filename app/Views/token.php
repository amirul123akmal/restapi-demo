<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Management</title>
    <link href="<?= base_url('css/output.css') ?>" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans p-6">
    <div class="max-w-6xl mx-auto">
        <?= $this->include('components/navbar') ?>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php endif; ?>

        <header class="mb-8 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">API Tokens</h1>
            <button id="generateTokenBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                + Generate Token
            </button>
        </header>

        <div id="tokenFormContainer" class="hidden mb-8 bg-white p-6 rounded-lg border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Create New Token</h2>
            <form action="<?= base_url('token') ?>" method="POST" class="flex items-end gap-4">
                <div class="flex-1">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Token Name</label>
                    <input type="text" name="name" id="name" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                    Submit
                </button>
                <button type="button" id="cancelTokenBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-md transition-colors">
                    Cancel
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="px-6 py-3 font-medium">Name</th>
                            <th class="px-6 py-3 font-medium">Token</th>
                            <th class="px-6 py-3 font-medium">Last Access</th>
                            <th class="px-6 py-3 font-medium text-center">Usage (Today)</th>
                            <th class="px-6 py-3 font-medium text-center">Usage (Lifetime)</th>
                            <th class="px-6 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($tokens as $token): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= esc($token['name']) ?></td>
                            <td class="px-6 py-4 text-sm font-mono text-gray-600"><?= esc($token['token']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?= esc($token['last_access']) ?></td>
                            <td class="px-6 py-4 text-sm text-center text-gray-900"><?= esc($token['usage_today']) ?></td>
                            <td class="px-6 py-4 text-sm text-center text-gray-900"><?= esc($token['usage_lifetime']) ?></td>
                            <td class="px-6 py-4 text-sm text-right">
                                <button class="text-red-600 hover:text-red-800 font-medium text-sm">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('generateTokenBtn').addEventListener('click', function() {
            document.getElementById('tokenFormContainer').classList.remove('hidden');
            this.classList.add('hidden');
            document.getElementById('name').focus();
        });

        document.getElementById('cancelTokenBtn').addEventListener('click', function() {
            document.getElementById('tokenFormContainer').classList.add('hidden');
            document.getElementById('generateTokenBtn').classList.remove('hidden');
            document.getElementById('name').value = '';
        });
    </script>
</body>
</html>