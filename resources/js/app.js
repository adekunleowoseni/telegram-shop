import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Product Manager for Alpine.js
window.productManager = function() {
    return {
        selected: [],
        selectAll: false,
        openBulkDelete: false,
        openDelete: false,
        openAddProduct: false,
        openEditProduct: false,
        deleteId: null,
        editProduct: null,
        
        toggleAll(products) {
            if (this.selectAll) {
                this.selected = products.map(p => p.id);
            } else {
                this.selected = [];
            }
        },
        
        confirmBulkDelete() {
            this.openBulkDelete = true;
        },
        
        confirmDelete(id) {
            this.deleteId = id;
            this.openDelete = true;
        },
        
        openEditModal(product) {
            this.editProduct = product;
            this.openEditProduct = true;
        },
        
        deleteImage(productId, index) {
            if (confirm('Are you sure you want to delete this image?')) {
                fetch('/vendor/products/' + productId + '/images/' + index, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.editProduct.images.splice(index, 1);
                        alert('Image deleted successfully!');
                    } else {
                        alert('Failed to delete image.');
                    }
                })
                .catch(error => {
                    console.error('Error deleting image:', error);
                    alert('Failed to delete image.');
                });
            }
        },
        
        closeModals() {
            this.openBulkDelete = false;
            this.openDelete = false;
            this.deleteId = null;
            this.openAddProduct = false;
            this.openEditProduct = false;
            this.editProduct = null;
        }
    }
}

Alpine.start();
