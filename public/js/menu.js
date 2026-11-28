
document.addEventListener("DOMContentLoaded", () => {
    const order = new Map();

    const DISCOUNT_LIMIT = 7000;
    const DISCOUNT_RATE = 0.10;

    const orderItems = document.getElementById("orderItems");
    const orderToggle = document.getElementById("orderToggle");
    const orderDetails = document.getElementById("orderDetails");
    const orderChevron = document.getElementById("orderChevron");
    const clearOrder = document.getElementById("clearOrder");

    const itemCount = document.getElementById("itemCount");
    const dockTotal = document.getElementById("dockTotal");

    const regularSubtotalElement = document.getElementById("regularSubtotal");
    const discountAmountElement = document.getElementById("discountAmount");
    const comboSubtotalElement = document.getElementById("comboSubtotal");
    const grandTotalElement = document.getElementById("grandTotal");
    const discountHint = document.getElementById("discountHint");

    function formatPrice(value) {
        return "$" + value.toLocaleString("es-AR");
    }

    function getItemKey(name, type) {
        return `${type}-${name}`;
    }

    // AGREGAR UN PRODUCTO
    document.querySelectorAll(".add-button").forEach(button => {
        button.addEventListener("click", () => {
            const name = button.dataset.name;
            const price = Number(button.dataset.price);
            const type = button.dataset.type;

            const key = getItemKey(name, type);

            if (order.has(key)) {
                order.get(key).quantity++;
            } else {
                order.set(key, {
                    name: name,
                    price: price,
                    type: type,
                    quantity: 1
                });
            }

            updateOrder();
        });
    });

    // RESTAR O ELIMINAR UNA UNIDAD
    orderItems.addEventListener("click", event => {
        const button = event.target.closest("[data-action]");

        if (!button) return;

        const key = button.dataset.key;
        const action = button.dataset.action;

        if (!order.has(key)) return;

        const item = order.get(key);

        if (action === "remove") {
            item.quantity--;

            if (item.quantity <= 0) {
                order.delete(key);
            }
        }

        if (action === "add") {
            item.quantity++;
        }

        updateOrder();
    });

    // VACIAR TODO EL PEDIDO
    clearOrder.addEventListener("click", () => {
        order.clear();
        updateOrder();
    });

    // ABRIR Y CERRAR EL RESUMEN
    orderToggle.addEventListener("click", () => {
        const isOpen = !orderDetails.classList.contains("d-none");

        orderDetails.classList.toggle("d-none");
        orderToggle.setAttribute("aria-expanded", String(!isOpen));

        orderChevron.innerHTML = isOpen
            ? '<i class="bi bi-chevron-up"></i>'
            : '<i class="bi bi-chevron-down"></i>';
    });

    // ACTUALIZAR PEDIDO Y TOTALES
    function updateOrder() {
        let regularSubtotal = 0;
        let comboSubtotal = 0;
        let totalQuantity = 0;

        orderItems.innerHTML = "";

        if (order.size === 0) {
            const emptyMessage = document.createElement("p");
            emptyMessage.className = "empty-order mb-0";
            emptyMessage.textContent = "Todavía no agregaste productos.";

            orderItems.appendChild(emptyMessage);
        }

        order.forEach((item, key) => {
            const subtotal = item.price * item.quantity;

            totalQuantity += item.quantity;

            if (item.type === "combo") {
                comboSubtotal += subtotal;
            } else {
                regularSubtotal += subtotal;
            }

            const row = document.createElement("div");
            row.className = "order-item-row";

            const info = document.createElement("div");
            info.className = "order-item-info";

            const name = document.createElement("strong");
            name.className = "order-item-name";
            name.textContent = item.name;

            const unitPrice = document.createElement("small");
            unitPrice.className = "order-item-unit-price";
            unitPrice.textContent = `${formatPrice(item.price)} c/u`;

            info.appendChild(name);
            info.appendChild(unitPrice);

            const controls = document.createElement("div");
            controls.className = "order-item-controls";

            const removeButton = document.createElement("button");
            removeButton.type = "button";
            removeButton.className = "quantity-button";
            removeButton.dataset.action = "remove";
            removeButton.dataset.key = key;
            removeButton.setAttribute("aria-label", `Quitar una unidad de ${item.name}`);
            removeButton.innerHTML = '<i class="bi bi-dash-lg"></i>';

            const quantity = document.createElement("span");
            quantity.className = "order-item-quantity";
            quantity.textContent = item.quantity;

            const addButton = document.createElement("button");
            addButton.type = "button";
            addButton.className = "quantity-button";
            addButton.dataset.action = "add";
            addButton.dataset.key = key;
            addButton.setAttribute("aria-label", `Agregar una unidad de ${item.name}`);
            addButton.innerHTML = '<i class="bi bi-plus-lg"></i>';

            controls.appendChild(removeButton);
            controls.appendChild(quantity);
            controls.appendChild(addButton);

            const subtotalElement = document.createElement("strong");
            subtotalElement.className = "order-item-subtotal";
            subtotalElement.textContent = formatPrice(subtotal);

            row.appendChild(info);
            row.appendChild(controls);
            row.appendChild(subtotalElement);

            orderItems.appendChild(row);
        });

        // DESCUENTO: SOLO PRODUCTOS INDIVIDUALES
        let discount = 0;

        if (regularSubtotal >= DISCOUNT_LIMIT) {
            discount = regularSubtotal * DISCOUNT_RATE;
        }

        // LOS COMBOS NO RECIBEN DESCUENTO
        const total = regularSubtotal - discount + comboSubtotal;

        // ACTUALIZAR CANTIDAD DE PRODUCTOS
        itemCount.textContent = totalQuantity === 1
            ? "1 producto"
            : `${totalQuantity} productos`;

        // ACTUALIZAR IMPORTES
        regularSubtotalElement.textContent = formatPrice(regularSubtotal);
        discountAmountElement.textContent = "−" + formatPrice(discount);
        comboSubtotalElement.textContent = formatPrice(comboSubtotal);
        grandTotalElement.textContent = formatPrice(total);
        dockTotal.textContent = formatPrice(total);

        // MENSAJE DEL DESCUENTO
        if (regularSubtotal >= DISCOUNT_LIMIT) {
            discountHint.textContent =
                "¡Ya tenés activado el 10% de descuento en tus productos individuales! Los combos mantienen su precio.";
        } else {
            const missing = DISCOUNT_LIMIT - regularSubtotal;

            discountHint.textContent =
                `Te faltan ${formatPrice(missing)} en productos individuales para activar el 10% de descuento. Los combos no cuentan para el mínimo.`;
        }
    }

    updateOrder();
});
