
document.addEventListener('alpine:init', () => {
    Alpine.data('posSystem', () => ({
        products: [],
        order: [],
        moneyPaid: '',
        
        init() {
            this.loadProducts();
        },

        loadProducts() {
            fetch('api/products.php', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(products => {
                    this.products = products.map(product => {
                        const imageUrl = product.image_path.startsWith('http') ? product.image_path : `${product.image_path}`;
                        return { ...product,
                            imageUrl: imageUrl,
                            quantity: 1 // Default quantity for adding to order
                        };
                    });
                })
                .catch(error => console.error('Error fetching products:', error));
        },

        addToOrder(productToAdd) {
            let existingItem = this.order.find(orderItem => orderItem.id === productToAdd.id);

            if (existingItem) {
                existingItem.quantity += productToAdd.quantity;
            } else {
                this.order.push({ ...productToAdd
                });
            }
        },

        processOrder() {
            const total = this.totalAmount;
            const paid = parseFloat(this.moneyPaid);

            if (isNaN(paid) || paid < total) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Insufficient payment. Please pay the full amount.'
                });
                return;
            }

            const change = paid - total;

            fetch('api/orders.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        order: this.order.map(item => ({
                            id: item.id,
                            quantity: item.quantity,
                            price: item.price
                        })),
                        total,
                        paid,
                        change
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: `Thanks for your order! Change: ₱${change.toFixed(2)}`
                        });
                        this.order = [];
                        this.moneyPaid = '';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: data.message
                        });
                    }
                })
                .catch(error => {
                    console.error('Error processing order:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'An unexpected error occurred. Please try again.'
                    });
                });
        },

        get totalAmount() {
            return this.order.reduce((acc, item) => acc + (item.price * item.quantity), 0);
        }
    }));
});
