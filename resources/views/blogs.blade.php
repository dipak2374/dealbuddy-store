@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blogs Header</title>

<style>
    body{
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .blogs-container{
        max-width: 1320px;
        margin: 0 auto;
    }

    .blogs-header{
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .blogs-header h2{
        margin: 0;
        font-size: 24px;
        font-weight: bold;
    }

    .search-box{
        position: relative;
    }

    .search-box input{
        padding: 10px 35px 10px 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        width: 350px;
        height: 40px;
    }

    .search-box input:focus{
        border-color: #007bff;
    }

    .search-box i{
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #555;
        cursor: pointer;
    }
</style>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</head>
<body>

<div class="blogs-container">
    <div class="blogs-header">
        <h2>Blogs</h2>
        <div class="search-box">
            <input type="text" placeholder="Search Blog">
            <i class="fas fa-search"></i>
        </div>
    </div>
</div>

</body>
</html>

@include('layout.footer')