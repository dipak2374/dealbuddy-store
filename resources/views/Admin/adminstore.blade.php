@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <title>Document</title>
    <style>
        :root {
            --green-primary: #12c766;
            --green-dark: #0ea85a;
            --green-light: #f3fdfa;
            --yellow-accent: #fff400;

            --text-black: #000;
            --text-dark: #333;
            --text-gray: #666;
            --text-white: #fff;

            --bg-white: #ffffff;
            --bg-light: #12c766;

            --border-light: #eee;
            --border-gray: #d1d5db;

            --success: green;
            --danger: red;

            --pagination-bg: #000;
            --pagination-hover: #333;
            --pagination-disabled: #666;

            --shadow-card: 0 10px 30px rgba(0,0,0,0.1);
        }

        .admin-header{
            color: #0ea85a;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
    
        .stat-card {
            background: var(--green-light);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: center;
            gap: 15px;
        }
    
        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--green-primary);
            color: var(--text-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    
        .stat-info h4 {
            font-size: 20px;
            margin: 0;
        }
    
        .stat-info p {
            font-size: 13px;
            color: var(--text-gray);
            margin: 0;
        }

        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: #12c766;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--green-dark);
        }

        .add-btn {
            background: var(--green-primary);
            color: var(--text-white);
            padding: 10px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
        }
    
        .add-btn:hover {
            color: var(--text-black);
            background: var(--yellow-accent);
        }
    
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
    
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
            font-size: 14px;
        }
    
        table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--text-white);
        }
    
        table tr:hover {
            background: var(--green-light);
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Store Management</h3>
        </div>
        <div class="content">
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalstore ?? $physical_store->count() }}</h4>
                        <p>Total Store</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
                    <div class="stat-info">
                        <h4>{{ $physicalCount ?? $physical_store->where('type', 'physical')->count() }}</h4>
                        <p>Physical Store</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user"></i></div>
                    <div class="stat-info">
                        <h4>{{ $onlineCount ?? $physical_store->where('type', 'online')->count() }}</h4>
                        <p>Online Store</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="table-header">
                    <h3>Store List</h3>
                    <a href="{{ route('Admin.store.create') }}" class="add-btn">+ Add Sales</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($physical_store as $store)
                        <tr>
                            <td>{{ $store->id }}</td>
                            <td>{{ $store->name }}</td>
                            <td>
                                <img src="{{ asset($store->image) }}" width="100">
                            </td>
                            <td>{{ $store->type }}</td>
                            <td class="action-btn">
                                <a href="{{ route('Admin.store.edit', $store) }}" title="Edit"><i class="fas fa-edit" style="color: blue;"></i></a>
                                <form action="{{ route('Admin.store.destroy', $store) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border:none;background:transparent;color:#000;cursor:pointer" onclick="return confirm('Are you sure?')"><i class="fas fa-trash delete" style="color: red "></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>