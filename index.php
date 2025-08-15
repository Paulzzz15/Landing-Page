<?php
// You can change these values to make the page dynamic
$name = "John Paul";
$title = "Landing Page";
$image = "catt.jpg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="style.css">
    <title><?php echo $title; ?></title>
</head>
<body>
   
    <section>
        <div class="content">
            <div class="main-content">
                <h1 data-aos="fade-right" data-aos-duration="1500" data-aos-delay="600">Hi! I Am</h1>
                <span data-aos="fade-left" data-aos-duration="1500" data-aos-delay="800"><?php echo $name; ?></span>
                <h2 data-aos="fade-right" data-aos-duration="1500" data-aos-delay="1000">Welcome to my <?php echo $title; ?></h2>
            </div>
            <div class="image">
                <img src="<?php echo $image; ?>" alt="main-image" data-aos="zoom-in" data-aos-duration="2800">
            </div>
        </div>
    </section>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init({offset:0});
    </script>
    
</body>
</html>
