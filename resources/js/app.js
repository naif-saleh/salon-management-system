// Receipt printing functionality
window.printReceipt = function(transactionId) {
    // Find receipt element
    const receiptElement = document.getElementById(`receipt-${transactionId}`);
    if (receiptElement) {
        // Show receipt
        receiptElement.classList.remove('hidden');
        
        // Wait for Livewire to update the DOM, then print
        setTimeout(() => {
            window.print();
            
            // Hide receipt after printing (user can cancel print dialog)
            setTimeout(() => {
                receiptElement.classList.add('hidden');
            }, 1000);
        }, 500);
    }
};

