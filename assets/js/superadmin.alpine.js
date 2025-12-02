
document.addEventListener('alpine:init', () => {
    Alpine.data('superadminUserManagement', () => ({
        users: [],
        newUser: {
            username: '',
            password: '',
            role: 'admin' 
        },
        currentUserId: null,

        init() {
            this.currentUserId = document.body.dataset.userId ? parseInt(document.body.dataset.userId) : null;
            this.fetchUsers();
        },

        fetchUsers() {
            fetch('../api/users.php', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(users => {
                    this.users = users;
                })
                .catch(error => console.error('Error fetching users:', error));
        },

        addUser(event) {
            event.preventDefault();

            fetch('../api/users.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(this.newUser)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message
                        });
                        this.fetchUsers();
                        this.newUser = {
                            username: '',
                            password: '',
                            role: 'admin'
                        }; // Reset form
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: data.message
                        });
                    }
                })
                .catch(error => console.error('Error adding user:', error));
        },

        toggleUserStatus(userId, currentStatus) {
            const newStatus = currentStatus === 'active' ? 'suspended' : 'active';

            fetch('../api/users.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: userId,
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message
                        });
                        this.fetchUsers();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: data.message
                        });
                    }
                })
                .catch(error => console.error('Error toggling user status:', error));
        }
    }));
});
