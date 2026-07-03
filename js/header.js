let header =`
    <div class="container">
        <div class="logo">
            <img src="./img/logo.png" alt="Carworld Logo">
        </div>
        <ul id="nav-link">
            <a href="#" class="nav-link">HOME</a>
            <a href="#" class="nav-link">SERVICES</a>
            <li>
                <a href="#" class="nav-link">INVENTORY</a>
                <ul class="downdrop">
                    <div class="part">
                    <il><a href="#">Inventory Style 01</a></il>
                    <il><a href="#">Inventory Style 02</a></il>
                    <il><a href="#">Single Inventory</a></il>
                    </div>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-link">NEWS</a>
                <ul class="downdrop">
                    <div class="part">
                    <il><a href="#">Blog Default</a></il>
                    <il><a href="#">Blog Large Image</a></il>
                    <il><a href="#">Blog Single Post</a></il>
                    </div>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-link">PAGES</a>
                <ul class="downdrop">
                    <div class="part">
                    <il><a href="#">About Us</a></il>
                    <il><a href="#">Sell A Car</a></il>
                    <il><a href="#">Select Vehicle Compare</a></il>
                    <il><a href="#">Vehicle Comparison</a></il>
                    <il><a href="#">FAQ's</a></il>
                    <il><a href="#">Loan Calculator</a></il>
                    </div>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-link">SHOP</a>
                <ul class="downdrop">
                    <div class="part">
                    <il><a href="./Our Shop.html">Our Shop</a></il>
                    <il><a href="#">Shop Single</a></il>
                    <il><a href="#">Shoping Cart</a></il>
                    <il><a href="#">CheckOut</a></il>
                    <il><a href="#">Account</a></il>
                    </div>
                </ul>
            </li>
            <a href="cart.html" class="nav-link">CART</a>
            <div class="cart">
                <button><i class="fas fa-shopping-cart"></i></button>
                <span>0</span>
            </div>
        </ul>
    </div>`;

document.querySelector(".header").innerHTML = header;
