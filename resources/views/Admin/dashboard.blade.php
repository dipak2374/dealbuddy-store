@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <title>Document</title>
    <style>     
        :root{
            --green-primary: #12c766;
            --primary-text: #0ea85a;
            --card-bg: #f3fdfa;
            --card-shadow: rgba(0,0,0,0.1);
            --icon-bg: #12c766;
            --icon-text: #ffffff;
            --info-text: #666666;
            --text-black: #000000;
            --highlight-text: #12c766;
            --table-border: #eeeeee;
            --table-header-bg: #12c766;
            --border-light: #ddd;
            --bg-white: #ffffff;
            --bg-light: #f9f9f9;
            --bg-hover: #f3fdfa;
            --bg-pagination: #f3f3f3;
            --table-row-hover-bg: #f3fdfa;
        }
        
        .admin-header{
            color: var(--primary-text);
        }

        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: var(--highlight-text);
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Dashboard</h3>
        </div>
        <div class="content">
           <div class="card">
                <h3></h3>
            </div>                
        </div>
    </div>
