<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: ../login.php');
    exit();
}
$title = "Manage Products";
include 'header.php';
?>
<body class="bg-gray-100 text-gray-800">
    <?php include 'navbar.php'; ?>
    <div class="container mx-auto p-6" x-data="adminProductManagement">
        <div class="bg-white p-8 rounded-lg shadow-md mb-6">
            <h2 class="text-xl font-semibold mb-4">Add New Product</h2>
            <form id="add-product-form" enctype="multipart/form-data" x-on:submit.prevent="addProduct">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Product Name</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" type="text" placeholder="Product Name" x-model="newProduct.name">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="price">Price</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="price" name="price" type="number" step="0.01" placeholder="Price" x-model="newProduct.price">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image_url">Image URL</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="image_url" name="image_url" type="text" placeholder="https://example.com/image.jpg" x-model="newProduct.image_url">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Or Upload Image</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="image_upload" name="image_upload" type="file" x-on:change="handleImageUpload($event)">
                </div>
                <button class="bg-[#8151A3] hover:bg-[#A46DC7] text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                    Add Product
                </button>
            </form>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4">Products List</h2>
            <table class="min-w-full bg-white">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4">Image</th>
                        <th class="py-2 px-4">Name</th>
                        <th class="py-2 px-4">Price</th>
                        <th class="py-2 px-4">Added By</th>
                        <th class="py-2 px-4">Date Added</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="product in products" :key="product.id">
                        <tr>
                            <td class="border px-4 py-2"><img :src="product.imageUrl" :alt="product.name" class="h-16 w-16 object-cover"></td>
                            <td class="border px-4 py-2" x-text="product.name"></td>
                            <td class="border px-4 py-2" x-text="product.price"></td>
                            <td class="border px-4 py-2" x-text="product.added_by"></td>
                            <td class="border px-4 py-2" x-text="product.date_added"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="../assets/js/admin.alpine.js"></script>
</body>
</html>