
document.addEventListener('alpine:init', () => {
    Alpine.data('adminProductManagement', () => ({
        products: [],
        newProduct: {
            name: '',
            price: '',
            image_upload: null,
            image_url: ''
        },
        init() {
            this.fetchProducts();
        },
        fetchProducts() {
            fetch('../api/products.php', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(products => {
                    this.products = products.map(product => {
                        const imageUrl = product.image_path.startsWith('http') ? product.image_path : `../${product.image_path}`;
                        return { ...product,
                            imageUrl: imageUrl
                        };
                    });
                })
                .catch(error => console.error('Error fetching products:', error));
        },
        addProduct(event) {
            event.preventDefault();

            const formData = new FormData();
            formData.append('name', this.newProduct.name);
            formData.append('price', this.newProduct.price);
            if (this.newProduct.image_upload) {
                formData.append('image_upload', this.newProduct.image_upload);
            }
            if (this.newProduct.image_url) {
                formData.append('image_url', this.newProduct.image_url);
            }

            fetch('../api/products.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message
                        });
                        this.fetchProducts();
                        this.newProduct = {
                            name: '',
                            price: '',
                            image_upload: null,
                            image_url: ''
                        }; // Reset form
                        // Reset file input manually if needed
                        const fileInput = document.getElementById('image_upload');
                        if (fileInput) fileInput.value = '';

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: data.message
                        });
                    }
                })
                .catch(error => console.error('Error adding product:', error));
        },
        handleImageUpload(event) {
            this.newProduct.image_upload = event.target.files[0];
        }
    }));
});
