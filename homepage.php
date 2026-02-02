<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="carousel.css">
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
      @font-face {
    font-family: headingregular;
    src: url(HeadingNowTrial-64Regular.ttf);
}
@font-face {
    font-family: headingmedium;
    src: url(HeadingNowTrial-65Medium.ttf);
}
@font-face {
    font-family: headingbold;
    src: url(HeadingNowTrial-66Bold.ttf);
}
@font-face {
    font-family: headingextrabold;
    src: url(HeadingNowTrial-67Extrabold.ttf);
}
@font-face {
    font-family: headingheavy;
    src: url(HeadingNowTrial-68Heavy.ttf);
}


/* tt interphases font */

@font-face {
    font-family: interphases-thin;
    src: url(TT\ Interphases\ Pro\ Trial\ Thin.ttf);
}
@font-face {
    font-family: interphases-regular;
    src: url(TT\ Interphases\ Pro\ Trial\ Regular.ttf);
}
@font-face {
    font-family: interphases-medium;
    src: url(TT\ Interphases\ Pro\ Trial\ Medium.ttf);
}
@font-face {
    font-family: interphases-light;
    src: url(TT\ Interphases\ Pro\ Trial\ Light.ttf);
}
@font-face {
    font-family: interphases-extralight;
    src: url(TT\ Interphases\ Pro\ Trial\ ExtraLight.ttf);
}
@font-face {
    font-family: interphases-extrabold;
    src: url(TT\ Interphases\ Pro\ Trial\ ExtraBold.ttf);
}
@font-face {
    font-family: interphases-demibold;
    src: url(TT\ Interphases\ Pro\ Trial\ DemiBold.ttf);
}
@font-face {
    font-family: interphases-bold;
    src: url(TT\ Interphases\ Pro\ Trial\ Bold.ttf);
}
@font-face {
    font-family: interphases-extrabold;
    src: url(TT\ Interphases\ Pro\ Trial\ Black.ttf);
}
@font-face {
    font-family: interphases-black;
    src: url(TT\ Interphases\ Pro\ Trial\ Black.ttf);
}
@font-face {
    font-family: interphases-extrabolditalic;
    src: url(TT\ Interphases\ Pro\ Trial\ ExtraBold\ Italic.ttf);
}
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body{
  width: 100%;
}
header {
    width: 100%;
    background-color:#008849;
    display: flex;
    padding: 10px 15px;
}
@media (max-width: 700px){
  header {
    height: 80px;
    padding: 0px 5px;
  }
}
#img-div{
    width: 300px;
    height: 100px;
}
    @media (max-width: 700px) {
       #img-div{
            height: 100%;
            padding: 8px;
            width: 100%;
        }
    }
#name-div{
    height: fit-content;
    margin: auto 10px;
    color: white;
    width: 200%;
}
    #name-div p{
      font-family: interphases-regular;
      line-height: 0.3;
      display: block;
    }
    @media (max-width: 700px) {
        #name-div p{
            font-size: 5px;
            width: 100%;
            line-height: 0;
            display: none;
        }
    }
    #name-div span{
      line-height: 0.5;
      font-family: interphases-black;
      font-size: 38px;
      width: 100%;
    }   
    @media (max-width: 700px) {
        #name-div span{
            font-size: 20px;
            width: 500px;

        }
    }
#search-div{
    margin: auto 10px auto auto;
    width: 290px;
    display: flex;
}
#search-div input[type=search]{
    padding: 8px 5px 8px 40px;
    border: none;
    border-radius: 20px;
    background-image: url('magnifying-glass-solid-full.svg');
    background-position: 8px 9px; 
    background-repeat: no-repeat;
    background-size: 20px;
    width: 290px;
}
    @media (max-width: 700px) {
        #search-div input[type=search]{
            width: 120px;
        }
    }
#buttons{
    width: 100%;
    padding: 0;
    justify-content: center;
}
header{
    top: 0;
    z-index: 99;
    position: sticky;
}
nav{
    display: flex;
}
nav input[type=button]{
    flex: 1;
    padding: 1rem;
    padding: 8px 12px;
    margin: 0px auto 0px -5px;
    border-left: 1px solid #008849;
    border-right: 1px solid #008849;
    border-bottom: none;
    border-top: none;
    width: 184.05px;
    background-color:#00703C;
    color: white;
    justify-content: center;
    font-family: interphases-medium;
    font-size: 13px;
}
    @media (max-width: 700px) {
      nav input[type=button]{
        width: 5px;
        font-size: 7px;
      }
}

/* footer css */

.footer-main{
  display: grid;
  justify-content: center;
  grid-template-columns: 33% 33% 33%;
  grid-template-rows: 300px 250px 200px;
    width: 100%;
    background-color: #008849;
    padding: 30px 40px;
    height: 10%;
    
}
    @media (max-width: 700px) {
      .footer-main {
        grid-template-columns: minmax(100px, 1fr);
        height: 100%;
      }
}
#footer1{
    margin-right: 100px;
}
#footer1, #footer2, #footer3{
    width: 100%;
}

#footer-name-school{
    font-family: interphases-extrabold;
    color: white;
    font-size: 30px;
    line-height: 1;
    margin-top: 30px;
}
#footer-address-school{
    font-family: interphases-medium;
    color: white;
}
#footer-quick-link, #footer-socials, #footer-contact{
    font-family: interphases-bold;
    color: white;
    font-size: 20px;
}
    @media (max-width: 700px) {
      #footer-quick-link, #footer-socials, #footer-contact {
        font-size: 15px;
      }
}
#footer-quick-link{
    padding-left: 30px;
}
ul li{
    text-decoration: none;
    list-style: none;
    font-family: interphases-regular;
    line-height: 1.8;
}
ul li a{
    color: white;
    text-decoration: none;
}
#footer3{
    color: white;
}
.logo-icon{
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}
#logo{
    background-color: rgba(0, 0, 0, 0.289);
    width: 40px;
    height: 40px;
    border-radius: 50%;
   
}
#sub-contact{
    font-family: interphases-regular;
}

    /* end header & footer css */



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
      font-family: interphases-extrabolditalic;
      font-size: 60px;
    }
    @media (max-width: 700px) {
      #text-carousel{
        font-size: 40px;
      }
    }
    #carousel-deets{
      text-align: center;
      width: 100%;
    }
    .header-newsevent{
      background-color: #00703C;
      width: 95%;
      height: 70px;
      margin: 0px 40px 0px 40px;
    }
    @media (max-width: 700px){
      .header-newsevent{
        width: 83%;
        height: 55px;
      }
    }
    .header-newsevent p{
      color: white;
      padding: 7px 20px;
      font-size: 40px;
      font-family: interphases-black;
    }
        @media (max-width: 700px){
      .header-newsevent p{
        font-size: 25px;
      }
    }

    .news-event-panel{
      display: grid;
      justify-content: center;
      grid-template-columns: 50% 50%;
      grid-template-rows: 500px 500px;
      gap: 20px;
      padding: 10px;
      width: 96%;
      row-gap: 190px;
      height: 600px;
      margin: auto;
    }
    @media (max-width: 700px) {
      .news-event-panel {
        grid-template-columns: minmax(100px, 1fr);
        margin-bottom: 100px;
        height: 1250px;
      }
    }
    .image-container-news{
      width: 90%;
      height: 50%;
      margin: 20px 30px;
      background-color: green;
    }
    .image-container-news img{
      object-fit: cover;
    }
    .news-panel{
      margin-right: 30px;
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
      font-family: interphases-extrabold;
      font-size: 30px;
      color: #00703c;
      line-height: 1;
      margin-top: 20px;
      transition: 0.5s ease;
    }
    #header-news:hover{
      color: #00a95a;
    }
    #subhead-news{
      font-family: interphases-regular;
    }
    #date-news-event{
      font-size: 12px;
      font-family: interphases-thin;
    }
    #read-more{
      padding: 4px 12px;
      font-family: interphases-medium;
      border: 1px solid grey;
      border-radius: 8px;
      font-size: 13px;
      transition: 0.3s ease;
    }
    #read-more:hover{
      background-color: #00703c;
      color: white;
      border: 1px solid #f5f1f1;
    }
    </style>
</head>
<body>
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
          <img src="lhsbg.jpg" alt="" width="100%" height="150%" id="carousel-img">
            <div class="container">
              <div class="carousel-caption text-start">
                <div id="carousel-deets">
                <img src="Lagro_High_School_logo.png" alt="" width="220px" height="220px" id="lhs-logo-carousel">
                <h1 id="text-carousel">Be a SMART Lagronian.</h1>
                </div>
                <p>
                </p>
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
      <div class="header-newsevent">
        <p>NEWS AND EVENTS</p>
      </div>
      <div class="news-event-panel">
        <div class="news-panel">
            <div class="image-container-news">
            <img src="journ.jpg" alt="" width="110%" height="100%">
            <p id="header-news">LHS' Ang Pahatid and The Courier Bags Awards at DSPC</p>
            <p id="subhead-news">Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
              sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
              Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut 
              aliquip ex ea commodo consequat.</p>
               <p id="date-news-event">January 28, 2026</p>
              <input type="button" value="Read More" id="read-more">
          </div>
          
        </div>
        <div class="event-panel">
            <div class="image-container-news">
            <img src="prom.jpg" alt="" width="100%" height="100%">
            <p id="header-news">LHS Promenade</p>
            <p id="subhead-news">Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
              sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
              Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut 
              aliquip ex ea commodo consequat.</p>
              <p id="date-news-event">January 30, 2026</p>
               <input type="button" value="Read More" id="read-more">
          </div>
        </div>
      </div>

      <div class="header-newsevent">
        <p>LATEST ISSUANCES</p>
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
<script>
    // When the user scrolls down 80px from the top of the document, resize the navbar's padding and the logo's font size
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 80 || document.documentElement.scrollTop > 80) {
    document.getElementById("navbar").style.padding = "30px 10px";
    document.getElementById("logo").style.fontSize = "25px";
  } else {
    document.getElementById("navbar").style.padding = "80px 10px";
    document.getElementById("logo").style.fontSize = "35px";
  }
}
</script>
<script src="bootstrap.bundle.min.js"></script>
</html>