            document.addEventListener('DOMContentLoaded', () => {
                const removeButtons = document.querySelectorAll('button.bg-destructive');
                removeButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        const row = button.closest('tr');
                        row.remove();
                        updateCartTotal();
                    });
                });
                const updateCartTotal = () => {
                    // Logic to update cart total can be implemented here
                    console.log('Cart total updated');
                };
            });