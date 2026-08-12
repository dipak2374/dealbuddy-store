@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .admin-header{
            color: #0ea85a;
        }
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    
        .table-header {
            color: #0ea85a;
        }

        .add-btn {
            background: #12c766;
            color: #fff;
            padding: 10px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
        }
    
        .add-btn:hover {
            color: #000;
            background: #fff400;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
    
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }
    
        table th {
            background: #12c766;
            font-weight: 600;
            color: #fff;
        }
    
        table tr:hover {
            background: #f3fdfa;
        }

        .action-btn a {
            margin-right: 8px;
            color: black;
            text-decoration: none;
            font-size: 14px;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 12px;
            color: var(--text-white);
        }
    
        .badge-active { background: green; }
        .badge-inactive { background: red; }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Deals Coupons Management</h3>
        </div>
        <div class="content">
            <div class="card">
                <div class="table-header">
                    <h3>Coupons list</h3>
                    <a href="{{ route('Admin.coupon.create') }}" class="add-btn">+ add coupon</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Location</th>
                            <th>Code</th>
                            <th>Status</th>
                            <th>Expires_in</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($coupon->image)
                                    <img src="{{ asset('storage/'.$coupon->image) }}" width="40">
                                    @else
                                    <img src="https://placehold.co/40x40">
                                    @endif
                                </td>
                                <td>{{ $coupon->category }}</td>
                                <td>{{ $coupon->type }}</td>
                                <td>{{ $coupon->description }}</td>
                                <td>{{ $coupon->location }}</td>
                                <td>{{ $coupon->code }}</td>
                                <td>
                                    @if($coupon->status === 'active')
                                        <span class="badge badge-active">Active</span>
                                    @else
                                        <span class="badge badge-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $coupon->expires_in }}</td>
                                <td class="action-btn">
                                    <!-- Edit Button -->
                                    <a href="{{ route('Admin.coupon.edit',$coupon->id) }}"><i class="fas fa-edit" style="color: blue;"></i></a>
                                    <form action="{{ route('Admin.coupon.destroy', $coupon->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="border:none;background:transparent;color:#000;cursor:pointer"><i class="fas fa-trash delete"   style="color: red;"></i></button>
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