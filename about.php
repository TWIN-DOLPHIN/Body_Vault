<?php
include_once "components/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | BodyVault</title>
    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>
    <section class="heading">
        <h3>about bodyvault</h3>
        <p><a href="index.php">home</a> / <span>about</span></p>
    </section>
    <section class="about__page">
        <div class="about__hero">
            <div class="about__image">
                <img src="images/cat_tower.png" alt="BodyVault headquarters">
            </div>
            <div class="about__content">
                <div class="about__meta">
                    <span>BV-ORG-001</span>
                    <span>CLASSIFIED</span>
                </div>
                <span>ESTABLISHED: 08.08.1988</span>
                <h1>THE ARCHITECTURE OF THE UNKNOWN.</h1>
                <p>
                    BodyVault is not merely an organization.
                    It is an independent authority operating beyond
                    conventional boundaries, where the limits of
                    biology, morality, and human comprehension
                    are continuously redefined.
                </p>
                <p>
                    Founded under the supreme authority of Nazer,
                    BodyVault exists to pursue what the world refuses
                    to acknowledge, preserve what history attempts
                    to erase, and acquire what should never have existed.
                </p>
                <div class="about__footer">
                    FOUNDING AUTHORITY: NAZER
                </div>
            </div>
        </div>
        <div class="about__divisions">
            <div class="about__title">
                <span>INTERNAL STRUCTURE // 001</span>
                <h2>OPERATIONAL DIVISIONS</h2>
                <p>THREE PILLARS OF AUTHORITY.</p>
            </div>
            <div class="about__grid">
                <div class="about__division">
                    <span>01</span>
                    <h3>ACQUISITION</h3>
                    <p>
                        We locate what others cannot find.
                        And obtain what others cannot keep.
                        Our acquisition process is highly confidential.
                        Consent is considered an administrative detail.
                    </p>
                </div>
                <div class="about__division">
                    <span>02</span>
                    <h3>PRESERVATION</h3>
                    <p>
                        Nothing is truly lost.
                        Not while we retain ownership.
                        We guarantee nothing goes to waste. Not even the things nobody wants to remember.
                    </p>
                </div>
                <div class="about__division">
                    <span>03</span>
                    <h3>DISTRIBUTION</h3>
                    <p>
                        Every asset has a destination.
                        Every destination has a price.
                        We ensure every order reaches its rightful owner. Complaints about missing parts are handled separately.
                    </p>
                </div>
            </div>
        </div>
        <div class="about__authority">
            <div class="about__ceo">
                <img src="images/dutch_cat.gif" alt="Supreme CEO Nazer">
            </div>
            <div class="about__record">
                <span>BV-EXEC-001 // TOP SECRET</span>
                <h2>SUPREME EXECUTIVE AUTHORITY</h2>
                <h3>THE FINAL DECISION BELONGS TO ONE.</h3>
                <p>
                    Every operation begins with a vision.
                    Every division answers to an authority.
                    Within BodyVault, that authority has a name.
                </p>
                <div class="about__signature">
                    <span>CHIEF EXECUTIVE OFFICER</span>
                    <h1>NAZER</h1>
                    <span>STATUS: ABSOLUTE</span>
                </div>
            </div>
        </div>

    </section>
    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>
</body>

</html>