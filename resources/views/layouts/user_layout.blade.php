<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('./css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('./css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .home {
        height: 70vh;
        background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
          url('{{ asset('img/home_bg.jpg') }}') center/cover no-repeat;
          
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #fff;
        text-align: center;
    }
    .home h1 {
        font-size: 4rem;
        font-weight: 800;
        letter-spacing: 2px;
    }
    .home p {
        font-size: 1.3rem;
        opacity: 0.9;
    }

    /* Category Buttons */
    .category-btn {
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 500;
        transition: 0.3s;
    }
    .category-btn:hover {
        transform: translateY(-3px);
    }

    /* Cards */
    .meal-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        transition: 0.3s;
    }
    .meal-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 22px rgba(0,0,0,0.18);
    }
    .meal-card img {
        height: 230px;
        object-fit: cover;
    }

    .price-tag {
        font-weight: bold;
        font-size: 1.2rem;
        color: #28a745;
    }
     .footer-section {
        background: #111;
        overflow-x: hidden;
    }

    .footer-text {
        color: #ccc;
        line-height: 1.7;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-content: center;
    }
    . .social-icons {
        margin-top: 15px;
        display: flex;
        justify-content: center;
        gap: 20px;
        line-height: 4;
    }
    .social-icons a {
        font-size: 1.4rem;
        color: #ccc;
        transition: 0.3s;
        
    }

    .social-icons a:hover {
        color: #fff;
        transform: translateY(-3px);
    }

    .footer-line {
        border-color: #333;
    }
    </style>
</head>
<body>
    
<div class="home">
    <h1>Gourmet Haven</h1>
    <p>Savor the finest culinery creations</p>
</div>


<h1 class="text-center my-5 fw-bold">Our Menu</h1>

    <div class="container">
    @yield('content')
    </div>
<footer class="footer-section mt-5 pt-5 pb-3 text-light">
    <div class="container">

        <div class="row gy-4">

            <!-- Column 1 -->
            <div class="text-center ">
                <h4 class="fw-bold mb-3">Gourmet Haven</h4>
                <p class="footer-text">
                    123 Culinary Street,Foodville<br>
                    Open Tue-Sun: 11am - 10pm
                </p>
                   <div class="social-icons ">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>

        <hr class="footer-line my-4">

        <p class="text-center small text-secondary m-0">
            © 2025 Gourmet Haven — All Rights Reserved.
        </p>

    </div>
</footer>
</body>
</html>