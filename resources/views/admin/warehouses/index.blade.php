<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Warehouses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <header class="w-full bg-white shadow-md fixed top-0 left-0 z-50">
        <div class="container mx-auto flex items-center justify-between px-8 py-4">
            <div class="text-xl font-semibold tracking-wide">
                ระบบ Admin - บริษัท เช่าโกดังของเรา
            </div>
            <nav>
                <ul class="flex space-x-8 font-medium">
                    <li><a href="/" class="hover:text-blue-600 transition">โกดัง</a></li>
                    <li><a href="/admin" class="hover:text-blue-600 transition">Admin</a></li>
                    <li><a href="/admin/logout" class="hover:text-red-600 transition">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="h-20"></div> <!-- Spacer for fixed header -->

    <!-- Main Content -->
    <main class="container mx-auto px-8 py-12">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Admin Panel - Warehouses</h1>
            <a href="/admin/warehouse/create"
               class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
               เพิ่มโกดัง
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow p-4">
            <table class="table-auto w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2 text-left">ID</th>
                        <th class="border px-4 py-2 text-left">ชื่อ</th>
                        <th class="border px-4 py-2 text-left">ราคา</th>
                        <th class="border px-4 py-2 text-left">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($warehouses as $w)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $w->id }}</td>
                        <td class="border px-4 py-2">{{ $w->name }}</td>
                        <td class="border px-4 py-2">{{ number_format($w->price) }} บาท/เดือน</td>
                        <td class="border px-4 py-2 flex gap-2">
                            <a href="/admin/warehouse/{{ $w->id }}/edit"
                               class="text-blue-600 hover:text-blue-800">แก้ไข</a>
                            <form method="POST" action="/admin/warehouse/{{ $w->id }}"
                                  onsubmit="return confirm('คุณแน่ใจว่าจะลบโกดังนี้หรือไม่?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">ลบ</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $warehouses->links() }}
        </div>

    </main>

</body>
</html>
