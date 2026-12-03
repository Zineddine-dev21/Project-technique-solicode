<?php
require_once __DIR__ . "/functions.php";

$education = getData("data/education.json");
$skills = getData("data/skills.json");
$experience = getData("data/experience.json");
$projects = getData("data/projects.json");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Pinyon+Script&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css">

</head>

<body>


    <header class="hero">
        <div class="logo">
            <div class="name">Zineddine el Hayani</div>
            <img src="img/folder.jpg" alt="folder">

            <div class="port">PORT</div>
            <div class="folio">FOLIO</div>
            <div class="year">2026</div>
            <div class="star">★</div>

        </div>
    </header>

    <main>

        <section class="about">
            <h2>About me</h2>
            <p>
                My name is Zineddine El Hayani, and I'm a designer passionate about creativity,
                visual design, and creating meaningful digital experiences.
                I'm currently studying web development at SoliCode, where I'm learning HTML,
                CSS, JavaScript, PHP, and MySQL to build websites and turn ideas into functional
                digital experiences. With a background in design and a growing knowledge of web
                development, I'm working to combine both skills to create clean, creative,
                and user-friendly websites.
            </p>
        </section>

        <section class="education">
            <h2>Education</h2>

            <?php foreach ($education as $edu): ?>

                <div class="entry">
                    <p class="date"><?= $edu["date"] ?></p>

                    <div>
                        <h3><?= $edu["title"] ?></h3>
                        <p class="place"><?= $edu["place"] ?></p>
                    </div>
                </div>

            <?php endforeach; ?>

        </section>


        <section class="skills">
            <h2>Skills</h2>

            <?php foreach ($skills as $skill): ?>

                <div class="entry">
                    <p class="date"><?= $skill["category"] ?></p>

                    <p><?= $skill["skills"] ?></p>
                </div>

            <?php endforeach; ?>

        </section>


        <section class="experience">
            <h2>Experience</h2>

            <?php foreach ($experience as $exp): ?>

                <div class="entry">
                    <p class="date"><?= $exp["date"] ?></p>

                    <div>
                        <h3><?= $exp["title"] ?></h3>
                        <p class="place"><?= $exp["place"] ?></p>

                        <ul>
                            <?php foreach ($exp["tasks"] as $task): ?>
                                <li><?= $task ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

            <?php endforeach; ?>

        </section>

        <section class="projects">
            <h2>Projects</h2>

            <?php foreach ($projects as $project): ?>

                <a href="<?= $project["link"] ?>" class="project">

                    <span class="project-title">
                        <?= $project["title"] ?>
                    </span>

                    <span class="project-type">
                        <?= $project["type"] ?>
                    </span>

                    <span class="project-year">
                        <?= $project["year"] ?>
                    </span>

                </a>

            <?php endforeach; ?>

        </section>

        <section class="contact">
            <h2>Contact</h2>

            <p class="contact-text">Have a project or an opportunity in mind? Send me a message.</p>

            <div class="socials">
                <a href="https://www.instagram.com/zineddine_hy" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.linkedin.com/in/zineddine-el-hayani-9835632b7/" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
                <a href="https://github.com/Zineddine-dev21" aria-label="GitHub">
                    <i class="fa-brands fa-github"></i>
                </a>
            </div>
        </section>

    </main>

</body>

</html>