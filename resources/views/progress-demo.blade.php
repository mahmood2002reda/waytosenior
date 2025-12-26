<!doctype html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Progress Demo</title>
</head>

<body>

<table id="items-table" border="1">
    <thead>
        <tr>
            <th>الاسم</th>
            <th>السعر</th>
            <th>الوحدة</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

@vite(['resources/js/app.js'])

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof window.Echo === 'undefined') {
        return;
    }

    window.Echo.channel('items')
        .listen('.item.created', (e) => {
            console.log(' صنف جديد وصل', e.item);
            addItemToTable(e.item);
        });

    function addItemToTable(item) {
        const row = `
            <tr>
                <td>${item.item_name}</td>
                <td>${item.sale_price}</td>
                <td>${item.sale_unit}</td>
            </tr>
        `;
        document.querySelector('#items-table tbody')
            .insertAdjacentHTML('afterbegin', row);
    }
});
</script>

</body>
</html>
