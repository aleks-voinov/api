const apiUrl = 'http://localhost/api/items.php';
const table = document.getElementById('productsTable');
const result = document.getElementById('result');

function getProducts() {
    fetch(apiUrl)
        .then(res => res.json())
        .then(data => {
            table.innerHTML = '';
            data.forEach(p => {
                table.innerHTML += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.title}</td>
                        <td>${p.price}</td>
                        <td>${p.description}</td>
                        <td>${p.category || ''}</td>
                        <td><img src="${p.image_url}" width="50"></td>
                    </tr>
                `;
            });
            result.textContent = 'GET successful';
        })
        .catch(err => result.textContent = err);
}

function createProduct() {
    // Validate required fields
    if (!title.value || !price.value || !description.value) {
        result.textContent = 'Please fill in Title, Price, and Description';
        return;
    }

    // Prepare the data
    const newProduct = {
        title: title.value.trim(),
        price: parseFloat(price.value),
        description: description.value.trim(),
        category: category.value.trim(),
        image_url: image_url.value.trim()
    };

    // Send POST request
    fetch(apiUrl, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(newProduct)
    })
    .then(res => {
        if (!res.ok) throw new Error(`HTTP error! Status: ${res.status}`);
        return res.json();
    })
    .then(data => {
        // Show response
        result.textContent = JSON.stringify(data, null, 2);

        // Refresh product cards
        getProducts();

        // Clear input fields
        title.value = '';
        price.value = '';
        description.value = '';
        category.value = '';
        image_url.value = '';
    })
    .catch(err => {
        console.error('POST error:', err);
        result.textContent = 'Error sending POST request';
    });
}

function updateProduct() {
    fetch(`${apiUrl}?id=${productId.value}`, {
        method: 'PUT',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            title: title.value,
            price: price.value,
            description: description.value
        })
    })
    .then(res => res.json())
    .then(data => {
        result.textContent = JSON.stringify(data, null, 2);
        getProducts();
    });
}

function deleteProduct() {
    fetch(`${apiUrl}?id=${productId.value}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => {
            result.textContent = JSON.stringify(data, null, 2);
            getProducts();
        });
}
