<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บริษัท เช่าโกดังของเรา</title>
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

    <section class="container mx-auto px-8 py-12 text-center">
        <h1 class="text-4xl font-bold mb-4">เกี่ยวกับเรา</h1>
        <p class="text-gray-700 max-w-3xl mx-auto text-lg leading-relaxed">
            บริษัทของเราดำเนินธุรกิจให้เช่าโกดังสำหรับธุรกิจและบุคคลทั่วไป
            มีโกดังหลายขนาด ครอบคลุมพื้นที่หลายจังหวัด พร้อมระบบจัดการที่สะดวกและปลอดภัย
            ให้คุณเลือกใช้บริการได้ตามความต้องการ ไม่ว่าจะเป็นเก็บสินค้า สต็อกสินค้า หรือจัดเก็บอุปกรณ์ต่างๆ
        </p>
    </section>

    <section class="container mx-auto px-8 py-6">
        <form method="GET" action="{{ url('/') }}" class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <input 
                type="text" 
                name="keyword" 
                value="{{ request('keyword') }}" 
                placeholder="ค้นหาโกดัง (ชื่อ, ขนาด, ราคา, ที่อยู่)" 
                class="w-full sm:w-1/3 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
            >
            <button type="submit" class="px-6 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700 transition">
                ค้นหา
            </button>
        </form>
    </section>

    <main class="container mx-auto px-8 py-8">

        <div class="grid gap-8 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
            @foreach($warehouses as $w)
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden">
                <div class="h-64 w-full overflow-hidden">
                    <img 
                        src="{{ asset('storage/'.$w->images->first()->image_path ?? 'default.jpg') }}" 
                        alt="{{ $w->name }}" 
                        class="h-full w-full object-cover transform hover:scale-105 transition duration-300"
                    >
                </div>
                <div class="p-6">
                    <h2 class="text-2xl font-semibold mb-2">{{ $w->name }}</h2>
                    <p class="text-gray-600 mb-1">ขนาด: {{ $w->size ?? '-' }} m²</p>
                    <p class="text-gray-600 mb-3">ราคา: {{ $w->price ?? '-' }} บาท/เดือน</p>
                    <a href="{{ url('/warehouse/'.$w->id) }}" class="inline-block bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        ดูรายละเอียด
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 flex justify-center">
            {{ $warehouses->links() }}
        </div>
    </main>

    <footer class="w-full bg-white text-gray-600 text-center py-6 mt-12 shadow-inner">
        &copy; {{ date('Y') }} บริษัท เช่าโกดังของเรา
    </footer>

</body>
</html>
