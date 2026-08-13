<?php
include 'db.php';

?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
        >
            <div class="container">
                <a class="navbar-brand" href="#">Navbar</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page"
                                >Home
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Add Menu Items</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                id="dropdownId"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                                >View Menu</a
                            >
                            <div
                                class="dropdown-menu"
                                aria-labelledby="dropdownId"
                            >
                                <a class="dropdown-item" href="#"
                                    >Chinese</a
                                >
                                <a class="dropdown-item" href="#"
                                    >South indian</a
                                >
                                <a class="dropdown-item" href="#"
                                    >North indian</a
                                >
                            </div>
                        </li>
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                        
                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                            Logout
                        </button>
                      </nav>
                      <div class="card" text center>
                        <img class="card-img-top" src="https://www.fryingpanadventures.com/wp-content/uploads/2020/10/image-137-scaled-e1604152201367.jpeg" alt="Title" />
                        <div class="card-body">
                            <h4 class="card-title">Chinese</h4>
                            <p class="card-text">Chinese food is a vast culinary tradition divided into regional styles in China (like Sichuan, Cantonese, and Shandong) as well as popular adapted global variants like Indo-Chinese cuisine (Hakka noodles, Manchurian) and Westernized takeout. </p>
                        </div>
                      </div>
                      <div class="card text-center">
                        <img class= "card-img-top" src="https://sukhis.com/app/uploads/2022/04/image3-4.jpg" alt="Title" />
                        <div class="card-body">
                            <h4 class="card-title">South indian</h4>
                            <p class="card-text">South Indian food centers on rice, lentils, coconut, and fresh spices like curry leaves and mustard seeds. Iconic dishes include crispy dosa crepes, soft idli rice cakes, and savory lentil sambar soup. </p>
                        </div>
                      </div>
                      <div class="card text-center">
                        <img class="card-img-top" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTczVhWD95eKdrjUA1O0QhahMBN5x4Osh0shxixFYMZafm1Z8VNbTk7BgQ&s=10" alt="Title" />
                        <div class="card-body">
                            <h4 class="card-title">North indian</h4>
                            <p class="card-text">North Indian food is rich and varied, known for thick gravies, dairy products like paneer, ghee, and cream, and breads like naan and roti. Popular options include paneer butter masala, dal makhani, chole bhature, and biryani. </p>
                        </div>
                      </div>
                    

                      
                    <div id="carouselId" class= "carousel slide" data-bs-ride="carousel">
                        <ol class="carousel-indicators">
                            <li
                                data-bs-target="#carouselId"
                                data-bs-slide-to="0"
                                class="active"
                                aria-current="true"
                                aria-label="First slide"
                            ></li>
                            <li
                                data-bs-target="#carouselId"
                                data-bs-slide-to="1"
                                aria-label="Second slide"
                            ></li>
                            <li
                                data-bs-target="#carouselId"
                                data-bs-slide-to="2"
                                aria-label="Third slide"
                            ></li>
                        </ol>
                        <div class="carousel-inner" role="listbox">
                            <div class= "carousel-item active" >
                                <img
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSeyMhxD66D_dNbbkYsTk-JCOl-iUTDX65tYlKQLmLmkTriL99iHl0K9hWT&s=10"
                                    class="w-10 a-block  "
                                    alt="First slide"
                                />
                            </div>
                            <div class="carousel-item">
                                <img
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQrgOSqpkXrdsBEUhQMH5x2mDoue2f9bKGQ8PoaiYQdMCK7xonwF66K9GVL&s=10"
                                    class="w-10 a-block"
                                    alt="Second slide"
                                />
                            </div>
                            <div class="carousel-item">
                                <img
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjfXOMLl5_a3dqXlpds4ndn_WPGPNLuQy7LowXhTUqiUx6Jdr90tZ28_M&s=10"
                                    class="w-10 a-block "
                                    alt="Third slide"
                                />
                            </div>
                        </div>
                        <button
                            class="carousel-control-prev"
                            type="button"
                            data-bs-target="#carouselId"
                            data-bs-slide="prev"
                        >
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button
                            class="carousel-control-next"
                            type="button"
                            data-bs-target="#carouselId"
                            data-bs-slide="next"
                        >
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    
                </div>
            </div>
      
        </form>
        <header>
            <!-- place navbar here -->
        </header>
        <main></main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
            
        ></script>
    </body>
</html>
