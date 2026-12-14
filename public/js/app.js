//Immediately-Invoked Function Expression (IIFE)
(function () {
    // Este es el id de la ventana modal
    const infoProduct = $("#infoProduct");

    // Evento click en todos los enlaces del producto con clase `open-info-product`
    $("a.open-info-product").click(function (event) {
        // Nos prevenimos de que el enlace no recargue la página
        event.preventDefault();

        // Hemos añadido el atributo `data-id` para poder saber que producto pedir 
        const id = $(this).attr('data-id');
        // Esta es la ruta a la api
        const href = `/api/productos/${id}`;
        fetch(href)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Cuando devuelve los datos, `data` tiene los datos en json y ya puedo
                // sustituir la plantilla con los datos correctos
                $(infoProduct).find("#productName").text(data.name);
                $(infoProduct).find("#productPrice").text(data.price);
                $(infoProduct).find("#productImage").attr("src", "/img/" + data.photo);

                // Mostrar la ventana
                infoProduct.modal('show');
            })
            .catch(error => {
                console.error('Error al cargar el producto:', error);
            });
    });
    // La ventana tiene un botón con la clase `closeInfoProduct` que haremos que esconda la modal
    $(".closeInfoProduct").click(function (e) {
        infoProduct.modal('hide');
    });

    // Ventana modal del carrito
    const cartModal = $("#cart-modal");

    $("a.open-cart-product").click(function (event) {
        event.preventDefault();

        const id = $(this).attr('data-id');
        const href = `/cart/add/${id}`;
        fetch(href)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                cartModal.find("#data-container img").attr("src", "/img/" + data.photo).attr("alt", data.name);
                cartModal.find("#data-container .name").text(data.name);
                cartModal.find("#data-container .price").text("$" + Number(data.price).toFixed(2));
                cartModal.find("#data-container #quantity").val(data.quantity);

                cartModal.modal('show');
            })
            .catch(error => {
                console.error('Error al añadir el producto al carrito:', error);
            });
    });

    $(".closeCart").click(function () {
        cartModal.modal('hide');
    });
    cartModal.find('update').click(function (e) {
        e.prevenDefault();

        const input = cartModal.find('#quantity');
        const id = input.data("id");
        const quantity = Number(input.val());
        if (!Number.isInteger(quantity) || quantity <= 0) {
            console.error("La cantidad no es valida");
            return;
        }
        fetch("/cart/product/update", {
            method: "PATCH",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ id: id, quantity: quantity })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                cartModal.find("#productName").text(data.name);
                cartModal.find("#productPrice").text("$" + Number(data.price).toFixed(2));
                cartModal.find("#productImage").attr("src", "/img/" + data.photo).attr("alt", data.name);
                cartModal.find("#quantity").val(data.quantity);
            })
            .catch(error => {
                console.error("Error al actualizar el producto: ", error);
            })
    })
})();