<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaperNest Stationery™</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        header{
            width:100%;
            border-bottom:1px solid #e5e7eb;
            background:#ffffff;
            position:sticky;
            top:0;
            z-index:999;
        }

       .topbar_v2{
    width:100%;
    background:linear-gradient(90deg,#eef2ff,#f4f6ff);
    padding:8px 12px;
    border-bottom:1px solid #e5e7f5;
}

.topbar_inner{
    max-width:1150px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

.topbar_inner p{
    margin:0;
    font-size:13px;
    color:#1f2a60;
    letter-spacing:0.2px;
}

.topbar_icon{
    font-size:14px;
}

/* Mobile */
@media(max-width:650px){
    .topbar_inner p{
        font-size:12px;
    }
}


        .navbar{
            max-width:1200px;
            margin:auto;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:14px 16px;
        }

        .brand{
            font-size:22px;
            font-weight:800;
            color:#0f172a;
            letter-spacing:.5px;
        }

        .brand span{
            color:#2b59ff;
        }

        nav ul{
            list-style:none;
            display:flex;
            gap:28px;
        }

        nav ul li a{
            text-decoration:none;
            color:#1f2937;
            font-size:15px;
            font-weight:600;
            transition:.2s;
        }

        nav ul li a:hover{
            color:#2b59ff;
        }

        .actions{
            display:flex;
            align-items:center;
            gap:16px;
        }

        .actions input{
            padding:8px 12px;
            border-radius:20px;
            border:1px solid #cbd5e1;
            outline:none;
            width:170px;
            transition:.3s;
        }

        .actions input:focus{
            border-color:#2b59ff;
        }

        .cart{
            padding:6px 10px;
            border-radius:50px;
            background:#eef2ff;
            border:1px solid #c7d2fe;
            font-size:13px;
            color:#1e3a8a;
        }

        .menu-btn{
            display:none;
            cursor:pointer;
            font-size:22px;
        }

        @media(max-width:900px){
            nav ul{
                position:fixed;
                top:70px;
                right:-100%;
                flex-direction:column;
                background:#ffffff;
                width:70%;
                height:100%;
                padding:30px 20px;
                gap:20px;
                box-shadow:-5px 0 20px rgba(0,0,0,.08);
                transition:.3s;
            }

            nav ul.open{
                right:0;
            }

            .menu-btn{
                display:block;
            }

            .actions input{
                display:none;
            }
        }

       

.hero_wrap_v2{
    width:100%;
    background:linear-gradient(135deg,#eef2ff,#f8f9ff);
    padding:85px 18px 75px 18px;
}

.hero_container_v2{
    max-width:1150px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:45px;
    flex-wrap:wrap;
}

/* LEFT */
.hero_left_v2{
    flex:1;
    min-width:280px;
}

.hero_tagline_v2{
    display:inline-block;
    background:#e4e9ff;
    color:#24318f;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    letter-spacing:0.3px;
    margin-bottom:10px;
}

.hero_left_v2 h1{
    font-size:36px;
    color:#10183b;
    margin:10px 0 12px 0;
    line-height:1.3;
}

.hero_left_v2 p{
    font-size:16px;
    color:#4a4e6d;
    line-height:1.7;
    margin-bottom:22px;
}

.hero_btn_v2{
    display:inline-block;
    padding:12px 22px;
    background:#364cff;
    color:#ffffff;
    text-decoration:none;
    border-radius:8px;
    font-size:15px;
    box-shadow:0 6px 18px rgba(54,76,255,0.25);
    transition:0.35s ease;
}

.hero_btn_v2:hover{
    background:#182cff;
    transform:translateY(-2px);
}

/* RIGHT */
.hero_right_v2{
    flex:1;
    min-width:260px;
    text-align:center;
}

.hero_img_box_v2{
    background:#ffffff;
    padding:14px;
    border-radius:18px;
    box-shadow:0 12px 32px rgba(0,0,0,0.06);
    display:inline-block;
}

.hero_right_v2 img{
    width:100%;
    max-width:460px;
    border-radius:12px;
}


/* Responsive */
@media(max-width:850px){

    .hero_left_v2 h1{
        font-size:28px;
    }

    .hero_container_v2{
        text-align:center;
    }

    .hero_left_v2{
        order:2;
    }

    .hero_right_v2{
        order:1;
    }

    .hero_btn_v2{
        margin-top:5px;
    }
}



.category_wrap{
    width:100%;
    background:#f8faff;
    padding:70px 18px;
}

.category_container{
    max-width:1150px;
    margin:auto;
}

.category_head{
    text-align:center;
    max-width:720px;
    margin:auto;
    margin-bottom:30px;
}

.category_head h2{
    font-size:26px;
    color:#0f172a;
    margin-bottom:8px;
}

.category_head p{
    font-size:15px;
    color:#475569;
    line-height:1.7;
}

.category_grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.category_card{
    background:#ffffff;
    border:1px solid #e5e7eb;
    padding:22px;
    border-radius:10px;
    text-align:center;
    transition:.2s;
}

.category_card:hover{
    border-color:#c7d2fe;
    box-shadow:0 8px 24px rgba(0,0,0,.04);
}

.cat_icon{
    font-size:32px;
    margin-bottom:10px;
}

.category_card h3{
    font-size:17px;
    color:#0f172a;
    margin-bottom:6px;
}

.category_card p{
    font-size:14px;
    color:#475569;
}

/* Responsive */
@media(max-width:950px){
    .category_grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .category_grid{
        grid-template-columns:1fr;
    }
}



.about_wrap{
    width:100%;
    background:#ffffff;
    padding:70px 18px;
}

.about_container{
    max-width:1150px;
    margin:auto;
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:35px;
}

.about_text{
    flex:1;
    min-width:280px;
}

.about_text h2{
    font-size:28px;
    color:#0f172a;
    margin-bottom:12px;
}

.about_text p{
    font-size:15px;
    color:#475569;
    line-height:1.7;
    margin-bottom:16px;
}

.about_highlights{
    margin-top:8px;
}

.about_highlights div{
    font-size:14px;
    color:#1f2937;
    margin-bottom:6px;
}

.about_image{
    flex:1;
    min-width:260px;
    text-align:center;
}

.about_image img{
    width:100%;
    max-width:430px;
    border-radius:10px;
    border:1px solid #e5e7eb;
}

/* Responsive */
@media(max-width:820px){
    .about_text h2{
        font-size:24px;
    }
}


.featured_wrap{
    width:100%;
    background:#ffffff;
    padding:70px 18px;
}

.featured_container{
    max-width:1150px;
    margin:auto;
}

.featured_head{
    text-align:center;
    max-width:720px;
    margin:auto;
    margin-bottom:30px;
}

.featured_head h2{
    font-size:26px;
    color:#0f172a;
    margin-bottom:8px;
}

.featured_head p{
    font-size:15px;
    color:#475569;
    line-height:1.7;
}

.featured_grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.product_card{
    border:1px solid #e5e7eb;
    border-radius:10px;
    background:#f9fbff;
    padding:18px;
    text-align:center;
    transition:.25s;
}

.product_card:hover{
    border-color:#c7d2fe;
    box-shadow:0 10px 28px rgba(0,0,0,.05);
}

.product_img img{
    width:100%;
    border-radius:8px;
    margin-bottom:12px;
}

.product_card h3{
    font-size:17px;
    color:#0f172a;
    margin-bottom:6px;
}

.product_card p{
    font-size:14px;
    color:#475569;
    margin-bottom:10px;
}

.price_box{
    font-size:16px;
    color:#1e3a8a;
    font-weight:700;
    margin-bottom:12px;
}

.buy_btn{
    display:inline-block;
    padding:8px 16px;
    background:#2b59ff;
    color:#ffffff;
    text-decoration:none;
    border-radius:6px;
    font-size:14px;
}

/* Responsive */
@media(max-width:950px){
    .featured_grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .featured_grid{
        grid-template-columns:1fr;
    }
}


/* WHY CHOOSE US - UNIQUE UI */

.wn-whyus{
    padding:70px 0;
    background:#f5f7fb;
    font-family:system-ui, Arial;
}

.wn-whyus-wrap{
    max-width:1150px;
    margin:auto;
    padding:0 18px;
}

.wn-whyus-head{
    text-align:center;
    margin-bottom:40px;
}

.wn-whyus-head h2{
    font-size:28px;
    font-weight:700;
    color:#1f2a44;
    margin-bottom:8px;
}

.wn-whyus-head p{
    color:#54627a;
    font-size:15px;
}

.wn-whyus-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.wn-whyus-card{
    background:#ffffff;
    padding:25px 18px;
    border-radius:16px;
    border:1px solid #e4e7ef;
    box-shadow:0 6px 16px rgba(0,0,0,0.04);
    transition:0.25s ease;
}

.wn-whyus-card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 24px rgba(0,0,0,0.06);
}

.wn-icon{
    width:48px;
    height:48px;
    border-radius:50%;
    background:#e9efff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    margin-bottom:14px;
}

.wn-whyus-card h3{
    font-size:17px;
    color:#1b2336;
    margin-bottom:6px;
}

.wn-whyus-card p{
    font-size:14px;
    color:#5a647b;
    line-height:1.6;
}


/* RESPONSIVE */

@media(max-width:1000px){
    .wn-whyus-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .wn-whyus-grid{
        grid-template-columns:1fr;
    }
    .wn-whyus-head h2{
        font-size:22px;
    }
}


/* SECURE PAYMENT & TRUST BADGES */

.pn-secure{
    padding:70px 0;
    background:#f4f6fb;
    font-family:system-ui, Arial;
}

.pn-secure-wrap{
    max-width:1150px;
    margin:auto;
    padding:0 18px;
}

.pn-secure-head{
    text-align:center;
    margin-bottom:36px;
}

.pn-secure-head h2{
    font-size:26px;
    color:#1f2a44;
    font-weight:700;
    margin-bottom:8px;
}

.pn-secure-head p{
    font-size:15px;
    color:#56627a;
}

.pn-secure-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}

.pn-secure-box{
    background:#ffffff;
    border-radius:18px;
    border:1px solid #e5e8f1;
    padding:24px 18px;
    box-shadow:0 10px 26px rgba(0,0,0,0.05);
    transition:0.3s ease;
}

.pn-secure-box:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 34px rgba(0,0,0,0.07);
}

.pn-secure-ic{
    width:52px;
    height:52px;
    border-radius:14px;
    background:#e9edff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    margin-bottom:10px;
}

.pn-secure-box h3{
    font-size:17px;
    color:#1c2537;
    margin-bottom:6px;
}

.pn-secure-box p{
    font-size:14px;
    color:#5b657f;
    line-height:1.6;
}


/* TRUST BADGES ROW */

.pn-trust-logos{
    margin-top:28px;
    display:flex;
    gap:16px;
    justify-content:center;
    flex-wrap:wrap;
}

.pn-trust-logos span{
    padding:10px 16px;
    background:#ffffff;
    border-radius:14px;
    border:1px solid #e3e7f0;
    font-size:13px;
    color:#2d3a54;
    box-shadow:0 8px 20px rgba(0,0,0,0.04);
}


/* RESPONSIVE */

@media(max-width:950px){
    .pn-secure-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .pn-secure-grid{
        grid-template-columns:1fr;
    }
    .pn-secure-head h2{
        font-size:22px;
    }
}


/* CUSTOMER REVIEWS / TESTIMONIALS */

.pn-reviews{
    padding:70px 0;
    background:#ffffff;
    font-family:system-ui, Arial;
}

.pn-reviews-wrap{
    max-width:1150px;
    margin:auto;
    padding:0 18px;
}

.pn-reviews-head{
    text-align:center;
    margin-bottom:40px;
}

.pn-reviews-head h2{
    font-size:26px;
    font-weight:700;
    color:#1f2a44;
    margin-bottom:8px;
}

.pn-reviews-head p{
    font-size:15px;
    color:#5a657c;
}

.pn-reviews-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}

.pn-review-card{
    background:#f7f9ff;
    border:1px solid #e3e7f3;
    border-radius:18px;
    padding:22px 18px;
    box-shadow:0 10px 26px rgba(0,0,0,0.04);
    transition:0.3s ease;
}

.pn-review-card:hover{
    transform:translateY(-6px);
    background:#ffffff;
    box-shadow:0 16px 34px rgba(0,0,0,0.07);
}

.pn-review-stars{
    color:#f4b400;
    font-size:15px;
    margin-bottom:10px;
}

.pn-review-text{
    font-size:14px;
    color:#4e5872;
    line-height:1.7;
    margin-bottom:12px;
}

.pn-review-name{
    font-size:15px;
    color:#1f2a44;
    margin-bottom:2px;
}

.pn-review-loc{
    font-size:12px;
    color:#6c7893;
}


/* RESPONSIVE */

@media(max-width:950px){
    .pn-reviews-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .pn-reviews-grid{
        grid-template-columns:1fr;
    }
    .pn-reviews-head h2{
        font-size:22px;
    }
}

/* CONTACT / SUPPORT SECTION */

.pn-contact{
    padding:70px 0;
    background:#f6f8fc;
    font-family:system-ui, Arial;
}

.pn-contact-wrap{
    max-width:1150px;
    margin:auto;
    padding:0 18px;
}

.pn-contact-head{
    text-align:center;
    margin-bottom:40px;
}

.pn-contact-head h2{
    font-size:26px;
    color:#1f2a44;
    font-weight:700;
    margin-bottom:8px;
}

.pn-contact-head p{
    font-size:15px;
    color:#5a647c;
}


/* GRID */

.pn-contact-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}


/* LEFT INFO */

.pn-contact-info{
    display:grid;
    gap:16px;
}

.pn-info-box{
    background:#ffffff;
    border-radius:18px;
    border:1px solid #e3e7f2;
    padding:22px 18px;
    box-shadow:0 12px 28px rgba(0,0,0,0.05);
}

.pn-info-icon{
    font-size:22px;
    display:inline-block;
    margin-bottom:8px;
}

.pn-info-box h3{
    font-size:17px;
    color:#1e2640;
    margin-bottom:6px;
}

.pn-info-box p{
    font-size:14px;
    color:#5a647b;
    margin-bottom:6px;
}

.pn-info-box strong{
    font-size:14px;
    color:#1f2a44;
}


/* FORM */

.pn-contact-form{
    background:#ffffff;
    border-radius:18px;
    border:1px solid #e3e7f2;
    padding:24px 18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.06);
}

.pn-contact-form h3{
    font-size:18px;
    color:#1f2a44;
    margin-bottom:14px;
}

.pn-contact-form form{
    display:grid;
    gap:12px;
}

.pn-contact-form input,
.pn-contact-form textarea{
    width:100%;
    padding:10px 12px;
    border-radius:12px;
    border:1px solid #d8deeb;
    font-size:14px;
    outline:none;
}

.pn-contact-form textarea{
    min-height:110px;
    resize:vertical;
}

.pn-contact-form button{
    border:none;
    padding:10px 14px;
    border-radius:12px;
    background:#4159ff;
    color:#ffffff;
    font-size:14px;
    cursor:pointer;
    transition:0.25s ease;
}

.pn-contact-form button:hover{
    background:#2f44d9;
}


/* SUCCESS MESSAGE */

.pn-success-msg{
    display:none;
    margin-top:8px;
    font-size:14px;
    color:#1f7a3d;
    background:#e9f8ef;
    border:1px solid #cfeede;
    padding:8px 10px;
    border-radius:10px;
}


/* RESPONSIVE */

@media(max-width:900px){
    .pn-contact-grid{
        grid-template-columns:1fr;
    }
    .pn-contact-head h2{
        font-size:22px;
    }
}

.faq-area{
  width:100%;
  background:#f6f7fb;
  padding:70px 20px;
  display:flex;
  justify-content:center;
}

.faq-wrapper{
  max-width:950px;
  width:100%;
}

.faq-heading{
  text-align:center;
  font-size:34px;
  margin-bottom:10px;
  color:#1f2b57;
  letter-spacing:0.5px;
}

.faq-sub{
  text-align:center;
  color:#5c6180;
  margin-bottom:30px;
  font-size:15px;
}

.faq-list details{
  background:#ffffff;
  border-radius:14px;
  padding:18px 20px;
  margin-bottom:14px;
  border:1px solid #e3e4f1;
  cursor:pointer;
  transition:0.3s ease;
}

.faq-list details:hover{
  box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.faq-list summary{
  font-size:17px;
  color:#1d2450;
  font-weight:600;
  outline:none;
  list-style:none;
}

.faq-list summary::-webkit-details-marker{
  display:none;
}

.faq-list p{
  margin-top:12px;
  color:#495073;
  font-size:15px;
  line-height:1.6em;
}

@media(max-width:700px){
  .faq-heading{
    font-size:26px;
  }
  .faq-list summary{
    font-size:16px;
  }
}

.site-footer{
  width:100%;
  background:#11172c;
  color:#d6dcff;
  padding:70px 20px 0 20px;
  margin-top:40px;
}

.footer-container{
  max-width:1150px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(4,1fr);
  grid-gap:28px;
}

.footer-logo{
  font-size:24px;
  margin-bottom:12px;
  color:#ffffff;
  letter-spacing:0.6px;
}

.footer-title{
  font-size:18px;
  margin-bottom:14px;
  color:#ffffff;
}

.footer-text{
  font-size:14px;
  line-height:1.7em;
  color:#c8cff3;
  margin-bottom:8px;
}

.footer-links{
  list-style:none;
  padding:0;
}

.footer-links li{
  margin-bottom:8px;
}

.footer-links a{
  color:#c8cff3;
  text-decoration:none;
  font-size:14px;
  transition:0.3s;
}

.footer-links a:hover{
  color:#ffffff;
  padding-left:3px;
}

.newsletter-form{
  display:flex;
  gap:8px;
  margin-top:8px;
}

.newsletter-form input{
  flex:1;
  padding:10px 12px;
  border-radius:10px;
  border:none;
  outline:none;
  background:#1a2140;
  color:#ffffff;
}

.newsletter-form button{
  padding:10px 16px;
  border-radius:10px;
  border:none;
  cursor:pointer;
  background:#3f63ff;
  color:#ffffff;
  font-size:14px;
  transition:0.3s;
}

.newsletter-form button:hover{
  background:#6d85ff;
}

.footer-bottom{
  border-top:1px solid rgba(255,255,255,0.1);
  text-align:center;
  margin-top:40px;
  padding:15px 0;
  font-size:13px;
  color:#b9c2ff;
}

@media(max-width:950px){
  .footer-container{
    grid-template-columns:repeat(2,1fr);
  }
}

@media(max-width:650px){
  .footer-container{
    grid-template-columns:1fr;
  }
  .site-footer{
    padding-top:50px;
  }
}

section{
  scroll-margin-top:90px;   
}




    </style>

</head>
<body>

 <header>
   <div class="topbar_v2">
   <div class="topbar_inner">
        <span class="topbar_icon">📦</span>
        <p>Fast & Reliable Delivery Across The United States</p>
   </div>
   </div>

    <div class="navbar">

        <div class="brand">
            <span>PaperNest</span> Stationery
        </div>

        <div class="menu-btn" onclick="toggleMenu()">☰</div>

        <nav>
            <ul id="menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#shop">Shop</a></li>
                <li><a href="#categories">Categories</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

        <div class="actions">
            <input type="text" placeholder="Search stationery...">
            <div class="cart">
                🛒 Cart (0)
            </div>
        </div>

    </div>
</header>

<section class="hero_wrap_v2"id="home">
    <div class="hero_container_v2">

        <div class="hero_left_v2">

            <span class="hero_tagline_v2">
                Trusted USA Based Stationery Store
            </span>

            <h1>
                Smart & Simple Stationery For Everyday Life
            </h1>

            <p>
                Discover thoughtfully–designed stationery supplies for learning,
                working and daily organization. We deliver quality essentials
                across the United States with dependable service.
            </p>

            <a href="#shop" class="hero_btn_v2">
                Browse Products
            </a>
        </div>

        <div class="hero_right_v2">
            <div class="hero_img_box_v2">
                <img src="images/banner.jpg" alt="Stationery Collection">
            </div>
        </div>

    </div>
</section>

<section class="category_wrap"id="categories">
    <div class="category_container">

        <div class="category_head">
            <h2>Shop by Stationery Category</h2>
            <p>
                Explore everyday stationery items organized into simple categories.
                Find useful supplies for school, office and home use.
            </p>
        </div>

        <div class="category_grid">

            <div class="category_card">
                <div class="cat_icon">✏️</div>
                <h3>Writing Essentials</h3>
                <p>Pens, pencils and everyday writing tools.</p>
            </div>

            <div class="category_card">
                <div class="cat_icon">📒</div>
                <h3>Notebooks & Paper</h3>
                <p>Notebooks, pads and paper supplies.</p>
            </div>

            <div class="category_card">
                <div class="cat_icon">📎</div>
                <h3>Office Desk Items</h3>
                <p>Clips, files and organizing tools.</p>
            </div>

            <div class="category_card">
                <div class="cat_icon">🎒</div>
                <h3>School Stationery</h3>
                <p>Simple essentials for students.</p>
            </div>

        </div>

    </div>
</section>

<section class="about_wrap" id="about">
    <div class="about_container">

        <div class="about_text">
            <h2>About PaperNest Stationery™</h2>

            <p>
                PaperNest Stationery™ is an online stationery store based in the United States,
                offering everyday writing and office essentials for students, professionals
                and home users. Our focus is on simple, useful and reliable stationery
                that fits naturally into daily routines.
            </p>

            <p>
                We carefully select products that are practical, comfortable to use
                and suitable for regular work and study environments. Our goal is to
                provide customers with an easy and transparent shopping experience,
                supported by friendly assistance whenever needed.
            </p>

            <div class="about_highlights">
                <div>
                    ✔ Everyday stationery products
                </div>
                <div>
                    ✔ Peaceful & simple shopping experience
                </div>
                <div>
                    ✔ USA-based customer support
                </div>
            </div>
        </div>

        <div class="about_image">
            <img src="images/about.jpg" 
                 alt="About PaperNest Stationery">
        </div>

    </div>
</section>

<section class="featured_wrap" id="shop">
    <div class="featured_container">

        <div class="featured_head">
            <h2>Featured Stationery Picks</h2>
            <p>
                A small selection of everyday stationery items that customers
                commonly purchase for work, study and home use.
            </p>
        </div>

        <div class="featured_grid">

            <div class="product_card">
                <div class="product_img">
                    <img src="images/p1.jpg" alt="Pen Set">
                </div>
                <h3>Smooth Writing Pen Set</h3>
                <p>Comfortable everyday pen set suitable for regular writing.</p>
                <div class="price_box">$9.99</div>
                <a href="#contact" class="buy_btn">View Details</a>
            </div>

            <div class="product_card">
                <div class="product_img">
                    <img src="images/p2.jpg" alt="Notebook">
                </div>
                <h3>Soft Cover Notebook</h3>
                <p>Simple notebook for school, office and personal notes.</p>
                <div class="price_box">$6.49</div>
                <a href="#contact" class="buy_btn">View Details</a>
            </div>

            <div class="product_card">
                <div class="product_img">
                    <img src="images/p3.jpg" alt="Paper Pack">
                </div>
                <h3>Paper Writing Pack</h3>
                <p>Quality paper for printers, documents and writing.</p>
                <div class="price_box">$12.95</div>
                <a href="#contact" class="buy_btn">View Details</a>
            </div>

            <div class="product_card">
                <div class="product_img">
                    <img src="images/p4.jpg" alt="Desk Supplies">
                </div>
                <h3>Desk Supply Set</h3>
                <p>Useful everyday organizing tools for office desks.</p>
                <div class="price_box">$14.50</div>
                <a href="#contact" class="buy_btn">View Details</a>
            </div>

        </div>

    </div>
</section>

<section class="wn-whyus">
    <div class="wn-whyus-wrap">

        <div class="wn-whyus-head">
            <h2>Why Shoppers Trust PaperNest</h2>
            <p>Your reliable US-based stationery partner for daily essentials.</p>
        </div>

        <div class="wn-whyus-grid">

            <div class="wn-whyus-card">
                <div class="wn-icon">✓</div>
                <h3>Quality You Can Rely On</h3>
                <p>Every product is checked for durability so your stationery lasts longer.</p>
            </div>

            <div class="wn-whyus-card">
                <div class="wn-icon">🚚</div>
                <h3>Fast Nationwide Delivery</h3>
                <p>Orders are shipped quickly from our US-based fulfillment partners.</p>
            </div>

            <div class="wn-whyus-card">
                <div class="wn-icon">💬</div>
                <h3>Friendly Support Team</h3>
                <p>We’re here to assist you with product questions or order help.</p>
            </div>

            <div class="wn-whyus-card">
                <div class="wn-icon">🔒</div>
                <h3>Secure Shopping</h3>
                <p>Your privacy & payment details are always protected and encrypted.</p>
            </div>

        </div>

    </div>
</section>

<section class="pn-secure">
    <div class="pn-secure-wrap">

        <div class="pn-secure-head">
            <h2>Safe & Secure Shopping</h2>
            <p>Your payments are protected with industry-standard security and trusted gateways.</p>
        </div>

        <div class="pn-secure-grid">

            <div class="pn-secure-box">
                <div class="pn-secure-ic">🔐</div>
                <h3>Encrypted Checkout</h3>
                <p>All transactions are encrypted to help keep your information private and protected.</p>
            </div>

            <div class="pn-secure-box">
                <div class="pn-secure-ic">💳</div>
                <h3>Trusted Payment Partners</h3>
                <p>We support secure and widely-used US-based payment providers.</p>
            </div>

            <div class="pn-secure-box">
                <div class="pn-secure-ic">🛡️</div>
                <h3>Fraud Protection</h3>
                <p>Extra validation systems help prevent unauthorized activity on your orders.</p>
            </div>

        </div>

        <div class="pn-trust-logos">
            <span>Visa</span>
            <span>Mastercard</span>
            <span>American Express</span>
            <span>Discover</span>
        </div>

    </div>
</section>

<section class="pn-reviews">
    <div class="pn-reviews-wrap">

        <div class="pn-reviews-head">
            <h2>What Our Customers Say</h2>
            <p>Real experiences from shoppers who trust PaperNest for their stationery needs.</p>
        </div>

        <div class="pn-reviews-grid">

            <div class="pn-review-card">
                <div class="pn-review-stars">★★★★★</div>
                <p class="pn-review-text">
                    “Great selection of stationery items at fair prices. My order arrived neatly packed and on time.”
                </p>
                <h4 class="pn-review-name">Alex M.</h4>
                <span class="pn-review-loc">Texas, USA</span>
            </div>

            <div class="pn-review-card">
                <div class="pn-review-stars">★★★★★</div>
                <p class="pn-review-text">
                    “Customer service was friendly and quick to respond. The quality of the notebooks is excellent.”
                </p>
                <h4 class="pn-review-name">Emily R.</h4>
                <span class="pn-review-loc">California, USA</span>
            </div>

            <div class="pn-review-card">
                <div class="pn-review-stars">★★★★☆</div>
                <p class="pn-review-text">
                    “Very smooth shopping experience. I’ll definitely order again for my office supplies.”
                </p>
                <h4 class="pn-review-name">Daniel K.</h4>
                <span class="pn-review-loc">New York, USA</span>
            </div>

        </div>

    </div>
</section>

<section class="pn-contact"id="contact">
    <div class="pn-contact-wrap">

        <div class="pn-contact-head">
            <h2>Need Help? We’re Here for You</h2>
            <p>If you have any questions about your order or products, feel free to reach out.</p>
        </div>

        <div class="pn-contact-grid">

            <div class="pn-contact-info">
                <div class="pn-info-box">
                    <span class="pn-info-icon">📧</span>
                    <h3>Email Support</h3>
                    <p>Our team responds to messages as quickly as possible.</p>
                    <strong>support@paperneststore.com</strong>
                </div>

                <div class="pn-info-box">
                    <span class="pn-info-icon">📍</span>
                    <h3>USA-Based Store</h3>
                    <p>We proudly serve customers across the United States.</p>
                    <strong>PaperNest Stationery — USA</strong>
                </div>
            </div>

            <div class="pn-contact-form">
                <h3>Send Us a Message</h3>

                <form id="contactForm">
                    <input type="text" placeholder="Your Name" required>
                    <input type="email" placeholder="Your Email" required>
                    <input type="text" placeholder="Subject" required>
                    <textarea placeholder="Write your message here..." required></textarea>

                    <button type="submit">Submit Message</button>

                    <p id="formMsg" class="pn-success-msg">
                        Thanks for submitting your message. Our team will get back shortly.
                    </p>
                </form>
            </div>

        </div>

    </div>
</section>

<section class="faq-area">
  <div class="faq-wrapper">

    <h2 class="faq-heading">Frequently Asked Questions</h2>
    <p class="faq-sub">Helpful answers about our stationery store & services</p>

    <div class="faq-list">

      <details>
        <summary>Do you deliver stationery products across the USA?</summary>
        <p>Yes — we ship to all states across the USA through trusted delivery partners.</p>
      </details>

      <details>
        <summary>How long does the delivery usually take?</summary>
        <p>Most orders are delivered within 3–6 business days depending on your location.</p>
      </details>

      <details>
        <summary>Can I return or exchange a product?</summary>
        <p>Absolutely. Unused items can be returned within 7 days of delivery.</p>
      </details>

      <details>
        <summary>Which payment methods do you accept?</summary>
        <p>We accept debit/credit cards, secured online banking & verified wallet payments.</p>
      </details>

      <details>
        <summary>Is my personal data kept private?</summary>
        <p>Yes — we follow strict privacy & data protection guidelines for customer safety.</p>
      </details>

    </div>
  </div>
</section>

<footer class="site-footer">

  <div class="footer-container">

    <!-- BRAND -->
    <div class="footer-box">
      <h3 class="footer-logo">PaperNest Stationery</h3>
      <p class="footer-text">
        Your trusted USA-based destination for premium office & study essentials.
        Quality stationery delivered with care.
      </p>
    </div>

    <!-- LINKS -->
    <div class="footer-box">
      <h4 class="footer-title">Quick Links</h4>
      <ul class="footer-links">
        <li><a href="#">Home</a></li>
        <li><a href="#">Shop Categories</a></li>
        <li><a href="#">Popular Products</a></li>
        <li><a href="#">Customer Support</a></li>
      </ul>
    </div>

    <!-- STORE INFO -->
    <div class="footer-box">
      <h4 class="footer-title">Store Info</h4>
      <p class="footer-text">Serving customers across the United States</p>
      <p class="footer-text">Support Hours: Mon–Sat</p>
      <p class="footer-text">Email: care@paperneststore.com</p>
    </div>

    <!-- NEWSLETTER -->
    <div class="footer-box">
      <h4 class="footer-title">Stay Updated</h4>
      <p class="footer-text">Get updates on new arrivals & offers</p>

      <form class="newsletter-form" onsubmit="event.preventDefault();alert('Thanks for subscribing!');">
        <input type="email" placeholder="Enter your email" required>
        <button type="submit">Join Now</button>
      </form>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2025 PaperNest Stationery — All Rights Reserved</p>
  </div>

</footer>


<script>
const headerHeight = 90;   

document.querySelectorAll('.navlink').forEach(link=>{
    link.addEventListener('click', function(e){
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        const y = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

        window.scrollTo({
            top: y,
            behavior: 'smooth'
        });
    });
});
</script>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
    e.preventDefault();

    document.getElementById("formMsg").style.display = "block";

    this.reset();
});
</script>

<script>
    function toggleMenu(){
        document.getElementById("menu").classList.toggle("open");
    }
</script>
</body>
</html>