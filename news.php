<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="carousel.css">
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
      body{
        background-color: #f5f1f1;
      }
    #carousel-img{
      opacity: 0.2;
    }
    #lhs-logo-carousel{
      position: relative;
      bottom: 55px;
    }
    #text-carousel{
      position: relative;
      bottom: 40px;
      color: #00703c;
      font-family: interphases-extrabold;
      font-size: 60px;
    }
    #carousel-deets{
      text-align: left;
      width: 100%;
    }
    .header-newsevent{
      background-color: #00703C;
      width: 95%;
      height: 70px;
      margin: 0px 40px 0px 40px;
    }
    .header-newsevent p{
      color: white;
      padding: 7px 20px;
      font-size: 40px;
      font-family: headingheavy;
    }
    .news-event-panel{
      display: flex;
      width: 95%;
      margin: 0px 20px 0px 10px;
    }
    .image-container-news{
      width: 100%;
      height: 50%;
      margin: 20px 30px;
    }
    .image-container-news img{
      object-fit: cover;
    }
    .news-panel{
      margin-right: 20px;
      transition: 0.5s ease;
    }
    .news-panel:hover, .event-panel:hover{
      transform: scale(1.01);
      cursor: pointer;
    }
    .event-panel{
      transition: 0.5s ease;      
    }

    #header-news{
      font-family: interphases-bold;
      font-size: 30px;
      color: #00703c;
      line-height: 1;
      margin-top: 20px;
    }
    #subhead-news{
      font-family: headingregular;
    }
    #sub-text-carousel{
        color: #00703c;
        font-family: interphases-medium;
    }
    #carousel-btn{
        background-color: #00703c;
        font-family: interphases-bold;
        border: none;
    }
    #main-news-div{
      display: flex;
      width: 97%;
      padding: 40px 40px 0px 70px;
    }
    #news-details-div{
      background-color: #008849;
      width: 100%;
      position: absolute;
      bottom: 380px;
      height: 40px;
      padding: 5px 8px;
      color: white;
    }
    #news-with-deets{
      width: 100%;
      display: inline-block;
      position: relative;
    }
    #news-one{
      position: relative;
      margin-right: 60px;
    }
    #news-name{
      font-family: interphases-bold;
      font-size: 20px;
    }
    #caption-news{
      margin-top: 20px;
      text-align: justify;
      font-family: interphases-regular;
    }
    #writer{
      font-family: interphases-medium;
    }
    #news-date{
      font-family: interphases-regular;
    }

    </style>
</head>
<body>
  <div class="main-container"></div>
    <header>
        <div id="img-div"><img src="Lagro_High_School_logo.png" alt="" width="100%" height="100%"></div>
        <div id="name-div">
            <p>Department of Education</p>
            <p>Schools Division Office - Quezon City</p>
            <span>LAGRO HIGH SCHOOL</span>
        </div>
        <div id="search-div">
            <input type="search" name="search" id="search">
        </div>
    </header>
    <div id="buttons">
        <nav>
        <input type="button" value="PRE-ENROLLMENT">
        <input type="button" value="ORGANIZATIONAL CHART">
        <input type="button" value="NEWS">
        <input type="button" value="ANNOUNCEMENTS">
        <input type="button" value="ABOUT">
        <input type="button" value="CONTACT US">
        <input type="button" value="MISSION & VISION">
        </nav>
    </div>
    <main>
          <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
          <img src="lhsbg2.jpg" alt="" width="100%" height="150%" id="carousel-img">
            <div class="container">
              <div class="carousel-caption text-start">
                <div id="carousel-deets">
                <h1 id="text-carousel">Lagro High School opens Early Registration</h1>
                <p id="sub-text-carousel">
                  Heads up, Incoming Grade 7 and 11 Learners! LHS opens Early Registration for S.Y. '26-'27.
                </p>
                <p><a class="btn btn-lg btn-primary" href="#" id="carousel-btn">Click here for more details.</a></p>
                </div>
                <p>
                </p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img src="image.png" alt="">
            <div class="container">
              <div class="carousel-caption">
                <h1>Another example headline.</h1>
                <p>
                  Some representative placeholder content for the second slide
                  of the carousel.
                </p>
                <p><a class="btn btn-lg btn-primary" href="#">Learn more</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect
                width="100%"
                height="100%"
                fill="var(--bs-secondary-color)"
              ></rect>
            </svg>
            <div class="container">
              <div class="carousel-caption text-end">
                <h1>One more for good measure.</h1>
                <p>
                  Some representative placeholder content for the third slide of
                  this carousel.
                </p>
                <p>
                  <a class="btn btn-lg btn-primary" href="#">Browse gallery</a>
                </p>
              </div>
            </div>
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
        <hr style="height: 3px; width: 90%; border: 2px solid #00703c; margin: auto;"> 

    <div id="main-news-div">
      <div id="news-one">
      <div id="news-with-deets">
      <img src="journ.jpg" alt="" id="news-image" width="100%" height="100%">
      <div id="news-details-div"><span id="news-name">LHS Promenade</span><span id="news-date"> | Feb 2026</span> </div>
      </div>

      <div id="caption-news">
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
              sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
              Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut 
              aliquip ex ea commodo consequat.</p>
              <p id="writer">via Adriane Maxilom | TVL News</p>
      </div>
      </div>
      <div id="news-two">
        <div id="news-with-deets">
      <img src="journ.jpg" alt="" id="news-image" width="100%" height="100%">
      <div id="news-details-div"><span id="news-name">LHS Promenade</span><span id="news-date"> | Feb 2026</span> </div>
      </div>

            <div id="caption-news">
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
              sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
              Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut 
              aliquip ex ea commodo consequat.</p>
              <p id="writer">via Adriane Maxilom | TVL News</p>
      </div>
      </div>

      </div>
    </div>

    </main>
    <footer>
      <div class="footer-main">
      <div id="footer1">
        <img src="Lagro_High_School_logo.png" alt="" width="90px" height="90px">
        <p id="footer-name-school">LAGRO HIGH SCHOOL</p>
        <p id="footer-address-school">Misa de Gallo St. corner Ascension Ave., Barangay Greater Lagro, Novaliches, Quezon City, Metro Manila, Philippines </p>
      </div>
      <div id="footer2">
        <p id="footer-quick-link">Quick Links</p>
        <ul>
          <li><a href="#">Quick Link</a></li>
          <li><a href="#">Quick Link</a></li>
          <li><a href="#">Quick Link</a></li>
          <li><a href="#">Quick Link</a></li>
          <li><a href="#">Quick Link</a></li>
          <li><a href="#">Quick Link</a></li>
        </ul>
    </div>
      <div id="footer3">
        <p id="footer-socials">Socials</p>
        <div class="logo-icon">
          <div id="logo"></div>
          <div id="logo"></div>
          <div id="logo"></div>
          <div id="logo"></div>
          <div id="logo"></div>
        </div>
        <p id="footer-contact">Contact Us</p>
        <p id="sub-contact">
          +63 987 654 3210 <br>
          +63 987 654 3210 <br>
          lagrohs2026@gmail.com
        </p>
      </div>
</div>
    </footer>
</body>
</html>