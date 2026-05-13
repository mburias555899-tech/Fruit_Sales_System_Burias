<!DOCTYPE html>
<html>
<head>
    <title>Fruit Products</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #0f172a;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .menu a {
            display: block;
            padding: 12px;
            margin: 5px 0;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .menu a:hover {
            background: #1e293b;
        }

        .active {
            background: #16a34a;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            text-decoration: none;
        }

        .btn-add {
            background: #16a34a;
        }

        .btn-view {
            background: #2563eb;
        }

        .btn-edit {
            background: #f59e0b;
        }

        .btn-delete {
            background: #ef4444;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #f1f5f9;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 420px;
            border-radius: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        textarea {
            resize: none;
        }

        .close {
            float: right;
            cursor: pointer;
            font-size: 22px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            background: #dc2626;
            color: white;
            margin-top: 10px;
        }

        .logout-btn:hover {
            background: #b91c1c;
        }
    </style>
</head>

<body>

<x-app-layout>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2>🍎 Fruit Store</h2>

        <div class="menu">

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a class="active"
               href="{{ route('fruits.index') }}">
                Fruits
            </a>

            <a href="{{ route('reports.index') }}">
                Reports
            </a>

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="logout-btn">
                    Logout
                </button>
            </form>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="header">

            <h2>Fruit Products</h2>

            <button class="btn btn-add"
                    onclick="openAddModal()">
                + Add Fruit
            </button>

        </div>

        <table>

            <tr>
                <th>Fruit Name</th>
                <th>Category</th>
                <th>Price/KG</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Availability</th>
                <th>Actions</th>
            </tr>

            @foreach($fruits as $fruit)

            <tr>

                <td>{{ $fruit->fruit_name }}</td>
                <td>{{ $fruit->category }}</td>
                <td>₱{{ $fruit->price_per_kilogram }}</td>
                <td>{{ $fruit->stock_quantity }}</td>
                <td>{{ $fruit->description }}</td>

                <td>
                    {{ $fruit->availability ? 'Available' : 'Out of Stock' }}
                </td>

                <td>

                    <!-- VIEW -->
                    <button class="btn btn-view"
                        onclick="openViewModal(
                            '{{ $fruit->fruit_name }}',
                            '{{ $fruit->category }}',
                            '{{ $fruit->price_per_kilogram }}',
                            '{{ $fruit->stock_quantity }}',
                            '{{ $fruit->description }}',
                            '{{ $fruit->availability }}'
                        )">
                        View
                    </button>

                    <!-- EDIT -->
                    <button class="btn btn-edit"
                        onclick="openEditModal(
                            '{{ $fruit->id }}',
                            '{{ $fruit->fruit_name }}',
                            '{{ $fruit->category }}',
                            '{{ $fruit->price_per_kilogram }}',
                            '{{ $fruit->stock_quantity }}',
                            '{{ $fruit->description }}',
                            '{{ $fruit->availability }}'
                        )">
                        Edit
                    </button>

                    <!-- DELETE -->
                    <form method="POST"
                        action="{{ route('fruits.destroy', $fruit->id) }}"
                        style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-delete"
                            onclick="return confirm('Delete this fruit?')">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

    </div>
</div>

<!-- ADD MODAL -->
<div class="modal" id="addModal">

    <div class="modal-content">

        <span class="close"
              onclick="closeAddModal()">
              &times;
        </span>

        <h3>Add Fruit</h3>

        <form method="POST"
              action="{{ route('fruits.store') }}">

            @csrf

            <input type="text"
                   name="fruit_name"
                   placeholder="Fruit Name"
                   required>

            <input type="text"
                   name="category"
                   placeholder="Category"
                   required>

            <input type="number"
                   step="0.01"
                   name="price_per_kilogram"
                   placeholder="Price per KG"
                   required>

            <input type="number"
                   name="stock_quantity"
                   placeholder="Stock Quantity"
                   required>

            <textarea name="description"
                      placeholder="Description"></textarea>

            <select name="availability" required>
                <option value="1">Available</option>
                <option value="0">Out of Stock</option>
            </select>

            <button class="btn btn-add"
                    type="submit">
                Save Fruit
            </button>

        </form>

    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">

    <div class="modal-content">

        <span class="close"
              onclick="closeEditModal()">
              &times;
        </span>

        <h3>Edit Fruit</h3>

        <form id="editForm"
              method="POST">

            @csrf
            @method('PUT')

            <input type="text"
                   name="fruit_name"
                   id="edit_name"
                   required>

            <input type="text"
                   name="category"
                   id="edit_category"
                   required>

            <input type="number"
                   step="0.01"
                   name="price_per_kilogram"
                   id="edit_price"
                   required>

            <input type="number"
                   name="stock_quantity"
                   id="edit_stock"
                   required>

            <textarea name="description"
                      id="edit_description"></textarea>

            <select name="availability"
                    id="edit_availability">

                <option value="1">Available</option>
                <option value="0">Out of Stock</option>

            </select>

            <button class="btn btn-add"
                    type="submit">
                Update Fruit
            </button>

        </form>

    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal" id="viewModal">

    <div class="modal-content">

        <span class="close"
              onclick="closeViewModal()">
              &times;
        </span>

        <h3>Fruit Details</h3>

        <p><strong>Name:</strong> <span id="view_name"></span></p>
        <p><strong>Category:</strong> <span id="view_category"></span></p>
        <p><strong>Price:</strong> ₱<span id="view_price"></span></p>
        <p><strong>Stock:</strong> <span id="view_stock"></span></p>
        <p><strong>Description:</strong> <span id="view_description"></span></p>
        <p><strong>Availability:</strong> <span id="view_availability"></span></p>

    </div>
</div>

</x-app-layout>

<script>

function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function openEditModal(
    id,
    name,
    category,
    price,
    stock,
    description,
    availability
) {

    document.getElementById('editModal').style.display = 'flex';

    document.getElementById('edit_name').value = name;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_availability').value = availability;

    document.getElementById('editForm').action =
        "/fruits/" + id;
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function openViewModal(
    name,
    category,
    price,
    stock,
    description,
    availability
) {
    document.getElementById('viewModal').style.display = 'flex';

    document.getElementById('view_name').innerText = name;
    document.getElementById('view_category').innerText = category;
    document.getElementById('view_price').innerText = price;
    document.getElementById('view_stock').innerText = stock;
    document.getElementById('view_description').innerText = description;
    document.getElementById('view_availability').innerText =
        availability == 1 ? 'Available' : 'Out of Stock';
}

function closeViewModal() {
    document.getElementById('viewModal').style.display = 'none';
}

window.onclick = function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.style.display = 'none';
    }
}

</script>

</body>
</html>