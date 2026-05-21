function initPayPalButton() {
    paypal.Buttons({
        style: {
            shape: 'rect',
            color: 'gold',
            layout: 'vertical',
            label: 'paypal',
        },

      
        createOrder: function (data, actions) {
            var total_price = window.total_price;
            return actions.order.create({
                purchase_units: [{"amount":{"currency_code":"AUD","value": total_price}}]
            });
        },

       
        onApprove: function (data, actions) {
            return actions.order.capture().then(function(orderData) {
                console.log("Capture result:", orderData);
                alert("PayPal Payment Completed! Saving your order...");
                window.location.replace("save_order.php");
            });
        },

        onError: function (err) {
            console.error("PayPal Error:", err);
            const element = document.getElementById('paypal-button-container');
            element.innerHTML = '<h3 style="color:red;">Unable to process the payment</h3>';
        }

    }).render('#paypal-button-container');
}

initPayPalButton();