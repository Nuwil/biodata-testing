<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>BioData</title>
    <style>
* {
    padding: 0;
    margin: 0;
    font-family: sans-serif;
}

#hero-page {
    width: 100%;
    height: 100vh;
}

.container {
    padding: 10px 20%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.hero-bio-info {
    background: red;
    width: 100%;
    height: auto;
    padding: 1rem;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 2rem
}

.hero-right-info {
    display: flex;
    justify-content: center;
    align-items: center;
}

.hero-right-info {
    background: green;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 10rem;
    width: 10rem
}

    </style>
</head>

<body>
    <div id="hero-page">
        <div class="container">
            <div class="hero-header">
                <?php
                echo "<h1>BIO DATA</h1>";
                ?>
            </div>
            <div class="hero-right-info">
                <img src="" alt="2x2 picture">
            </div>
            <div class="hero-bio-info">
                <div class="hero-left-info">
                    <?php
                    echo "<h3>Name</h3>";
                    echo "<h3>Mobile</h3>";
                    echo "<h3>Email</h3>";
                    echo "<h3>Address</h3>";
                    ?>
                </div>
                <div class="hero-colon-mid">
                    <?php
                    echo "<h3>:</h3>";
                    echo "<h3>:</h3>";
                    echo "<h3>:</h3>";
                    echo "<h3>:</h3>";
                    ?>
                </div>
                <div class="hero-mid-info">
                    <?php
                    echo "<h3> Noel J. Gaddi  </h3>";
                    echo "<h3> +63 931 961 0078  </h3>";
                    echo "<h3> noeljgaddi@gmail.com  </h3>";
                    echo "<h3> 889 Sycamore Alley Asin Road km. 3 Baguio City  </h3>";
                    ?>
                </div>
                
            </div>
        </div>
    </div>
</body>

</html>