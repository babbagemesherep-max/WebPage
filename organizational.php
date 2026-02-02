<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizational Chart</title>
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
      color: #2d5630;
      font-family: headingbold;
      font-size: 60px;
    }
    #carousel-deets{
      text-align: center;
      width: 100%;
    }
    .header-newsevent{
      background-color: #00703c;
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
    }
    #header-news{
      font-family: headingbold;
      font-size: 30px;
      color: #00703c;
      line-height: 1;
      margin-top: 20px;
    }
    #subhead-news{
      font-family: headingregular;
    }
    .dept-title{
        width: 100%;
        font-family: interphases-extrabold;
        font-size: 40px;
        text-align: center;
        margin-top: 30px;
        color: #00703c;
    }
    .dept-head{
        display: flex;
        background-color: #00703c;
        width: 340px;
        padding: 15px;
        border-radius: 20px;
        margin: auto;
    }
    .image-container-head{
        background-color: white;
        width: 70px;
        height: 70px;
        border-radius: 100px;
    }
    .dept-head-details{
        margin: 10px;
    }
    #name-dept-head{
        color: white;
        font-family: interphases-bold;
        font-size: 20px;
        line-height: 1;
    }
    #position-dept-head{
        color: white;
        font-family: interphases-regular;
        font-size: 13px;
        line-height: 0;
    }
    #divv{
        width: 100%;
    }
    #dept-members{
        width: 170px;
        height: 160px;
        padding: 20px 20px;
        justify-content: center;
        align-items: center;
        text-align: center;
        margin: 20px;
    }
    .image-container-members{
        background-color: #00703c;
        width: 60px;
        height: 60px;
        border-radius: 100px;
        margin: auto;
    }
    #name-dept-member{
        font-family: interphases-bold;
        line-height: 1;
        margin-top: 15px;
        font-size: 18px;
    }
    #position-dept-member{
        font-family: interphases-regular;
        line-height: 0;
        font-size: 13px;
    }
    .members-main{
        display: flex;
    }
    </style>
</head>
<body>
     <div class="main-container">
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
        <p class="dept-title">TLE/TVL DEPARTMENT</p>
        <hr color="#2d5630">
        <div id="divv">
        <div class="dept-head">
            <div class="image-container-head"></div>
            <div class="dept-head-details">
                <p id="name-dept-head">Name Here</p>
                <p id="position-dept-head">Department Head</p>
            </div>
        </div>
</div>
<div class="members-main">
    <div id="dept-members">
        <div class="image-container-members"></div>
        <div class="dept-members-details">
            <p id="name-dept-member">Name Here</p>
            <p id="position-dept-member">Position Here</p>
        </div>
</div>
    <div id="dept-members">
        <div class="image-container-members"></div>
        <div class="dept-members-details">
            <p id="name-dept-member">Name Here</p>
            <p id="position-dept-member">Position Here</p>
        </div>
</div>    
    <div id="dept-members">
        <div class="image-container-members"></div>
        <div class="dept-members-details">
            <p id="name-dept-member">Name Here</p>
            <p id="position-dept-member">Position Here</p>
        </div>
</div>
    <div id="dept-members">
        <div class="image-container-members"></div>
        <div class="dept-members-details">
            <p id="name-dept-member">Name Here</p>
            <p id="position-dept-member">Position Here</p>
        </div>
</div>
    <div id="dept-members">
        <div class="image-container-members"></div>
        <div class="dept-members-details">
            <p id="name-dept-member">Name Here</p>
            <p id="position-dept-member">Position Here</p>
        </div>
</div>        
    <div id="dept-members">
        <div class="image-container-members"></div>
        <div class="dept-members-details">
            <p id="name-dept-member">Name Here</p>
            <p id="position-dept-member">Position Here</p>
        </div>
</div>   
    </div>
    </div>
    </main>
</div>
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