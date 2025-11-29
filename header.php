<?php
date_default_timezone_set("Asia/Calcutta");
?>
    <!-- HEADER CONTAINER -->
    <section class="container-fluid header-container" style="position: fixed; top: 0; left: 0; right: 0; z-index: 100;">
         <header>
            <nav class="navbar navbar-expand-lg bg-body-tertiary mx-0"> 
                <div class="container-fluid"> 
                  <a class="navbar-brand" href="#"> 
                    <img src="./_img/NEW-2022-Logo-Vision-Vise.png" height="30" alt="Vision Logo">
                    VISION 
                </a>
                  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span> 
                  </button> 
                  
                  <div class="collapse navbar-collapse" id="navbarSupportedContent"> 
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                          <a href="./index.php"><button type="button" id="btnLiveProxy" class="btn btn-warning">LIVE PROXY</button></a>
                        </li>
                       
                        <li class="nav-item">
                            <a href="./proxyHistory.php"><button type="button" id="btnProxyHistory" class="btn btn-info">HISTORY</button></a>
                      </li>
                      <li class="nav-item">
                        <a href="./proxyAdd.php"><button type="button" id="btnProxyAdd" class="btn btn-success">ADD PROXY</button></a>
                      </li>
                    </ul>
                    <!--<form class="d-flex" role="search">
                      <input class="form-control me-2" type="search" name="btnSearch" id="btnSearch" placeholder="Not working now" aria-label="Search">
                      <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>-->

                    <form class="d-flex" role="logout" action="logout.php" method="POST">
                      <?php if(isset($_SESSION['userID'])): { ?>
                        <input type="hidden" name="userID" value="<?php echo $_SESSION['userID']; ?>">
                        
                        <button class="btn btn-primary nav-item" name="btnUser"><?php echo $_SESSION['userName']; ?></button>
                        <button class="btn btn-outline-danger" type="submit" name="btnLogout">Logout</button> 
                      <?php  } endif; ?>
                    </form>
                  </div>
                </div>
              </nav>
          </header> 
        </section>
    <!-- END OF HEADER SECTION--> 
