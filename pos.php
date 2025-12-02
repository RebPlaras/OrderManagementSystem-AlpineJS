<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto p-4 flex justify-between items-center">
            <a href="index.html" class="text-xl font-bold text-[#8151A3]">Order Management System</a>
            <a href="index.html" class="text-gray-600 hover:text-gray-800">Back to Main Page</a>
        </div>
    </nav>
    <div class="container mx-auto p-6" x-data="posSystem">
    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Menu Section (2/3 of screen size) -->
        <div class="w-full lg:w-2/3">
        <div id="menu-items" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="product in products" :key="product.id">
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                    <img :src="product.imageUrl" :alt="product.name" class="w-full h-48 object-cover">
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-semibold mb-2" x-text="product.name"></h3>
                        <p class="font-bold mb-3">₱<span x-text="product.price"></span></p>
                        <input type="number" min="1" x-model="product.quantity" class="border rounded px-2 py-1 mb-2 w-full">
                        <button class="bg-[#F37370] hover:bg-[#FF6F61] text-white py-1 rounded add-to-order" x-on:click="addToOrder(product)">Add</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

      <!-- Order Summary Section (2/3 of screen size) -->
            <div class="w-full lg:w-1/3 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold mb-4">Order Summary</h2>
                <ul id="orderList" class="space-y-2 mb-4">
                    <template x-for="item in order" :key="item.id">
                        <li class="flex justify-between border-b pb-1">
                            <span x-text="item.name"></span>
                            <span x-text="'x' + item.quantity"></span>
                            <span x-text="'₱' + (item.price * item.quantity).toFixed(2)"></span>
                        </li>
                    </template>
                </ul>
                <p class="font-bold text-lg mb-2">Total: ₱<span x-text="totalAmount.toFixed(2)">0.00</span></p>
                <label class="block mb-1">Money Paid: ₱</label>
                <input type="number" id="moneyPaid" min="0" class="border rounded px-2 py-1 w-full mb-2" x-model="moneyPaid">
                <p id="change" class="mb-2 text-sm text-green-600" x-text="'Change: ₱' + (moneyPaid - totalAmount).toFixed(2)"></p>
                <button id="process-order-btn" class="bg-[#8151A3] hover:bg-[#A46DC7] text-white py-2 px-4 rounded w-full" x-on:click="processOrder">Process Order</button>
            </div>
        </div>
    </div>

  <script src="assets/js/pos.alpine.js"></script>

</body>
</html>