<?php
include_once "components/auth.php";

$x = $connection->query(
    "SELECT * FROM team WHERE category = 'Chief' ORDER BY id ASC"
);

$y = $connection->query(
    "SELECT * FROM team WHERE category = 'Staff' ORDER BY id ASC"
);

$a = [
    'Black Zetsu' => 'The body is merely a vessel. Some vessels are never returned.',
    'Eren Yeager' => 'Employee retention is mandatory. Resignation requests are not recognized.',
    'Sosuke Aizen' => 'Every experiment is successful. The definition of success is classified.',
    'Griffith' => 'Employee sacrifices are considered operational expenses.',
    'Johan Liebert' => 'He doesn\'t need to threaten anyone. They usually understand.'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team | BodyVault</title>
    <link rel="icon" href="images/bb-jolly-roger.gif">
    <?php include "components/css.php"; ?>
</head>

<body>
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <section class="heading">
        <h3>our team</h3>
        <p><a href="index.php">home</a> / <span>team</span></p>
    </section>

    <section class="team">

        <div class="team__header">
            <h1>THE PEOPLE BEHIND THE OPERATION.</h1>
            <p>IDENTITIES ARE KNOWN. BACKGROUNDS ARE NOT.</p>
        </div>

        <div class="team__chief">

            <div class="team__subheader">
                <h2>THE CHIEFS</h2>
                <p>EXECUTIVE PERSONNEL // HIGH AUTHORITY</p>
            </div>

            <div class="box__container">

                <?php while ($b = $x->fetch_assoc()) { ?>

                    <div class="box" id="person-<?php echo (int) $b['id']; ?>">

                        <div class="image">
                            <img src="<?php echo htmlspecialchars($b['image']); ?>"
                                alt="<?php echo htmlspecialchars($b['name']); ?>">

                            <div class="personnel__meta">
                                <span>
                                    BV-PER-<?php echo str_pad($b['id'], 3, '0', STR_PAD_LEFT); ?>
                                </span>
                                <span>ACTIVE</span>
                            </div>
                        </div>

                        <div class="user">
                            <div>
                                <h3><?php echo htmlspecialchars(strtoupper($b['name'])); ?></h3>
                                <span><?php echo htmlspecialchars(strtoupper($b['position'])); ?></span>
                            </div>

                            <p class="personnel__description">
                                <?php echo htmlspecialchars($a[$b['name']] ?? 'Personnel record restricted.'); ?>
                            </p>

                            <small>RECORD: RESTRICTED</small>
                        </div>

                    </div>

                <?php } ?>

            </div>
        </div>

        <div class="team__staff">

            <div class="team__subheader">
                <h2>GENERAL PERSONNEL</h2>
                <p>OPERATIONAL STAFF // STANDARD CLEARANCE</p>
            </div>

            <div class="box__container">

                <?php while ($b = $y->fetch_assoc()) { ?>

                    <div class="box" id="person-<?php echo (int) $b['id']; ?>">

                        <div class="image">
                            <img src="<?php echo htmlspecialchars($b['image']); ?>"
                                alt="<?php echo htmlspecialchars($b['name']); ?>">

                            <div class="personnel__meta">
                                <span>
                                    BV-PER-<?php echo str_pad($b['id'], 3, '0', STR_PAD_LEFT); ?>
                                </span>
                                <span>ACTIVE</span>
                            </div>
                        </div>

                        <div class="user">
                            <div>
                                <h3><?php echo htmlspecialchars(strtoupper($b['name'])); ?></h3>
                                <span><?php echo htmlspecialchars(strtoupper($b['position'])); ?></span>
                            </div>

                            <small>STANDARD</small>
                        </div>

                    </div>

                <?php } ?>

            </div>
        </div>

    </section>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>