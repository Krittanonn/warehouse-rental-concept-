<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $warehouse->name }} - บริษัท เช่าโกดังของเรา</title>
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

    <main class="container mx-auto px-8 py-12 max-w-4xl space-y-8">

        <div class="bg-white rounded-xl shadow-lg overflow-hidden p-4">
            <h2 class="text-2xl font-bold mb-4">รูปภาพโกดัง</h2>
            <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-3">
                @foreach($warehouse->images as $img)
                <div class="overflow-hidden rounded-lg">
                    <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $warehouse->name }}" 
                         class="w-full aspect-square object-cover transform hover:scale-105 transition duration-300">
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 space-y-4">
            <h1 class="text-3xl font-bold">{{ $warehouse->name }}</h1>
            <p class="text-gray-600">{{ $warehouse->location }}</p>

            <div class="border-t border-gray-200 pt-4 space-y-2">
                <p>{{ $warehouse->description }}</p>
                <p><strong>ขนาด:</strong> {{ $warehouse->size }} m²</p>
                <p><strong>ราคา:</strong> {{ $warehouse->price }} บาท/เดือน</p>
            </div>

            <div class="border-t border-gray-200 pt-4 space-y-2">
                <h2 class="text-xl font-semibold">ติดต่อ</h2>
                @if($warehouse->contact_line)
                <p><strong>Line:</strong> 
                    <a href="https://line.me/ti/p/{{ $warehouse->contact_line }}" class="text-blue-600 hover:underline" target="_blank">
                        {{ $warehouse->contact_line }}
                    </a>
                </p>
                @endif
                @if($warehouse->contact_phone)
                <p><strong>Phone:</strong> 
                    <a href="tel:{{ $warehouse->contact_phone }}" class="text-blue-600 hover:underline">
                        {{ $warehouse->contact_phone }}
                    </a>
                </p>
                @endif
            </div>

            <div class="mt-4">
                <a href="{{ url('/') }}" class="inline-block bg-gray-900 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                    กลับหน้าหลัก
                </a>
            </div>
        </div>

    </main>

    <footer class="w-full bg-white text-gray-600 text-center py-6 mt-12 shadow-inner">
        &copy; {{ date('Y') }} บริษัท เช่าโกดังของเรา
    </footer>

</body>
</html>
