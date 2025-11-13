<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ติดต่อเรา - บริษัท เช่าโกดังของเรา</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <header class="w-full bg-white shadow-md fixed top-0 left-0 z-50">
        <div class="container mx-auto flex items-center justify-between px-8 py-4">
            <div class="text-xl font-semibold tracking-wide">
                บริษัท เช่าโกดังของเรา
            </div>
            <nav>
                <ul class="flex space-x-8 font-medium">
                    <li><a href="/" class="hover:text-blue-600 transition">โกดัง</a></li>
                    <li><a href="/faq" class="hover:text-blue-600 transition">คำถามที่พบบ่อย</a></li>
                    <li><a href="/contact" class="hover:text-blue-600 transition">ติดต่อเรา</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="h-20"></div>

    <main class="container mx-auto px-8 py-12 max-w-3xl">

        <h1 class="text-4xl font-bold mb-6 text-center">ติดต่อเรา</h1>

        <p class="mb-8 text-center text-gray-600">
            หากมีข้อสงสัยหรือต้องการสอบถามรายละเอียดเกี่ยวกับโกดัง สามารถกรอกแบบฟอร์มด้านล่างหรือใช้ช่องทางติดต่ออื่น ๆ ได้
        </p>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="#" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block mb-2 font-semibold">ชื่อ</label>
                    <input type="text" name="name" id="name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="email" class="block mb-2 font-semibold">อีเมล</label>
                    <input type="email" name="email" id="email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="message" class="block mb-2 font-semibold">ข้อความ</label>
                    <textarea name="message" id="message" rows="5" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        ส่งข้อความ
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-12 text-center space-y-2 text-gray-600">
            <p>Line: <a href="https://line.me/ti/p/krittanonmss" class="text-blue-600 hover:underline" target="_blank">krittanonmss</a></p>
            <p>Phone: <a href="tel:0800010240" class="text-blue-600 hover:underline">66+ 80-001-0240</a></p>
            <p>Email: <a href="mailto:krittanon.mss@gmail.com" class="text-blue-600 hover:underline">krittanon.mss@gmail.com</a></p>
        </div>

    </main>

    <footer class="w-full bg-white text-gray-600 text-center py-6 mt-12 shadow-inner">
        &copy; {{ date('Y') }} บริษัท เช่าโกดังของเรา
    </footer>

</body>
</html>
