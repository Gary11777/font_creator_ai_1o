<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css" />
    <script type="text/javascript" src="js/matrix.js"></script>
    <!-- <link rel="shortcut icon" href="pic/favicon.ico" /> -->
    <title>Font Creator v.1o</title>
</head>
<body>
    <!-- header +++ -->
    <header>
        <div class="container">
            <div class="row">
                <a href="{FILE_ID}" class="logo"><img src="images/logo.svg" alt="Logo"></a>
            </div>
            
            <div class="row">
                <nav class="main_menu_nav">
                    <ul>
                        {MENU_POINT="main_menu"}
                    </ul>
                </nav>
            </div>
            <div class="row">
                <hr class="hr_menu">
                <nav class="second_menu_nav">
                    <ul>
                        {MENU_POINT="second_menu"}
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <!-- header --- -->

    <!-- main +++ -->
    <div class="main">
        <!-- main container +++ -->
        <div class="container">
            <div class="row">
                <div class="col-20">
                    <div id="left_menu">
                        <button class="left-menu">1</button>
                        <button class="left-menu">2</button>
                        <button class="left-menu">3</button>

                        <button class="left-menu">4</button>
                        <button class="left-menu">5</button>
                        <button class="left-menu">6</button>

                        <button class="left-menu">7</button>
                        <button class="left-menu">8</button>
                        <button class="left-menu">9</button>

                        <button class="left-menu">10</button>
                        <button class="left-menu">11</button>
                        <button class="left-menu">12</button>

                        <button class="left-menu">13</button>
                        <button class="left-menu">14</button>
                        <button class="left-menu">15</button>
                    </div>
                </div>
                <div class="col-40">
                    <div class="editor-card">
                        <p class="name_of_block">Character Editor: 8×8 Pixels</p>
                        <table class="matrix8">
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>
                        <div class="button-container">
                            <button id="generate-file-btn" class="btn-generate">Generate File</button>
                            <button id="reset-btn" class="btn-reset">Reset</button>
                        </div>
                    </div>
                </div>
                <div class="col-40">
                    <div id="result_code">

                    </div>
                </div>
            </div>
        </div>
        <!-- main container --- -->
    </div>
    <!-- main --- -->

    <!-- footer +++ -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-20"></div>
                <div class="col-40"></div>
                <div class="col-40"></div>
            </div>
        </div>
    </footer>
    <!-- footer --- -->
    
    <!-- Theme Toggle Button -->
    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode">
        <span class="theme-icon">🌙</span>
    </button>
    
    <script type="text/javascript" src="js/theme.js"></script>
</body>
</html>