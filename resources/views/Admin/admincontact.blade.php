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
            <h3>Contact Management</h3>
        </div>
        @if(session('success'))
            <p style="color:green;text-align:center;">{{ session('success') }}</p>
        @endif
        <div class="content">
            <div class="card">
                <div class="table-header">
                    <h3>Contact List</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone number</th>
                            <th>Subject</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>{{ $contact->subject }}</td>
                            <td>{{ $contact->message }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
           </div>
        </div>
    </div>
</body>
</html>