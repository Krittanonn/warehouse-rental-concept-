<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มโกดัง - Admin Panel</title>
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
    <main class="container mx-auto px-8 py-12 max-w-2xl">
        <h1 class="text-3xl font-bold mb-6">เพิ่มโกดัง</h1>

        <form method="POST" action="/admin/warehouse" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="text" name="name" placeholder="ชื่อโกดัง" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <textarea name="description" placeholder="คำอธิบาย" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            <input type="number" name="size" placeholder="ขนาด (m²)" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="number" name="price" placeholder="ราคา" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="location" placeholder="Location" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="contact_line" placeholder="Line" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="contact_phone" placeholder="Phone" required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="file" name="images[]" multiple
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <button type="submit"
                class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                บันทึก
            </button>
        </form>
    </main>

</body>
</html>
