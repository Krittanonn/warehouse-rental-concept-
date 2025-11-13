<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำถามที่พบบ่อย - บริษัท เช่าโกดังของเรา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleAccordion(index) {
            const content = document.getElementById('faq-content-' + index);
            content.classList.toggle('hidden');
        }
    </script>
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

    <main class="container mx-auto px-8 py-12">

        <h1 class="text-4xl font-bold mb-8 text-center">คำถามที่พบบ่อย</h1>

        <div class="max-w-3xl mx-auto space-y-4">
            @php
                $faqs = [
                    ['question' => 'โกดังมีขนาดกี่ประเภท?', 'answer' => 'เรามีโกดังหลายขนาด ตั้งแต่ 20 m² ถึง 500 m² ให้เลือกตามความต้องการ.'],
                    ['question' => 'สามารถเข้าดูโกดังก่อนเช่าได้ไหม?', 'answer' => 'สามารถนัดเข้าชมโกดังได้ โดยติดต่อผ่าน Line หรือโทรศัพท์.'],
                    ['question' => 'จ่ายค่าเช่าอย่างไร?', 'answer' => 'ชำระค่าเช่าผ่านโอนเงินหรือพร้อมเพย์ตามบัญชีบริษัท.'],
                    ['question' => 'สัญญาเช่ามีระยะเวลาเท่าไหร่?', 'answer' => 'ระยะเวลาเริ่มต้น 1 เดือน และสามารถต่ออายุตามความต้องการ.'],
                ];
            @endphp

            @foreach($faqs as $index => $faq)
            <div class="bg-white rounded-xl shadow p-4">
                <button 
                    class="w-full text-left font-semibold text-gray-800 flex justify-between items-center"
                    onclick="toggleAccordion({{ $index }})"
                >
                    {{ $faq['question'] }}
                    <span class="text-gray-500">+</span>
                </button>
                <div id="faq-content-{{ $index }}" class="mt-2 text-gray-600 hidden">
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>

    </main>

    <footer class="w-full bg-white text-gray-600 text-center py-6 mt-12 shadow-inner">
        &copy; {{ date('Y') }} บริษัท เช่าโกดังของเรา
    </footer>

</body>
</html>
